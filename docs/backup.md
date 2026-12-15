# Backup and restore (task M8, NFR-09)

## What the backup does

`tools/backup.php` saves a full copy of the `nextstep` database (all tables and rows) to
`backups/nextstep-YYYY-MM-DD.sql`, using `mysqldump` from XAMPP. It keeps the newest 8 files
(two months of weekly backups) and deletes older ones. The `backups/` folder is not in Git.

The script only runs from the command line. Opening `tools/` in the browser gives 403.

## Run a backup by hand

1. Start **MySQL** in the XAMPP Control Panel.
2. Open PowerShell in the project folder and run:

   ```
   C:\xampp\php\php.exe tools\backup.php
   ```

3. It prints `Backup saved: ...\backups\nextstep-YYYY-MM-DD.sql (... KB)`.

`tools\backup.bat` does the same and writes the output to `logs\backup.log`.
`tools\schedule-backup.bat` creates the weekly task (see below).

## Schedule it once a week (Windows Task Scheduler)

**Quick way:** double-click `tools\schedule-backup.bat` once (if it says access denied, right-click it and
choose **Run as administrator**). It creates the task `NextStep weekly backup`, every Friday at 20:00,
and prints the task so you can see it worked. Then do step 6 below to test it.

**By hand** (same result):

1. Press the Windows key, type **Task Scheduler** and open it.
2. Click **Create Basic Task…**. Name: `NextStep weekly backup`. Click **Next**.
3. Trigger: **Weekly**. Pick a day and time when the laptop is usually on (for example Friday 20:00). Click **Next**.
4. Action: **Start a program**. Click **Next**.
5. Program/script: the full path of `tools\backup.bat`, for example
   `C:\Users\<you>\Documents\GitHub\NextStep-VCCP\tools\backup.bat`. Click **Next**, then **Finish**.
6. Test it: right-click the task, **Run**, then check that a new file is in `backups\` and that
   `logs\backup.log` says `Backup saved`.

MySQL must be running at that time, otherwise `logs\backup.log` shows "The service is not available" or `Backup FAILED`.

(Linux or macOS: add `0 20 * * 5 cd /path/to/NextStep-VCCP && php tools/backup.php >> logs/backup.log 2>&1` with `crontab -e`.)

## Restore a backup

1. Start MySQL. Open **phpMyAdmin** (http://localhost/phpmyadmin/).
2. Create an empty database: **New**, name `nextstep` (or `nextstep_restore_test` to try it first),
   collation `utf8mb4_unicode_ci`, **Create**. If you restore over the real database, first drop the old
   `nextstep` database (Operations, Drop the database).
3. Select the new database, open **Import**, choose the `.sql` file from `backups\`, press **Import**.

   Or from PowerShell:

   ```
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE nextstep_restore_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   cmd /c "C:\xampp\mysql\bin\mysql.exe -u root nextstep_restore_test < backups\nextstep-YYYY-MM-DD.sql"
   ```

4. Check the row counts: run this in both databases (SQL tab) and compare the numbers:

   ```sql
   SELECT 'users', COUNT(*) FROM users UNION ALL
   SELECT 'bookings', COUNT(*) FROM bookings UNION ALL
   SELECT 'assessment_results', COUNT(*) FROM assessment_results UNION ALL
   SELECT 'messages', COUNT(*) FROM messages UNION ALL
   SELECT 'reviews', COUNT(*) FROM reviews UNION ALL
   SELECT 'resources', COUNT(*) FROM resources;
   ```

5. To open the site on the restored copy, the database must be called `nextstep`.
6. Drop the test database when you are done.

## Test results (TC-M15, TC-M16)

| Test | Date | Result |
| --- | --- | --- |
| Backup and restore into `nextstep_restore_test`, all tables and row counts match | 15 Dec 2026 | Passed: all 13 tables, same row counts (for example users 15, bookings 27, reviews 23) |
| Only the newest 8 backups are kept | 15 Dec 2026 | Passed: with 11 files, the 3 oldest were deleted |
| Load test, 50 users, 10 minutes: home page | 15 Dec 2026 | Passed: 1,985,030 requests, failed requests 0, mean 15 ms, 95% under 37 ms, slowest 0.19 s |
| Load test, 50 users, 10 minutes: counselor list (`explore-counselors.php`) | 15 Dec 2026 | Passed: 1,512,539 requests, failed requests 0, mean 20 ms, 95% under 40 ms, slowest 0.50 s |
| Load test, 50 users, 10 minutes: login page | 15 Dec 2026 | Passed: 2,432,763 requests, failed requests 0, mean 12 ms, 95% under 37 ms, slowest 1.2 s |
| Page load in the browser (XAMPP on Ziad's laptop) | 15 Dec 2026 | Passed: Home 0.09 s, Login 0.05 s, Counselor list 0.07 s, Student dashboard 0.10 s |

The load tests ran on a test server (Apache 2.4 with PHP 8.3, MariaDB, 4 CPU cores, Linux) with
`ab -t 600 -n 100000000 -c 50`, one page after the other. The backup tests ran on the same server with
`tools/backup.php`. To repeat the load test on the demo laptop, use the commands below and add a row.

## Load test (TC-M16, NFR-06)

Apache Bench comes with XAMPP. Run each line for 10 minutes (600 seconds) with 50 users at the same time.
`-n 100000000` is needed because on its own `-t` stops after 50,000 requests, which can be well before
10 minutes:

```
C:\xampp\apache\bin\ab.exe -t 600 -n 100000000 -c 50 http://localhost/NextStep-VCCP/index.php
C:\xampp\apache\bin\ab.exe -t 600 -n 100000000 -c 50 http://localhost/NextStep-VCCP/explore-counselors.php
C:\xampp\apache\bin\ab.exe -t 600 -n 100000000 -c 50 http://localhost/NextStep-VCCP/login.php
```

If `ab` prints `apr_socket_recv: An existing connection was forcibly closed` on Windows, that is Windows
running out of connections, not a page error: lower `-c` to 20 and write that down with the result.

Write down `Failed requests` (must be 0) and `Time per request` (mean) in the table above.
For the page load time, open each page in Chrome, press F12, open **Network**, reload and read
**Load** at the bottom (must be under 3 seconds).
