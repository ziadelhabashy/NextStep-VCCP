<?php
// includes/functions.php - shared helpers used by every page (Ziad)
// Every page starts with: require_once __DIR__ . '/includes/functions.php';

require_once __DIR__ . '/../config/db.php';

// Seconds without a request before a logged-in user is logged out (30 min).
const SESSION_TIMEOUT = 1800;

// Basic security headers for every page.
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
}

start_session();

// Session

// Starts the session with a safe cookie: HttpOnly, SameSite=Lax, Secure on
// HTTPS, and strict mode (PHP only accepts session ids it made itself).
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('NEXTSTEP_SESSION');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Logs the user in: new session id (stops session fixation), then keeps only
// user_id, last_seen and a waiting free test.
function login_user(int $userId): void
{
    $freeAnswers = $_SESSION['free_answers'] ?? null;

    session_regenerate_id(true);
    $_SESSION = [
        'user_id'   => $userId,
        'last_seen' => time(),
    ];
    if (is_array($freeAnswers)) {
        $_SESSION['free_answers'] = $freeAnswers;
    }
}

// Logs out: empties the session, deletes the cookie and destroys the session.
// A new empty session is started so a flash message can still be shown.
function end_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?: 'Lax',
        ]);
    }
    session_destroy();
    start_session();
    session_regenerate_id(true);
}

// The logged-in user and page protection

// Returns the logged-in user from the database, or null for a guest.
// Logs the user out after 30 minutes without activity, or if the account was
// deactivated or deleted.
function current_user(): ?array
{
    static $cached = null;

    if (empty($_SESSION['user_id'])) {
        return null;
    }
    if ($cached !== null && $cached['id'] === (int) $_SESSION['user_id']) {
        return $cached;
    }

    $lastSeen = (int) ($_SESSION['last_seen'] ?? 0);
    if (time() - $lastSeen > SESSION_TIMEOUT) {
        end_session();
        flash('warning', 'You were logged out after 30 minutes without activity');
        redirect('login.php');
    }

    $stmt = db()->prepare('SELECT id, full_name, email, role, status, created_at FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || $user['status'] !== 'active') {
        end_session();
        flash('error', ($user && $user['status'] === 'inactive')
            ? 'This account has been deactivated'
            : 'Please log in again');
        redirect('login.php');
    }

    $_SESSION['last_seen'] = time();
    $user['id'] = (int) $user['id'];
    $cached = $user;
    return $user;
}

// Call at the top of a page that needs a login. Sends guests to login.php and
// shows 403 if the user's role is not in the list. Returns the user.
function require_role(string ...$roles): array
{
    $user = current_user();
    if ($user === null) {
        flash('warning', 'Please log in to continue');
        redirect('login.php');
    }
    // Pages behind a login must not be kept in the browser cache, so the
    // Back button after logout does not show them again.
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
    }
    if (!in_array($user['role'], $roles, true)) {
        error_page(
            403,
            'Access denied',
            'You do not have permission to open this page.',
            dashboard_for($user['role']),
            'Go to your dashboard'
        );
    }
    return $user;
}

// Returns the dashboard page of a role.
function dashboard_for(string $role): string
{
    $pages = [
        'admin'     => 'admin-dashboard.php',
        'counselor' => 'counselor-dashboard.php',
        'student'   => 'student-dashboard.php',
    ];
    return $pages[$role] ?? 'index.php';
}

// CSRF protection

// Returns the CSRF token of this session (made the first time).
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Hidden input with the CSRF token. Put it in every POST form.
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

// Stops the request with a 403 page if the CSRF token is missing or wrong.
function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (
        ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST'
        || !is_string($sent)
        || $sent === ''
        || !hash_equals(csrf_token(), $sent)
    ) {
        $user = current_user();
        error_page(
            403,
            'Your form has expired',
            'For your security this form could not be sent. Go back, reload the page and try again.',
            $user ? dashboard_for($user['role']) : 'index.php',
            $user ? 'Go to your dashboard' : 'Go to the home page'
        );
    }
}

// Output, messages and redirects

// Escapes a value before printing it in HTML (stops XSS).
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Saves a message to show on the next page: 'success', 'error' or 'warning'.
function flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

// Returns the waiting flash messages and removes them.
function take_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return is_array($flashes) ? $flashes : [];
}

// Goes to another page of this site and stops the script.
function redirect(string $url): void
{
    // Only pages of this site, never a full address to another site.
    if (str_contains($url, ':') || str_starts_with($url, '//') || str_starts_with($url, '\\')) {
        $url = 'index.php';
    }
    header('Location: ' . $url, true, 302);
    exit;
}

// Prints an error page (403, 404 ...) with one link back, then stops.
function error_page(int $status, string $title, string $message, string $linkHref = 'index.php', string $linkText = 'Go to the home page'): void
{
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');
    }
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . ' | NextStep</title>'
        . '<link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">'
        . '<link rel="stylesheet" href="assets/css/style.css"></head>'
        . '<body><main class="container" style="padding:64px 16px;text-align:center">'
        . '<p class="muted">Error ' . e($status) . '</p>'
        . '<h1>' . e($title) . '</h1>'
        . '<p>' . e($message) . '</p>'
        . '<p><a class="btn btn-primary" href="' . e($linkHref) . '">' . e($linkText) . '</a></p>'
        . '</main></body></html>';
    exit;
}

// After login or sign-up a student goes to the results of a waiting free
// test, or to the dashboard.
function student_landing_page(int $userId): string
{
    $assessment = __DIR__ . '/assessment.php';
    if (is_file($assessment)) {
        require_once $assessment;
    }
    if (function_exists('save_free_test')) {
        $resultId = save_free_test($userId);
        if ($resultId) {
            return 'results.php?id=' . (int) $resultId;
        }
    }
    return 'student-dashboard.php';
}

// Small display helpers

// Two initials of a name for the avatar circle, for example 'Dr. Nour Hassan' gives 'NH'.
function initials(string $name): string
{
    $clean = trim((string) preg_replace('/^Dr\.\s*/u', '', $name));
    $parts = preg_split('/\s+/u', $clean) ?: [''];
    $first = mb_substr($parts[0], 0, 1, 'UTF-8');
    $last  = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1, 'UTF-8') : '';
    return mb_strtoupper($first . $last, 'UTF-8');
}

// A rating as five stars, for example 4.3 gives '★★★★☆'.
function stars(float $rating): string
{
    $full = max(0, min(5, (int) round($rating)));
    return str_repeat('★', $full) . str_repeat('☆', 5 - $full);
}

// Formats a database date for display, for example 'Mon 14 Dec, 6:00 PM'.
function format_datetime(string $datetime, string $format = 'D j M, g:i A'): string
{
    return (new DateTime($datetime, new DateTimeZone('Africa/Cairo')))->format($format);
}

// Checks the password rules (8 to 72 characters). Returns the error
// message, or null when the password is fine.
function password_rule_error(string $password): ?string
{
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters.';
    }
    if (strlen($password) > 72) {
        // bcrypt only uses the first 72 bytes, so longer passwords are refused.
        return 'Password can be at most 72 characters.';
    }
    return null;
}

// The demo has no mail server, so emails are written to logs/emails.log.
function log_email(string $to, string $subject, string $body): void
{
    $entry = '==== ' . date('Y-m-d H:i:s') . "\nTo: " . $to . "\nSubject: " . $subject
        . "\n\n" . $body . "\n\n";
    file_put_contents(LOG_DIR . '/emails.log', $entry, FILE_APPEND | LOCK_EX);
}
