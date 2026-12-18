<?php
// tools/backup.php - saves the database to backups/ and keeps the newest 8 (Marwan)
// Run from the command line: C:\xampp\php\php.exe tools\backup.php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

require_once dirname(__DIR__) . '/config/db.php';

const KEEP_BACKUPS = 8;

$backupDir = dirname(__DIR__) . '/backups';
// make the backups folder if needed
if (!is_dir($backupDir) && !mkdir($backupDir, 0775, true)) {
    fwrite(STDERR, "Could not create the backups folder\n");
    exit(1);
}
// The backups hold the whole database, so the folder must stay closed to the
// browser even if its .htaccess was deleted.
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

// run mysqldump
exec($command . ' 2>&1', $output, $code);
// the backup failed: delete the empty file
if ($code !== 0 || !is_file($file) || filesize($file) === 0) {
    fwrite(STDERR, "Backup FAILED:\n" . implode("\n", $output) . "\n");
    if (is_file($file)) {
        unlink($file);
    }
    exit(1);
}
echo 'Backup saved: ' . $file . ' (' . round(filesize($file) / 1024) . " KB)\n";

// Keep only the newest KEEP_BACKUPS files.
$files = glob($backupDir . '/' . DB_NAME . '-????-??-??.sql') ?: [];
rsort($files); // the date in the name sorts newest first
// keep only the newest 8 backups
foreach (array_slice($files, KEEP_BACKUPS) as $old) {
    unlink($old);
    echo 'Deleted old backup: ' . basename($old) . "\n";
}
