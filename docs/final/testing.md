# Testing document: joined outline

## 1. Test plan [Marwan]

- **What is tested:** every functional requirement (FR) and non-functional requirement (NFR) in
  `traceability.md`, by the test cases below.
- **Who tests:** each member tests their own requirements; a second member repeats the security
  and privacy cases (TC-Z11, TC-Z16 to TC-Z18, TC-Y06, TC-Y14, TC-K11, TC-J12, TC-J18).
- **Environment:** XAMPP (Apache, PHP 8, MariaDB) on Windows, Chrome. Clean data before each round:
  import `database/schema.sql` then `database/seed.sql`. Demo accounts and password in `README.md`.
- **Kinds of test:** manual browser tests from the test case tables, concurrency tests (TC-K07,
  TC-K12), performance tests (TC-Y11, TC-M16) and the backup and restore test (TC-M15).
- **Pass rule:** a test passes when the actual result matches the expected result. A failed test gets
  a fix and is run again; both runs are written down.
- **Format:** each test case has an id, steps, expected result, actual result and pass or fail.

## 2. Test cases and results

The ids and names below are from `TASKS.md`. "Passed" means the box is ticked there (or, for TC-Y11 and TC-M16, the results in `docs/performance.md` and `docs/backup.md`). Each owner fills in the steps, data, expected and actual
results in the same table format.

### 2.1 Ziad El-Habashy

| ID | Test | Result |
| --- | --- | --- |
| TC-Z01 | Register a valid student, hash starts with `$2y$` | Passed |
| TC-Z02 | Email already used (same case and capitals) | Passed |
| TC-Z03 | Email `abc@` | Passed |
| TC-Z04 | 7-character password | Passed |
| TC-Z05 | Two different passwords | Passed |
| TC-Z06 | Arabic name shown correctly | Passed |
| TC-Z07 | Counselor registers, login refused (pending) | Passed |
| TC-Z08 | Each role lands on its own dashboard | Passed |
| TC-Z09 | Wrong password and unknown email give the same message | Passed |
| TC-Z10 | Deactivated student can not log in | Passed |
| TC-Z11 | Student opens `admin-dashboard.php`, gets 403 | Passed |
| TC-Z12 | Guest opens `bookings.php`, sent to login | Passed |
| TC-Z13 | Session timeout (60 seconds for the test) | Passed |
| TC-Z14 | Reset link used twice, expired link, unknown email | Passed |
| TC-Z15 | Change password with a wrong current password | Passed |
| TC-Z16 | `' OR '1'='1` in the login email | Passed |
| TC-Z17 | `<script>` as a name shown as text | Passed |
| TC-Z18 | POST to `register.php` without CSRF token, 403 | Passed |

> TODO (Ziad): full table with steps, data and actual results.

### 2.2 Yassin Elnaggar

| ID | Test | Result |
| --- | --- | --- |
| TC-Y01 | Profile saved and shown after logging in again | Passed |
| TC-Y02 | Valid 1 MB PDF accepted | Passed |
| TC-Y03 | 6 MB PDF refused | Passed |
| TC-Y04 | `.php` renamed to `.pdf` refused | Passed |
| TC-Y05 | `.exe` renamed to `.pdf` refused | Passed |
| TC-Y06 | CV access: other student 403, counselor without booking 403, with booking OK | Passed |
| TC-Y07 | One empty question highlighted, nothing saved | Passed |
| TC-Y08 | Answer of 9 refused | Passed |
| TC-Y09 | Same score as Phase 1 | Passed |
| TC-Y10 | Equal scores give RIA | Passed |
| TC-Y11 | Submission under 2 seconds | Passed |
| TC-Y12 | Two attempts listed, newest first | Passed |
| TC-Y13 | Free test, sign up, result saved | Passed |
| TC-Y14 | Another student's result id gives 403 | Passed |
| TC-Y15 | Counselor sees results only with a booking | Passed |
| TC-Y16 | Private note never in the student's page source | Passed |

> TODO (Yassin): full table with steps, data and actual results.

### 2.3 Khaled Mohamed

| ID | Test | Result |
| --- | --- | --- |
| TC-K01 | Profile change shown on `counselor.php` | Passed |
| TC-K02 | 2000-character bio and 8 specialties refused | Passed |
| TC-K03 | Unknown id and pending counselor give not found | Passed |
| TC-K04 | Slot in the past refused | Passed |
| TC-K05 | Same slot twice refused | Passed |
| TC-K06 | Remove a booked slot or another counselor's slot refused | Passed |
| TC-K07 | Two bookings of one slot at once: one wins | Passed |
| TC-K08 | Failure halfway leaves nothing saved | Passed |
| TC-K09 | Accept with a pasted link gives Confirmed and the student sees the link | Passed |
| TC-K10 | Decline frees the slot | Passed |
| TC-K11 | Accept another counselor's booking, 403 | Passed |
| TC-K12 | Accept twice quickly, second ignored | Passed |
| TC-K13 | Notes before the start time refused | Passed |
| TC-K14 | Notes after the start time, completed, student sees recommendations | Passed |
| TC-K15 | Two confirmed bookings have different links (pasting a link already used is refused) | Passed |
| TC-K16 | Results only for the counselor's own students | Passed |
| TC-K17 | Accept with an empty, non-https or invalid link refused | Passed |

> TODO (Khaled): full table with steps, data and actual results.

### 2.4 Youssef Wael

| ID | Test | Result |
| --- | --- | --- |
| TC-J01 | Pending and deactivated counselors not listed | Passed |
| TC-J02 | Search "CV" finds Omar Fathy | Passed |
| TC-J03 | Filter by "Software" | Passed |
| TC-J04 | Minimum rating 4.5 and 5 | Passed |
| TC-J05 | `' OR 1=1 --` and `%` searches | Passed |
| TC-J06 | Explore page as a guest | Passed |
| TC-J07 | All five statuses on `bookings.php` | Passed |
| TC-J08 | Cancel at 25 hours works, at 23 hours refused | Passed |
| TC-J09 | Cancelled slot free again | Passed |
| TC-J10 | Join off at 11 minutes, on at 10, off 61 minutes after | Passed |
| TC-J11 | `join.php` outside the window refused | Passed |
| TC-J12 | Messages with a non-contact, 403 | Passed |
| TC-J13 | Empty message refused, `<b>hi</b>` shown as text | Passed |
| TC-J14 | Unread badge shows 1, then 0 | Passed |
| TC-J15 | Second review refused | Passed |
| TC-J16 | Reviews 5 and 4 give 4.5 and count 2 | Passed |
| TC-J17 | Review of a session that is not completed refused | Passed |
| TC-J18 | Review of another student's booking, 403 | Passed |

> TODO (Youssef): full table with steps, data and actual results.

### 2.5 Marwan Farag

| ID | Test | Result |
| --- | --- | --- |
| TC-M01 | Each role sees only its own menu | Passed |
| TC-M02 | One menu change shows on five pages | Passed |
| TC-M03 | Guest sees sign-up buttons, student does not | Passed |
| TC-M04 | Published resource appears under its category | Passed |
| TC-M05 | Search finds a word inside the content | Passed |
| TC-M06 | Every action in `docs/messages.md` shows the right message | Passed |
| TC-M07 | Approved counselor can log in and appears in search | Passed |
| TC-M08 | Rejected counselor can not log in | Passed |
| TC-M09 | Deactivated student logged out at the next click | Passed |
| TC-M10 | Deactivating the admin by hand refused | Passed |
| TC-M11 | Admin numbers match `SELECT COUNT` | Passed |
| TC-M12 | Hiding the 30th active question refused | Passed |
| TC-M13 | New question appears in the assessment | Passed |
| TC-M14 | Removing a review changes the average | Passed |
| TC-M15 | Backup restored with the same row counts | Passed |
| TC-M16 | Load test: zero failures, pages under 3 seconds | Passed |

> TODO (Marwan): full table with steps, data and actual results.

## 3. Performance results (NFR-06) [Yassin, Marwan]

See `docs/performance.md` (TC-Y11) and `docs/backup.md` (TC-M16 load test).

## 4. Backup and restore results (NFR-09) [Marwan]

See `docs/backup.md` (TC-M15).

## 5. Security check (Z10) [Ziad]

See `docs/security.md`.

## 6. NFR-05 privacy cases [Marwan]

> TODO (Marwan): list every case where a user tries to see another user's data and the result:
> TC-Y06, TC-Y14, TC-Y15, TC-Y16, TC-K11, TC-K16, TC-J12, TC-J18.
