@echo off
rem NextStep weekly backup (task M8). Windows Task Scheduler runs this file.
rem It saves backups\nextstep-YYYY-MM-DD.sql and keeps the newest 8 files.
cd /d "%~dp0.."
"C:\xampp\php\php.exe" tools\backup.php >> logs\backup.log 2>&1
