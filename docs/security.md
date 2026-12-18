# Security: access matrix and security check

Owner: Ziad El-Habashy · Tasks Z6 and Z10 · Covers FR-03, NFR-01, NFR-02, NFR-03, NFR-05

Tested on 15 Dec 2026 against `main` (merge of PR #5) with the demo seed data, on PHP 8.3 with
MariaDB, using both the PHP built-in server and Apache with `.htaccess` (the same setup as
XAMPP). Every row below was checked with a real request, not only by reading the code.

## 1. Access matrix (Z6)

How to read it: **OK** the page opens · **login** sent to `login.php` · **403** "Access denied"
page · **dash** sent to the user's own dashboard (the page is for guests only) · **POST** action
file: it only accepts a posted form with a valid CSRF token.

| Page | Guest | Student | Counselor | Admin | Guard in the code |
|---|---|---|---|---|---|
| `index.php`, `explore-counselors.php`, `counselor.php?id=` | OK | OK ¹ | OK | OK | public |
| `login.php`, `register.php`, `free-test.php` | OK | dash | dash | dash | `current_user()` then redirect |
| `forgot-password.php`, `reset-password.php` | OK | OK | OK | OK | public, token checked ² |
| `student-dashboard.php`, `assessment.php`, `results.php` | login | OK | 403 | 403 | `require_role('student')` |
| `counselors.php`, `bookings.php`, `messages.php` | login | OK | 403 | 403 | `require_role('student')` |
| `book.php`, `review.php` (POST) | login | OK | 403 | 403 | `require_role('student')` + `verify_csrf()` |
| `counselor-dashboard.php`, `counselor-messages.php`, `counselor-resources.php` | login | 403 | OK | 403 | `require_role('counselor')` |
| `booking-action.php`, `notes-save.php` (POST) | login | 403 | OK | 403 | `require_role('counselor')` + `verify_csrf()` |
| `booking-cancel.php` (POST) | login | OK | OK | 403 | `require_role('student', 'counselor')` + `verify_csrf()` |
| `join.php?id=` | login | OK ³ | OK ³ | 403 | `require_role('student', 'counselor')` |
| `resources.php` | login | OK | 403 | OK | `require_role('student', 'admin')` |
| `cv.php?student=` | login | own CV ³ | with booking ³ | OK | `require_role(all three)` + owner check |
| `change-password.php` | login | OK | OK | OK | `require_role(all three)` |
| `admin-dashboard.php` | login | 403 | 403 | OK | `require_role('admin')` |
| `admin-action.php` (POST) | login | 403 | 403 | OK | `require_role('admin')` + `verify_csrf()` |
| `logout.php` | OK | OK | OK | OK | public |
| `tools/backup.php` | 403 | 403 | 403 | 403 | command line only (`PHP_SAPI`) and `tools/.htaccess` |
| `config/`, `includes/`, `database/`, `logs/`, `tools/`, `backups/`, `uploads/cvs/` | 403 | 403 | 403 | 403 | `.htaccess`: `Require all denied` |

¹ `explore-counselors.php` sends a logged-in student to `counselors.php`.
² A logged-in user can still open a reset link, so a link opened on a shared computer works; a
successful reset logs the browser out.
³ Only for the user's own booking or result. The "owner" checks below were tested too.

### Owner checks (one user trying to reach another user's data)

| Attempt | Result |
|---|---|
| Counselor accepts another counselor's booking (`booking-action.php`) | 403 |
| Counselor saves notes on another counselor's booking (`notes-save.php`) | 403 |
| Student cancels another student's booking (`booking-cancel.php`) | 403 |
| Student reviews another student's booking (`review.php`) | 403 |
| Student messages a counselor with no booking (`messages.php`) | 403 |
| Student opens another student's result (`results.php?id=`) | 403 |
| Student downloads another student's CV (`cv.php?student=`) | 403 |
| Counselor with no booking downloads a student's CV | 403 |
| Student joins another student's session (`join.php?id=`) | 403 |

**Result of Z6:** every page and action file already had the right guard; no guard was missing.

## 2. Security check list (Z10)

| # | Check | How it was checked | Result |
|---|---|---|---|
| 1 | SQL injection: every query uses prepared statements with `?` | Searched every `query(`, `prepare(` and `$sql .=`. The only values put into SQL text are fixed column names (`student_id`/`counselor_id`) and `(int)` numbers. TC-Z16 and TC-J05 pass. | Pass |
| 2 | XSS: every value printed in HTML goes through `e()` | Searched every `<?=` and `echo`. Values in `<script>` use `json_encode` with `JSON_HEX_TAG` (results.php). Names `<script>…` and `<img onerror>` show as text on the admin page (TC-Z17). | Pass |
| 3 | CSRF: every form that changes data checks the token | Sent a POST without a token and with a wrong token to all 18 POST pages and action files: all 403. TC-Z18 passes. | Pass |
| 4 | Session cookie: HttpOnly, SameSite=Lax, strict mode, Secure on HTTPS | `start_session()` in `includes/functions.php`. | Pass |
| 5 | Session fixation: new session id after login and password change | `session_regenerate_id(true)` in `login_user()` and `change-password.php`. | Pass |
| 6 | Timeout after 30 minutes and deactivated users logged out | `current_user()`; TC-Z13 and TC-M09 pass. | Pass |
| 7 | Logout ends the session on the server and deletes the cookie | `end_session()`. | Pass |
| 8 | Passwords stored with bcrypt, never in plain text | `password_hash` / `password_verify`; TC-Z01. | Pass |
| 9 | Login does not reveal which emails exist | Same message for a wrong email and a wrong password; TC-Z09. | Pass |
| 10 | Reset links: random, stored as a hash, one use, 1 hour | `forgot-password.php`, `reset-password.php`; TC-Z14. | Pass |
| 11 | Pages behind a login are not cached (Back after logout) | `Cache-Control: no-store` in `require_role()`. | Pass |
| 12 | Errors are not shown to users | `display_errors` off, errors go to `logs/php-error.log`. | Pass |
| 13 | Security headers | `X-Content-Type-Options`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`. | Pass |
| 14 | Uploads: size, real PDF, random name, no scripts run | `student-dashboard.php`; TC-Y02 to TC-Y05. | Pass |
| 15 | Private folders closed to the browser | Tested on Apache: `config/`, `includes/`, `database/`, `logs/`, `tools/` give 403. | Pass |
| 16 | **Database backups closed to the browser** | `backups/nextstep-YYYY-MM-DD.sql` could be downloaded by anyone (200). | **Fixed** |
| 17 | **CVs only through `cv.php`** | A CV could be downloaded straight from `uploads/cvs/<name>.pdf`, skipping the checks in `cv.php`. The name is random, so it is hard to guess, but personal data should not depend on that. | **Fixed** |
| 18 | **No folder listings, no `.git` or hidden files** | XAMPP lists folders that have no index page; a project cloned into `htdocs` also serves `.git/`. | **Fixed** |

### What was changed

- `backups/.htaccess` (new): `Require all denied`. `.gitignore` now keeps this one file in Git and
  still ignores the backups.
- `tools/backup.php`: writes `backups/.htaccess` if it is missing, so a fresh copy of the project
  is protected after the first backup.
- `uploads/cvs/.htaccess`: denies every file, not only scripts. CVs still download through
  `cv.php` (tested: owner 200, another student 403).
- `.htaccess` (new, project root): `Options -Indexes` and a 404 for any path that starts with a
  dot (`.git`, `.gitignore`, `.env`).

After the change, on Apache: backups 403, CV file 403, `uploads/cvs/` 403, `assets/img/` 403,
`.git/config` 404; `index.php`, CSS, JS and every page still 200.

### Known limits (accepted for the demo, for the report)

- **No limit on login attempts.** Someone can keep trying passwords. A real launch would lock an
  account or slow down after 5 wrong tries.
- **Logout is a normal link (GET).** Another site could log a user out by linking to
  `logout.php`. It can not read or change any data, so the risk is low.
- **The demo runs on `http://localhost`**, so the cookie is not marked Secure. On HTTPS it is
  marked Secure automatically.
- **No Content-Security-Policy header**, because some pages use inline `style` and `onsubmit`.
  Every output is escaped, which is the main XSS defence.
- **`.htaccess` files only work on Apache** (XAMPP). The PHP built-in server (`php -S`) ignores
  them, so use XAMPP for the demo.

## 3. Test results for TC-Z06 and TC-Z17 (admin users table)

| Test | Steps | Expected | Result |
|---|---|---|---|
| TC-Z06 | Register a student named `زياد الحبشي`, log in as admin, open Users | The name shows as Arabic letters, not `????` | Pass: shown as `زياد الحبشي`; stored as utf8mb4 (11 characters) |
| TC-Z17 | Register a student named `<script>alert('x')</script>`, open Users as admin | The name shows as text and no alert appears | Pass: HTML source has `&lt;script&gt;alert(&#039;x&#039;)&lt;/script&gt;` |
| TC-Z17 (extra) | Counselor named `<img src=x onerror=alert(1)> عمر`, open the admin "waiting for approval" list | Shown as text | Pass |
