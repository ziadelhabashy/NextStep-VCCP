<?php
/*
 * File:    tools/backup.php
 * Owner:   Marwan Farag
 * Covers:  NFR-09 (backups)
 *
 * Saves a full copy of the nextstep database to
 * backups/nextstep-YYYY-MM-DD.sql and keeps only the newest 8 files.
 * Run it from the command line only (never from the browser):
 *
 *   C:\xampp\php\php.exe tools\backup.php
 *
 * tools/backup.bat runs the same command and is what Windows Task Scheduler
 * starts once a week (see docs/backup.md).
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

require_once dirname(__DIR__) . '/config/db.php';

const KEEP_BACKUPS = 8;

$backupDir = dirname(__DIR__) . '/backups';
if (!is_dir($backupDir) && !mkdir($backupDir, 0775, true)) {
    fwrite(STDERR, "Could not create the backups folder\n");
    exit(1);
}
// The backups hold the whole database, so the folder must stay closed to the
// browser even if its .htaccess was deleted (task Z10).
if (!is_file($backupDir . '/.htaccess')) {
    file_put_contents($backupDir . '/.htaccess', "Require all denied\n");
}

// mysqldump comes with XAMPP. Set NEXTSTEP_MYSQLDUMP if it is somewhere else.
$mysqldump = getenv('NEXTSTEP_MYSQLDUMP')
    ?: (PHP_OS_FAMILY === 'Windows' ? 'C:\\xampp\\mysql\\bin\\mysqldump.exe' : 'mysqldump');

$file = $backupDir . '/' . DB_NAME . '-' . date('Y-m-d') . '.sql';

$command = escapeshellarg($mysqldump)
    . ' --host=' . escapeshellarg(DB_HOST)
    . ' --port=' . escapeshellarg((string) DB_PORT)
    . ' --user=' . escapeshellarg(DB_USER)
    . (DB_PASS !== '' ? ' --password=' . escapeshellarg(DB_PASS) : '')
    . ' --single-transaction --routines --triggers --default-character-set=utf8mb4'
    . ' --result-file=' . escapeshellarg($file)
    . ' ' . escapeshellarg(DB_NAME);

exec($command . ' 2>&1', $output, $code);
if ($code !== 0 || !is_file($file) || filesize($file) === 0) {
    fwrite(STDERR, "Backup FAILED:\n" . implode("\n", $output) . "\n");
    @unlink($file);
    exit(1);
}
echo 'Backup saved: ' . $file . ' (' . round(filesize($file) / 1024) . " KB)\n";

// Keep only the newest KEEP_BACKUPS files.
$files = glob($backupDir . '/' . DB_NAME . '-????-??-??.sql') ?: [];
rsort($files); // the date in the name sorts newest first
foreach (array_slice($files, KEEP_BACKUPS) as $old) {
    unlink($old);
    echo 'Deleted old backup: ' . basename($old) . "\n";
}
