<?php
/*
 * File:    config/db.php
 * Owner:   Ziad El-Habashy
 * Purpose: Site-wide error settings, the Cairo time zone and the database
 *          connection. After this file runs, $pdo is a ready PDO object
 *          (you can also call db() to get the same object).
 * Covers:  NFR-02 (prepared statements), NFR-13 (UTF-8 / Arabic names).
 *
 * Normally you do not include this file yourself: includes/functions.php
 * includes it. Use it directly only in scripts that need no session.
 *
 * Local settings: the defaults match XAMPP (root, no password). If your
 * MySQL is different, set the environment variables NEXTSTEP_DB_HOST,
 * NEXTSTEP_DB_PORT, NEXTSTEP_DB_USER, NEXTSTEP_DB_PASS, or change the
 * defaults below on your laptop only (do not commit your password).
 */

declare(strict_types=1);

// ---- Errors: never show them in the page, write them to logs/php-error.log
define('LOG_DIR', dirname(__DIR__) . '/logs');
if (!is_dir(LOG_DIR)) {
    @mkdir(LOG_DIR, 0775, true);
}
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', LOG_DIR . '/php-error.log');

// ---- Time: every date in PHP is Cairo time
date_default_timezone_set('Africa/Cairo');

// ---- Database settings
define('DB_HOST', getenv('NEXTSTEP_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('NEXTSTEP_DB_PORT') ?: '3306');
define('DB_NAME', 'nextstep');
define('DB_USER', getenv('NEXTSTEP_DB_USER') ?: 'root');
define('DB_PASS', getenv('NEXTSTEP_DB_PASS') ?: '');

// ---- Emails (password reset, task Z7)
// There is no real mail service in the demo: every email is written to
// logs/emails.log. While DEMO_MAIL is true the reset link is also shown on
// the page. For a live system, send the email instead and set this to false.
define('DEMO_MAIL', true);

// Start of every link written in an email, for example
// http://localhost/NextStep-VCCP. Taken from the folder the site runs in, not
// from the Host header the browser sends, so nobody can make the site email
// a link to another server. Set NEXTSTEP_APP_URL to change it.
define('APP_URL', rtrim(getenv('NEXTSTEP_APP_URL') ?: 'http://localhost'
    . str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/'));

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
    $t = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $m = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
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
set_exception_handler(function (Throwable $e): void {
    error_log(sprintf(
        'Uncaught %s: %s in %s:%d',
        get_class($e),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    ));
    plain_error_page(500, 'Something went wrong', 'Something went wrong on our side. Please try again later.');
});

// Returns the one shared PDO connection, opening it the first time.
// Exceptions on, real (not emulated) prepared statements, utf8mb4, and the
// MySQL session time zone set to the current Cairo offset (+02:00 or +03:00
// in summer time) so NOW() in SQL matches date() in PHP.
// If the connection fails the real error goes to the log and the visitor
// sees "The service is not available, try again later".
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
