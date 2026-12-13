<?php
/*
 * File:    includes/functions.php
 * Owner:   Ziad El-Habashy
 * Purpose: Shared helpers for every page: session and timeout, the logged-in
 *          user, role checks, CSRF, escaping, flash messages and redirects.
 * Covers:  FR-03 (role restriction), NFR-02 (CSRF, XSS), NFR-03 (timeout).
 *
 * Every page starts with:
 *     require_once __DIR__ . '/includes/functions.php';
 * This also opens the database ($pdo, or db()) and starts the session.
 *
 * Shared names (do not rename): require_role, current_user, verify_csrf,
 * csrf_field, e, flash, take_flashes, redirect, dashboard_for.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

// Seconds without a request before a logged-in user is logged out (30 min).
// For test TC-Z13 you may lower it to 60 on your laptop.
const SESSION_TIMEOUT = 1800;

// The three flash message types. They match .alert-success, .alert-error and
// .alert-warning in style.css.
const FLASH_TYPES = ['success', 'error', 'warning'];

// Basic security headers for every page.
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
}

start_session();

// ---------------------------------------------------------------------
// Session
// ---------------------------------------------------------------------

// Starts the PHP session (if it is not started yet) with a safe cookie:
// HttpOnly (JavaScript can not read it), SameSite=Lax (not sent with forms
// posted from other sites), Secure when the site runs on HTTPS, and strict
// mode (PHP refuses session ids it did not create).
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

// Logs a user in after the password was checked: gives the session a new id
// (stops session fixation) and stores only the user id and last_seen.
// The only thing kept from before the login is a waiting free test
// ($_SESSION['free_answers']), so save_free_test() can still save it.
// Example (login.php):  login_user((int) $user['id']);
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

// Ends the session completely: empties it, deletes the cookie and destroys
// it on the server, then starts a fresh empty session so a flash message can
// still be shown on the next page.
// Example (logout.php):  end_session(); flash('success', 'You have logged out'); redirect('index.php');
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

// ---------------------------------------------------------------------
// The logged-in user and page protection
// ---------------------------------------------------------------------

// Returns the logged-in user as an array (id, full_name, email, role,
// status, created_at), or null for a guest.
// - After SESSION_TIMEOUT seconds without activity it ends the session and
//   redirects to login.php with "You were logged out after 30 minutes
//   without activity".
// - It reads the user from the database on every request, so a user who was
//   deactivated (or deleted) is logged out on the next click.
// Example:  $user = current_user(); if ($user) { echo e($user['full_name']); }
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

// Protects a page. Call it on the first line of every page that needs a
// login, with the roles allowed to open it. Returns the logged-in user.
// - Not logged in: redirects to login.php.
// - Logged in with another role: answers 403 with a link to their dashboard.
// Example:  $user = require_role('student');
//           $user = require_role('student', 'counselor');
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

// Returns the dashboard page of a role: admin-dashboard.php,
// counselor-dashboard.php or student-dashboard.php.
// Example:  redirect(dashboard_for($user['role']));
function dashboard_for(string $role): string
{
    $pages = [
        'admin'     => 'admin-dashboard.php',
        'counselor' => 'counselor-dashboard.php',
        'student'   => 'student-dashboard.php',
    ];
    return $pages[$role] ?? 'index.php';
}

// ---------------------------------------------------------------------
// CSRF protection
// ---------------------------------------------------------------------

// Returns this session's CSRF token, creating it the first time
// (64 random hex characters).
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Returns the hidden input that carries the CSRF token. Put it inside every
// <form method="post">.
// Example (first line inside the form):  echo csrf_field();
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

// Checks the CSRF token sent with a POST form against the session token
// (hash_equals, so the check takes the same time for any wrong token).
// Missing or wrong token: answers 403 with a friendly page and stops.
// Call it at the top of every action file, after require_role().
// Example:  $user = require_role('student'); verify_csrf();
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

// ---------------------------------------------------------------------
// Output, messages and redirects
// ---------------------------------------------------------------------

// Escapes a value for HTML (htmlspecialchars, ENT_QUOTES, UTF-8). Use it on
// every value you print, including inside attributes. null prints nothing.
// Example:  echo '<p>' . e($user['full_name']) . '</p>';
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Saves a message to show on the next page (after a redirect).
// $type is one of: 'success', 'error', 'warning'.
// Example:  flash('success', 'Profile saved'); redirect('student-dashboard.php');
function flash(string $type, string $message): void
{
    if (!in_array($type, FLASH_TYPES, true)) {
        throw new InvalidArgumentException('Unknown flash type: ' . $type);
    }
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

// Returns all waiting flash messages and removes them, so each one is shown
// once. Each item is ['type' => 'success'|'error'|'warning', 'message' => '...'].
// Example (header.php):
//   foreach (take_flashes() as $f) {
//       echo '<div class="alert alert-' . e($f['type']) . '">' . e($f['message']) . '</div>';
//   }
function take_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return is_array($flashes) ? $flashes : [];
}

// Sends the browser to another page and stops the script. Use only links
// inside the site (for example 'login.php' or 'results.php?id=4').
// Example:  redirect('bookings.php');
function redirect(string $url): void
{
    // Only same-site paths: refuse anything with a scheme, "//" or a newline.
    if (preg_match('~^([a-z][a-z0-9+.-]*:|//|\\\\)~i', $url) || preg_match('~[\r\n]~', $url)) {
        $url = 'index.php';
    }
    header('Location: ' . $url, true, 302);
    exit;
}

// Prints a full error page (403, 404 ...) with one link back, then stops.
// Example:  error_page(404, 'Counselor not found', 'This counselor does not exist.', 'counselors.php', 'Back to counselors');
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

// Returns the page a student goes to right after logging in or registering:
// results.php?id=N when a free test was waiting (Yassin's save_free_test()
// saved it for this student), otherwise student-dashboard.php. (Task Z9)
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

// ---------------------------------------------------------------------
// Small display helpers (from the prototype)
// ---------------------------------------------------------------------

// Returns the two initials of a name for the avatar circle, ignoring "Dr.".
// Works with Arabic names. Example: initials('Dr. Nour Hassan') gives 'NH'.
function initials(string $name): string
{
    $clean = trim((string) preg_replace('/^Dr\.\s*/u', '', $name));
    $parts = preg_split('/\s+/u', $clean) ?: [''];
    $first = mb_substr($parts[0], 0, 1, 'UTF-8');
    $last  = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1, 'UTF-8') : '';
    return mb_strtoupper($first . $last, 'UTF-8');
}

// Returns a rating as five stars, rounded to the nearest whole star.
// Example: stars(4.3) gives '★★★★☆'.
function stars(float $rating): string
{
    $full = max(0, min(5, (int) round($rating)));
    return str_repeat('★', $full) . str_repeat('☆', 5 - $full);
}

// Formats a database DATETIME (Cairo time) for display.
// Example: format_datetime('2026-12-14 18:00:00') gives 'Mon 14 Dec, 6:00 PM'.
function format_datetime(string $datetime, string $format = 'D j M, g:i A'): string
{
    return (new DateTime($datetime, new DateTimeZone('Africa/Cairo')))->format($format);
}

// Checks a new password against the rules used everywhere (register, reset,
// change password). Returns the message to show next to the field, or null
// when the password is fine.
// Example: if ($msg = password_rule_error($pw)) { $errors['password'] = $msg; }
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

// "Sends" an email by adding it to logs/emails.log (there is no mail service
// in the demo, see DEMO_MAIL in config/db.php). The logs folder is closed to
// the browser, so the links in it stay private.
// Example: log_email('yassin@nextstep.test', 'Reset your password', $body);
function log_email(string $to, string $subject, string $body): void
{
    $entry = '==== ' . date('Y-m-d H:i:s') . "\nTo: " . $to . "\nSubject: " . $subject
        . "\n\n" . $body . "\n\n";
    file_put_contents(LOG_DIR . '/emails.log', $entry, FILE_APPEND | LOCK_EX);
}
