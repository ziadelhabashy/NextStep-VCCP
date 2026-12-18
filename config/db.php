<?php
// config/db.php - error settings, Cairo time zone and the database connection (Ziad)
// The defaults match XAMPP (root, no password). Change them with the
// NEXTSTEP_DB_* environment variables, not in the committed file.

// Errors: never show them in the page, write them to logs/php-error.log
define('LOG_DIR', dirname(__DIR__) . '/logs');
if (!is_dir(LOG_DIR)) {
    mkdir(LOG_DIR, 0775, true);
}
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', LOG_DIR . '/php-error.log');

// Time: every date in PHP is Cairo time
date_default_timezone_set('Africa/Cairo');

// Database settings
define('DB_HOST', getenv('NEXTSTEP_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('NEXTSTEP_DB_PORT') ?: '3306');
define('DB_NAME', 'nextstep');
define('DB_USER', getenv('NEXTSTEP_DB_USER') ?: 'root');
define('DB_PASS', getenv('NEXTSTEP_DB_PASS') ?: '');

// Emails (password reset)
// There is no real mail service in the demo: every email is written to
// logs/emails.log. While DEMO_MAIL is true the reset link is also shown on
// the page. For a live system, send the email instead and set this to false.
define('DEMO_MAIL', true);

// Start of every link written in an email (the reset link).
define('APP_URL', getenv('NEXTSTEP_APP_URL') ?: 'http://localhost/NextStep-VCCP');

// Prints a small stand-alone page with only a title and one sentence, then
// stops the script. Used when the database is down or an unexpected error
// happens, so the visitor never sees the real error text.
function plain_error_page(int $status, string $title, string $message): void
{
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store');
    }
    $t = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $m = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . $t . ' | NextStep</title>'
        . '<link rel="stylesheet" href="assets/css/style.css"></head>'
        . '<body><main class="container" style="padding:64px 16px;text-align:center">'
        . '<h1>' . $t . '</h1><p>' . $m . '</p></main></body></html>';
    exit;
}

// Any exception that no page catches (for example a failed query) is written
// to the log, and the visitor sees a plain "something went wrong" page.
set_exception_handler(function ($e) {
    error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    plain_error_page(500, 'Something went wrong', 'Something went wrong on our side. Please try again later.');
});

// Returns the shared database connection (opened the first time).
// The MySQL time zone is set to Cairo's offset so NOW() in SQL and date() in
// PHP give the same time. If the database is down the visitor sees a short
// message and the real error goes to the log.
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $offset = (new DateTime('now', new DateTimeZone('Africa/Cairo')))->format('P');
        $pdo->prepare('SET time_zone = ?')->execute([$offset]);
    } catch (PDOException $e) {
        $pdo = null;
        error_log('Database connection failed: ' . $e->getMessage());
        plain_error_page(503, 'Service not available', 'The service is not available, try again later.');
    }
    return $pdo;
}

$pdo = db();
