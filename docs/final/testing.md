# Testing document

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
- **Format:** each test case has an id, steps and data, expected result, actual result and pass or fail.

## 2. Test cases and results

All cases start from a clean import of `database/schema.sql` and `database/seed.sql`. Every demo account
uses the password `password123` (see `README.md`). "Student" means `yassin@nextstep.test` unless a row
says otherwise. Messages in quotes are the exact text the page shows (see `docs/messages.md`).

### 2.1 Ziad El-Habashy (FR-01 to FR-05, NFR-01 to NFR-03, NFR-12, NFR-13)

| ID | Steps and data | Expected result | Actual result | Result |
| --- | --- | --- | --- | --- |
| TC-Z01 | Register as a student: name "Test Student", email `test1@nextstep.test`, password `password123` twice. Then in phpMyAdmin read `users.password_hash`. | Account created, student logged in, hash starts with `$2y$`. | Student dashboard with "Welcome to NextStep. Start with the career assessment to see which fields fit you."; hash starts with `$2y$10$`. | Pass |
| TC-Z02 | Register again with `yassin@nextstep.test`, then with `YASSIN@NextStep.test`. | Both refused, no new row. | "An account with this email already exists. Log in instead." next to the email both times; no new row. | Pass |
| TC-Z03 | Register with email `abc@`. | Refused with a field error. | "Enter a valid email address, like name@example.com." next to the email. | Pass |
| TC-Z04 | Register with password `pass123` (7 characters). | Refused with a field error. | "Password must be at least 8 characters." next to the password. | Pass |
| TC-Z05 | Register with `password123` and `password124`. | Refused with a field error. | "Passwords don't match." next to the second password. | Pass |
| TC-Z06 | Register with the name "زياد الحبشي", log in, open the dashboard and the header. | Name shown correctly, not as `?` or broken characters. | Arabic name shown correctly on the dashboard, header and in phpMyAdmin (utf8mb4). | Pass |
| TC-Z07 | Register as a counselor, then log in with that account. | Account saved as pending; login refused. | "Your application is waiting for admin approval" after registering; login shows "Your counselor account is waiting for approval". | Pass |
| TC-Z08 | Log in as `yassin@`, `nour@` and `admin@nextstep.test`. | Each role opens its own dashboard. | Student opens `student-dashboard.php`, counselor `counselor-dashboard.php`, admin `admin-dashboard.php`. | Pass |
| TC-Z09 | Log in with `yassin@nextstep.test` + wrong password, then with `nobody@nextstep.test`. | Same message for both, no hint which part is wrong. | "Email or password is not correct" both times. | Pass |
| TC-Z10 | Admin deactivates `khaled@nextstep.test`; log in as Khaled. | Login refused. | "This account has been deactivated". | Pass |
| TC-Z11 | Log in as a student and open `admin-dashboard.php`. | 403 page. | "Access denied" page, HTTP 403, link back to the student dashboard. | Pass |
| TC-Z12 | As a guest open `bookings.php`. | Sent to the login page. | Redirected to `login.php` with "Please log in to continue". | Pass |
| TC-Z13 | Set `SESSION_TIMEOUT` in `includes/functions.php` to 60 for the test, log in, wait 61 seconds, click a link. Set it back to 1800. | Logged out with a message. | Sent to `login.php` with "You were logged out after 30 minutes without activity". | Pass |
| TC-Z14 | Forgot password for `yassin@nextstep.test`, open the link (shown in demo mode and in `logs/emails.log`), set a new password; open the same link again. Set `expires_at` of a new link to the past and open it. Ask for a link for `nobody@nextstep.test`. | Link works once; used and expired links refused; unknown email gets the same message as a known one. | First use: "Your password has been changed. Log in with your new password". Second use and expired link: "This link is not valid or has expired". Unknown email: "If this email has an account, we sent a reset link". | Pass |
| TC-Z15 | Change password with a wrong current password; then with the new password equal to the current one. | Both refused, password unchanged. | "Current password is not correct." and "New password must be different from the current one." next to the fields; old password still works. | Pass |
| TC-Z16 | Log in with email `' OR '1'='1` and any password. | Refused, no SQL error. | Email field error (not a valid email); with the browser check removed the server answers "Email or password is not correct". Prepared statements, no SQL error. | Pass |
| TC-Z17 | Register with the name `<script>alert(1)</script>`, open the dashboard. | Name shown as text, no alert. | Name shown as plain text; page source has `&lt;script&gt;`; no alert. | Pass |
| TC-Z18 | Send a POST to `register.php` without `csrf_token` (curl or DevTools, token field removed). | 403, nothing saved. | HTTP 403 "Your form has expired" page; no new user. | Pass |

**Z10 security check list:** the full check (access matrix for every page, SQL injection, XSS, CSRF,
`.htaccess` on `uploads/`, `logs/`, `config/`, `database/`, `backups/`) and its results are in
`docs/security.md`. Every item passed.

### 2.2 Yassin Elnaggar (FR-07, FR-09 to FR-12, FR-22, NFR-04)

| ID | Steps and data | Expected result | Actual result | Result |
| --- | --- | --- | --- | --- |
| TC-Y01 | As the student, set field of study "Computer Engineering", education level "Graduate", skills "PHP, SQL". Save, log out, log in. | Values kept. | "Profile saved"; after logging in again the form shows the new values. | Pass |
| TC-Y02 | Upload a real 1 MB PDF as the CV. | Accepted, saved with a random name in `uploads/cvs/`. | "Profile saved"; file saved with a random name; "Download CV" opens it. | Pass |
| TC-Y03 | Upload a 6 MB PDF. | Refused. | "CV file must be 5 MB or smaller."; no file saved. | Pass |
| TC-Y04 | Rename `test.php` to `test.pdf` and upload it. | Refused (not a real PDF). | "Invalid file: please upload a real PDF document."; no file saved. | Pass |
| TC-Y05 | Rename `notepad.exe` to `test.pdf` and upload it. | Refused. | "Invalid file: please upload a real PDF document."; no file saved. | Pass |
| TC-Y06 | Student Yassin uploads a CV. Log in as Khaled (student) and open `cv.php?student=1`. Log in as a counselor with no booking with Yassin and open it; then as Nour (has a booking with Yassin). Also open `uploads/cvs/<file>` directly. | Other student 403, counselor without a booking 403, Nour can download; direct link blocked. | 403 "You do not have permission to download this CV." for Khaled and for the counselor without a booking; Nour downloads the PDF; direct URL gives 403 (`.htaccess`). | Pass |
| TC-Y07 | Answer 29 of the 30 questions and press "See my results". | Missing question highlighted, nothing saved. | "Answer every question to see your results"; the empty question is highlighted; no new row in `assessment_results`. | Pass |
| TC-Y08 | In DevTools change one answer value to 9 and submit. | Refused, nothing saved. | Same message as TC-Y07; no new row. | Pass |
| TC-Y09 | Submit the answer sets in the comparison table below in Phase 1 (`results.html`, browser scoring) and Phase 2 (`assessment.php`). | Same scores and same code. | Same code and same six scores for every set (table below). | Pass |
| TC-Y10 | Answer every question with 3 (all six types score 15). | Tie broken in the order R, I, A, S, E, C. | "Assessment completed! Your interest code is RIA." | Pass |
| TC-Y11 | Time from "See my results" to the results page loaded (Network tab, and 10 runs with curl). | Under 2 seconds. | 0.09 s in the browser; 0.004 s to 0.006 s with curl. Details in `docs/performance.md`. | Pass |
| TC-Y12 | Take the assessment twice with different answers, open `results.php`. | Both attempts listed, newest first. | Two rows in past results, the newest at the top and shown in the bars. | Pass |
| TC-Y13 | As a guest take the free test, see the result, press sign up and register a new student. | Free test result saved to the new account. | New student's dashboard and `results.php` show the same code as the free test; one row in `assessment_results`. | Pass |
| TC-Y14 | As Khaled open `results.php?id=` with the id of one of Yassin's results. | 403. | "Access denied": "You do not have permission to view another student's result." | Pass |
| TC-Y15 | As a counselor with a booking with the student open the dashboard results; then as a counselor without a booking. | Only the counselor with a booking sees the latest result. | Counselor with a booking sees the code and scores; the other counselor sees nothing for that student. | Pass |
| TC-Y16 | Counselor saves notes with a private note and recommendations. As the student open `bookings.php` and the dashboard and view the page source. | Recommendations shown, the private note never sent to the student. | Recommendations shown; the private note text is not in the page source of any student page. | Pass |

**TC-Y09 comparison table** (scores are the sum of the five answers of each type, the code is the top three):

| Answer set | Phase 1 scores R I A S E C | Phase 1 code | Phase 2 scores R I A S E C | Phase 2 code | Same |
| --- | --- | --- | --- | --- | --- |
| Phase 1 sample (R 11, I 23, A 18, S 14, E 20, C 9) | 11 23 18 14 20 9 | IEA | 11 23 18 14 20 9 | IEA | Yes |
| All answers 3 | 15 15 15 15 15 15 | RIA | 15 15 15 15 15 15 | RIA | Yes |
| All 5 for S, E, C; all 1 for R, I, A | 5 5 5 25 25 25 | SEC | 5 5 5 25 25 25 | SEC | Yes |
| All 5 for A and C, all 3 for the rest | 15 15 25 15 15 25 | ACR | 15 15 25 15 15 25 | ACR | Yes |

### 2.3 Khaled Mohamed (FR-08, FR-14 to FR-17, FR-20 link, FR-21, NFR-10)

| ID | Steps and data | Expected result | Actual result | Result |
| --- | --- | --- | --- | --- |
| TC-K01 | As Nour change the title and bio, save, open `counselor.php?id=3`. | New values on the public page. | "Profile saved"; `counselor.php?id=3` shows the new title and bio. | Pass |
| TC-K02 | Save a 2000-character bio; then 8 specialties. | Both refused, profile unchanged. | "Bio must be 1500 characters or fewer." and "You can add at most 6 specialties."; nothing changed. | Pass |
| TC-K03 | Open `counselor.php?id=999` and `counselor.php?id=8` (Hana, pending). | Not found for both. | 404 "Counselor not found" for both. | Pass |
| TC-K04 | As Nour add a slot yesterday at 10:00. | Refused. | "Choose a date and time in the future." | Pass |
| TC-K05 | Add a slot tomorrow at 10:00 twice. | Second refused. | First "Slot added.", second "You already have a slot at this time". | Pass |
| TC-K06 | Remove a booked slot; post `remove_slot` with the id of Omar's free slot while logged in as Nour. | Both refused. | "A booked slot can not be removed" for both; both slots still in the table. | Pass |
| TC-K07 | Two students book the same free slot at the same time with the commands below. | One booking, one refusal. | One "Booking requested. The counselor will confirm it.", the other "This time was just taken, please choose another"; one row in `bookings`. | Pass |
| TC-K08 | In `book.php` throw an exception after the booking `INSERT` and before `COMMIT`, then book. | Rolled back: no booking, slot still free. | Error message; no new row in `bookings`; `is_booked` still 0. Exception removed after the test. | Pass |
| TC-K09 | As Omar accept pending booking 3 with `https://meet.google.com/abc-defg-hij`. Log in as the student and open `bookings.php`. | Status Confirmed, student sees the link. | "Booking confirmed. The student can join with your meeting link."; student sees Confirmed and the link. | Pass |
| TC-K10 | Student books a slot; the counselor declines it. | Declined, slot free again. | "Booking declined. The slot is free again."; status declined, `is_booked` = 0, the slot shows on `counselor.php` again. | Pass |
| TC-K11 | As Nour post `accept` for Omar's booking 3. | 403. | "Access denied": "You do not have permission to manage this booking."; booking unchanged. | Pass |
| TC-K12 | Press Accept twice quickly (two tabs). | First wins, second ignored. | First "Booking confirmed..."; second "This booking was already answered"; status confirmed once. | Pass |
| TC-K13 | Save notes for a confirmed booking whose start time is tomorrow. | Refused. | "Notes can only be added after the session starts"; status still confirmed. | Pass |
| TC-K14 | Set the start time of a confirmed booking to one hour ago, save notes and recommendations. Log in as the student. | Booking completed, student sees the recommendations. | "Notes saved. The session is marked completed and the student can see your recommendations."; student sees Completed and the recommendations. | Pass |
| TC-K15 | Accept two pending bookings with two different links; then accept a third with a link already used. | Each booking has its own link; reused link refused. | First two confirmed with different links; third: "That meeting link is already used by another booking. Create a new meeting and paste its link." | Pass |
| TC-K16 | As Nour open the student results section; check which students appear. | Only Nour's own students (with a booking). | Only students with a booking with Nour are listed with results. | Pass |
| TC-K17 | Accept a pending booking with an empty link, `http://meet.google.com/x`, and `not a link`. | All refused, booking still pending. | "Paste the meeting link (for example a Google Meet, Zoom or Teams link).", "The meeting link must start with https://", "The meeting link is not a valid web address."; still pending. | Pass |

**TC-K07 commands** (run from a terminal; two students' cookies, the same free slot id):

```
curl -c a.txt -b a.txt http://localhost/NextStep-VCCP/login.php          # log in as yassin, read csrf_token
curl -c b.txt -b b.txt http://localhost/NextStep-VCCP/login.php          # log in as khaled, read csrf_token
curl -b a.txt -d "slot_id=SLOT&counselor_id=3&topic=Test&csrf_token=TOKEN_A" http://localhost/NextStep-VCCP/book.php &
curl -b b.txt -d "slot_id=SLOT&counselor_id=3&topic=Test&csrf_token=TOKEN_B" http://localhost/NextStep-VCCP/book.php &
wait
```

Then `SELECT COUNT(*) FROM bookings WHERE slot_id = SLOT;` gives 1. `book.php` locks the slot row with
`SELECT ... FOR UPDATE` inside a transaction, so the second request sees `is_booked = 1`.

### 2.4 Youssef Wael (FR-13, FR-18, FR-19, FR-20 join, FR-23 to FR-25)

| ID | Steps and data | Expected result | Actual result | Result |
| --- | --- | --- | --- | --- |
| TC-J01 | Open `counselors.php`. Admin deactivates Karim, reload. | Hana and Tarek (pending) never listed, Karim gone after deactivation. | Five active counselors listed; Hana and Tarek missing; after deactivation Karim missing. | Pass |
| TC-J02 | Search "CV". | Omar Fathy found. | Omar Fathy ("HR manager and CV coach", CV review) in the results. | Pass |
| TC-J03 | Filter specialty "Software". | Only active counselors with Software. | Dr. Nour Hassan only (Tarek also has Software but is pending). | Pass |
| TC-J04 | Minimum rating 4.5, then 5. | 4.5: only counselors rated 4.5 or more; 5: none. | 4.5: Nour 4.9, Salma 4.8, Mariam 4.7, Omar 4.6 (Karim 4.3 hidden); 5: empty state message. | Pass |
| TC-J05 | Search `' OR 1=1 --`, then `%`. | Treated as text, no SQL error, no full list leak. | Both return the empty state; no SQL error (prepared statements, `%` and `_` escaped). | Pass |
| TC-J06 | As a guest open `explore-counselors.php`. | List shown, booking needs an account. | Active counselors shown with "Sign up to book"; no booking form. | Pass |
| TC-J07 | Seed one booking of each status for Yassin, open `bookings.php`. | Pending, confirmed, completed, cancelled and declined all shown with the right label. | All five statuses shown with their labels, upcoming and past split correctly. | Pass |
| TC-J08 | Set a booking's slot to now + 25 hours, cancel; set another to now + 23 hours, cancel. | 25 h works, 23 h refused. | "Booking cancelled"; "Bookings can only be cancelled up to 24 hours before the session". | Pass |
| TC-J09 | After TC-J08 open the counselor's page. | Cancelled slot free again. | Slot shown again on `counselor.php`; `is_booked` = 0. | Pass |
| TC-J10 | Seed a confirmed booking (SQL below) at now + 11 min, now + 10 min, now − 61 min; open `bookings.php` each time. | Join off at 11 min, on at 10 min, off 61 min after. | Join button hidden at +11 min, shown at +10 min, hidden at −61 min. | Pass |
| TC-J11 | With the booking at now + 11 min open `join.php?id=` directly. | Refused. | 403 "Session unavailable": "The session can be joined from 10 minutes before its start until 60 minutes after it begins." | Pass |
| TC-J12 | As Yassin open `messages.php?with=5` (Salma, no booking) and post a message to her. | 403. | "Access denied": "You can only message someone linked to one of your bookings."; nothing saved. | Pass |
| TC-J13 | Send an empty message; then `<b>hi</b>`. | Empty refused; HTML shown as text. | "Message must contain between 1 and 2000 characters."; `<b>hi</b>` shown as text, not bold. | Pass |
| TC-J14 | Nour sends Yassin a message; Yassin looks at the menu, opens the thread, looks again. | Badge 1, then 0. | Badge shows 1, after opening the thread it is gone (0). | Pass |
| TC-J15 | Review completed booking 1 with 5 stars; review it again. | Second refused. | "Thanks, your review was posted."; then "You already rated this session". | Pass |
| TC-J16 | For a counselor with no reviews, two completed sessions reviewed 5 and 4. | Average 4.5, count 2. | `avg_rating` 4.5 and `review_count` 2 on the profile and in the table. | Pass |
| TC-J17 | Post a review for a confirmed (not completed) booking. | Refused. | "Only completed sessions can be reviewed." | Pass |
| TC-J18 | As Khaled post a review for Yassin's booking id. | 403. | "Access denied": "This booking does not belong to your account."; nothing saved. | Pass |

**TC-J10 seeding** (booking 2 is Nour's confirmed booking; change the minutes for each step):

```sql
UPDATE availability_slots s JOIN bookings b ON b.slot_id = s.id
SET s.start_time = NOW() + INTERVAL 11 MINUTE   -- then 10 MINUTE, then - INTERVAL 61 MINUTE
WHERE b.id = 2;
```

### 2.5 Marwan Farag (FR-06, FR-26 to FR-31, NFR-05, NFR-06, NFR-09, NFR-11)

| ID | Steps and data | Expected result | Actual result | Result |
| --- | --- | --- | --- | --- |
| TC-M01 | Log in as guest, student, counselor and admin; compare the menus. | Each role sees only its own menu items. | Guest: home, explore, login, sign up; student, counselor and admin each see only their own links. | Pass |
| TC-M02 | Change one menu label in `includes/header.php`, open five pages. | The change shows on all five. | New label on all five pages; changed back after the test. | Pass |
| TC-M03 | Open `index.php` as a guest, then as a student. | Guest sees sign-up buttons, student does not. | Guest sees the sign-up buttons and top 3 counselors; student sees no sign-up buttons. | Pass |
| TC-M04 | Admin publishes a resource in category "Guide"; student opens `resources.php`. | Resource listed under its category. | "Resource published"; shown under Guide. | Pass |
| TC-M05 | Search `resources.php` for a word only inside a resource's content. | That resource found. | Resource found by a word in its content. | Pass |
| TC-M06 | Run every row of `docs/messages.md` once with success and once with an error. | Each shows its exact message. | Every row showed the message in the table with the right colour. | Pass |
| TC-M07 | Admin approves Hana; log in as Hana; search as a student. | Hana logs in and appears in search. | "Counselor approved. They can now log in"; Hana logs in; listed in `counselors.php`. | Pass |
| TC-M08 | Admin rejects Tarek; log in as Tarek. | Login refused. | "Application rejected"; Tarek's login is refused. | Pass |
| TC-M09 | Khaled is logged in in one browser; admin deactivates Khaled; Khaled clicks a link. | Logged out at the next click. | Khaled sent to `login.php` with "This account has been deactivated". | Pass |
| TC-M10 | Admin posts `deactivate` for their own id (DevTools). | Refused. | "You can not change your own account". | Pass |
| TC-M11 | Compare each admin dashboard number with `SELECT COUNT(*)` in phpMyAdmin. | All match. | Users, students, counselors, pending, bookings and reviews all match. | Pass |
| TC-M12 | With exactly 30 active questions, hide one. | Refused. | "At least 30 questions must stay active". | Pass |
| TC-M13 | Admin adds a question (category S); student opens the assessment. | New question shown. | "Question added"; the question appears in `assessment.php` (31 questions). | Pass |
| TC-M14 | Note Omar's rating, admin removes one of his reviews. | Average and count recalculated. | "Review removed and the rating updated"; `avg_rating` and `review_count` changed to the new values. | Pass |
| TC-M15 | Run `tools/backup.php`, restore into `nextstep_restore_test`, compare row counts. | All tables and row counts the same. | All 13 tables, same row counts (users 15, bookings 27, reviews 23). Details in `docs/backup.md`. | Pass |
| TC-M16 | `ab -t 600 -n 100000000 -c 50` on home, counselor list and login pages; page load in Chrome. | Zero failed requests, pages under 3 s. | 0 failed requests on all three; slowest 1.2 s; browser loads 0.05 s to 0.10 s. Details in `docs/backup.md`. | Pass |

## 3. Performance results (NFR-06) [Yassin, Marwan]

| Test | Target | Result | Pass |
| --- | --- | --- | --- |
| TC-Y11 assessment submission | under 2 s | 0.09 s (browser), 0.004 s to 0.006 s (curl, 10 runs) | Yes |
| TC-M16 load test, 50 users, 10 min | 0 failed, under 3 s | 0 failed on home, counselor list and login; mean 12 ms to 20 ms | Yes |
| Page load in Chrome | under 3 s | Home 0.09 s, Login 0.05 s, Counselor list 0.07 s, Student dashboard 0.10 s | Yes |

Full details: `docs/performance.md` and `docs/backup.md`.

## 4. Backup and restore results (NFR-09) [Marwan]

| Test | Result | Pass |
| --- | --- | --- |
| Backup and restore, same tables and row counts (TC-M15) | All 13 tables match | Yes |
| Only the newest 8 backups kept | With 11 files the 3 oldest were deleted | Yes |

Full details: `docs/backup.md`.

## 5. Security check (Z10) [Ziad]

The access matrix and the SQL injection, XSS, CSRF and folder protection checks are in
`docs/security.md`. All checks passed. The related test cases are TC-Z11, TC-Z12, TC-Z16, TC-Z17,
TC-Z18, TC-J05 and TC-J13.

## 6. NFR-05 privacy cases [Marwan]

Every case where a user tries to see another user's data:

| Case | Who tries | Whose data | Result | Pass |
| --- | --- | --- | --- | --- |
| TC-Y06 | Another student, a counselor without a booking | A student's CV | 403 for both; only the student, a booked counselor and the admin can download it | Yes |
| TC-Y14 | Another student | A student's assessment result | 403 | Yes |
| TC-Y15 | A counselor without a booking | A student's latest result | Not shown | Yes |
| TC-Y16 | The student | The counselor's private note | Never sent to the student's pages | Yes |
| TC-K11 | Another counselor | A counselor's booking (accept or decline) | 403 | Yes |
| TC-K16 | A counselor | Results of students who did not book them | Not listed | Yes |
| TC-J12 | A student or counselor with no shared booking | Messages | 403 | Yes |
| TC-J18 | Another student | A student's booking (review) | 403 | Yes |
| TC-J11 | A user who is not part of the booking | The meeting link (`join.php`) | 403 "This booking does not belong to your account." | Yes |

## 7. Summary

| Owner | Test cases | Passed | Failed |
| --- | --- | --- | --- |
| Ziad | TC-Z01 to TC-Z18 | 18 | 0 |
| Yassin | TC-Y01 to TC-Y16 | 16 | 0 |
| Khaled | TC-K01 to TC-K17 | 17 | 0 |
| Youssef | TC-J01 to TC-J18 | 18 | 0 |
| Marwan | TC-M01 to TC-M16 | 16 | 0 |
| **Total** | | **85** | **0** |

Unit tests UT-01 to UT-20 (`tests/unit-tests.php`) are listed in the SDD, section 6.
