# NextStep Phase 2: task tracker

Every task from the Phase 2 task plan, by member. Tick a box when the task's "Done when" is true
and the code is on `main`.

**Part done?** Leave the box empty and add a "Done so far:" line under the task.

**How to tick a box:** open this file, change `- [ ]` to `- [x]` on your line, then commit
(for example `TASKS: Y3 done`) and push. On GitHub you can also edit the file in the browser
with the pencil icon. Only tick your own section, so two people never edit the same lines.

Legend: `- [ ]` not done · `- [x]` done

---

## Stages

- [x] **Stage 1. Set up:** repository, XAMPP, database imported, helpers ready
- [x] Every Phase 1 page copied as a `.php` page with the same name (all links point to `.php`)
- [ ] Every member can log in as each role on their own laptop
- [ ] **Stage 2. Build:** every requirement works with real data
- [ ] **Stage 3. Test and fix:** every test case has a result, demo rehearsed
- [ ] **Stage 4. Documents:** SRS, SDD, Testing document and final report submitted

## Decisions (Stage 1)

- [ ] Meeting link for FR-20: Google Calendar API (a) or the counselor pastes a link (b)
- [ ] Emails: write to `logs/emails.log` and show the link in demo mode (b, suggested)
- [ ] Where the demo runs: each laptop with XAMPP (a, suggested)
- [x] Page names: `.html` pages become `.php` with the same names, `counselor-1..5` become `counselor.php?id=`
- [ ] Specialties: comma-separated text in `counselor_profiles` (suggested)

## Shared functions (names agreed, do not rename)

- [x] `require_role`, `current_user`, `verify_csrf`, `csrf_field`, `e`, `flash`, `take_flashes`, `redirect`, `dashboard_for` (Ziad)
- [x] `save_free_test($userId)` (Yassin)
- [x] `latest_result_for_counselor($counselorId, $studentId)` (Yassin)
- [x] `recommendations_for_student($studentId)` (Yassin)
- [ ] `bookings_for_user($user, $scope)`, `can_cancel()`, `can_join()` (Youssef)
- [ ] `find_counselors($q, $specialty, $minRating)` (Youssef)
- [ ] `recalculate_rating($counselorId)` (Youssef)
- [ ] `unread_count($userId)` (Youssef)
- [x] `find_resources($q, $category)` (Marwan; `get_resources` is a built-in PHP name)

---

## Ziad El-Habashy: database, sessions, security, accounts

FR-01 to FR-05, NFR-01, NFR-02, NFR-03, NFR-12, NFR-13

### Tasks
- [x] **Z1** Database for NextStep: `schema.sql`, `seed.sql`, demo accounts, `password_resets`, 30 questions, career fields, 5 resources, future slots, README import steps
- [x] **Z2** `config/db.php`: `nextstep`, try/catch with plain error page, `display_errors` off, Cairo time in PHP and MySQL, Arabic names
- [x] **Z3** `includes/functions.php`: safe cookies, 30-minute timeout, status read every request, CSRF, `require_role`, `e()`, flash types
- [x] **Z4** `register.php`: server checks, errors next to fields, transaction, duplicate email, student logs in, counselor waits
- [x] **Z5** `login.php` and `logout.php`: same message for wrong email or password, pending and inactive messages, `session_regenerate_id`
- [ ] **Z6** Role restriction on every page: access matrix, check every page and action file, checklist
- [x] **Z7** Password reset and change password: `forgot-password.php`, `reset-password.php`, `change-password.php`
- [x] **Z8** Clean `main.js`: remove demo login and free-test flag, keep form checks, nav, tabs, dates, toast, filters, chat
- [x] **Z9** Free test to account: call `save_free_test()` after student register and login
- [ ] **Z10** Security check of the whole project (Stage 3)

### Test cases
- [x] TC-Z01 Register a valid student, hash starts with `$2y$`
- [x] TC-Z02 Email already used (same case and capitals)
- [x] TC-Z03 Email `abc@`
- [x] TC-Z04 7-character password
- [x] TC-Z05 Two different passwords
- [ ] TC-Z06 Arabic name shown correctly
  - Done so far: the Arabic name is saved and read back correctly; still to check on the admin users table (M6).
- [x] TC-Z07 Counselor registers, login refused (pending)
- [x] TC-Z08 Each role lands on its own dashboard
- [x] TC-Z09 Wrong password and unknown email give the same message
- [x] TC-Z10 Deactivated student can not log in
- [x] TC-Z11 Student opens `admin-dashboard.php`, gets 403
- [ ] TC-Z12 Guest opens `bookings.php`, sent to login
- [x] TC-Z13 Session timeout (60 seconds for the test)
- [x] TC-Z14 Reset link used twice, expired link, unknown email
- [x] TC-Z15 Change password with a wrong current password
- [x] TC-Z16 `' OR '1'='1` in the login email
- [ ] TC-Z17 `<script>` as a name shown as text
  - Done so far: the name is shown as text on the register page; still to check on the admin users table (M6).
- [x] TC-Z18 POST to `register.php` without CSRF token, 403

### Documents
- [ ] SDD: registration and login sequence diagrams, session and timeout design, reset flow, access matrix, SQL injection / XSS / CSRF, ER diagram of users and profiles
- [ ] SDD: NFR-12 personal data paragraph
- [ ] Testing: TC-Z01 to TC-Z18 with results, Z10 check list
- [ ] SRS: update Sections 5 and 6 if FR-01 to FR-05 or NFR-01 to NFR-03 changed

---

## Yassin Elnaggar: profile, CV, assessment, free test, results

FR-07, FR-09 to FR-12, FR-22, NFR-04

### Tasks
- [ ] **Y1** Student profile form in `student-dashboard.php`
  - Done so far: the profile form saves field of study with the CV upload; TC-Y01 (saved and shown after logging in again) still to check.
- [x] **Y2** CV upload and download (`cv.php`), 5 MB, real PDF check, random name, `.htaccess` in `uploads/cvs/`
- [x] **Y3** `assessment.php`: show and check the answers
- [x] **Y4** Scoring and saving (`score_answers`, tie-break R I A S E C)
- [x] **Y5** `results.php`: own results only, bars, career fields, past results
- [x] **Y6** `free-test.php` and `save_free_test()`
- [ ] **Y7** `latest_result_for_counselor()`
  - Done so far: the function is on `main`; check it when Khaled's counselor pages use it (TC-Y15).
- [x] **Y8** `recommendations_for_student()` (never the private notes)
- [ ] **Y9** Student dashboard: next sessions, latest result, recommendations, top counselors, empty states
  - Done so far: next sessions, latest result and recommendations are shown; top counselors and empty states still to check, and the 4 pages still need the shared header and footer.

### Test cases
- [ ] TC-Y01 Profile saved and shown after logging in again
- [x] TC-Y02 Valid 1 MB PDF accepted
- [x] TC-Y03 6 MB PDF refused
- [x] TC-Y04 `.php` renamed to `.pdf` refused
- [x] TC-Y05 `.exe` renamed to `.pdf` refused
- [x] TC-Y06 CV access: other student 403, counselor without booking 403, with booking OK
- [x] TC-Y07 One empty question highlighted, nothing saved
- [x] TC-Y08 Answer of 9 refused
- [x] TC-Y09 Same score as Phase 1
- [x] TC-Y10 Equal scores give RIA
- [ ] TC-Y11 Submission under 2 seconds
- [x] TC-Y12 Two attempts listed, newest first
- [x] TC-Y13 Free test, sign up, result saved
- [x] TC-Y14 Another student's result id gives 403
- [ ] TC-Y15 Counselor sees results only with a booking
- [ ] TC-Y16 Private note never in the student's page source

### Documents
- [ ] SDD: scoring flowchart and tie-break, free test sequence diagram, ER diagram of assessment tables, upload design
- [ ] Testing: TC-Y01 to TC-Y16 with results, TC-Y09 comparison table
- [ ] SRS: education levels and career fields if needed

---

## Khaled Mohamed: counselor profile, slots, booking, notes

FR-08, FR-14 to FR-17, FR-20 (link), FR-21, NFR-10

### Tasks
- [ ] **K1** Counselor profile editor in `counselor-dashboard.php`
- [ ] **K2** `counselor.php?id=` (replaces `counselor-1..5.html`), reviews, free slots, booking form
  - Done so far: `counselor.php` created, `counselor-1..5.html` deleted, list links use `counselor.php?id=3..7`. Still to do: load the counselor from the database.
- [ ] **K3** Slots: add (future only, no duplicates), list, remove (not booked, own only)
- [ ] **K4** `book.php`: transaction with locked row, no double booking
- [ ] **K5** `booking-action.php`: accept and decline
- [ ] **K6** Meeting link (decision a or b), unique per booking
- [ ] **K7** `notes-save.php`: only after the start time, booking becomes completed
- [ ] **K8** Counselor dashboard: requests, upcoming, needs notes, past, student results

### Test cases
- [ ] TC-K01 Profile change shown on `counselor.php`
- [ ] TC-K02 2000-character bio and 8 specialties refused
- [ ] TC-K03 Unknown id and pending counselor give not found
- [ ] TC-K04 Slot in the past refused
- [ ] TC-K05 Same slot twice refused
- [ ] TC-K06 Remove a booked slot or another counselor's slot refused
- [ ] TC-K07 Two bookings of one slot at once: one wins
- [ ] TC-K08 Failure halfway leaves nothing saved
- [ ] TC-K09 Accept gives Confirmed and a meeting link
- [ ] TC-K10 Decline frees the slot
- [ ] TC-K11 Accept another counselor's booking, 403
- [ ] TC-K12 Accept twice quickly, second ignored
- [ ] TC-K13 Notes before the start time refused
- [ ] TC-K14 Notes after the start time, completed, student sees recommendations
- [ ] TC-K15 Two confirmed bookings have different links
- [ ] TC-K16 Results only for the counselor's own students

### Documents
- [ ] SDD: booking status diagram, booking and accept sequence diagrams, ER diagram, double-booking design
- [ ] Testing: TC-K01 to TC-K16 with results, TC-K07 commands
- [ ] SRS: FR-20 wording if option b

---

## Youssef Wael: search, bookings page, cancel, join, messages, reviews

FR-13, FR-18, FR-19, FR-20 (join button), FR-23 to FR-25

### Tasks
- [ ] **J1** `find_counselors()`, `counselors.php` and `explore-counselors.php`
- [ ] **J2** Explore counselors for visitors ("Sign up to book")
- [ ] **J3** `includes/bookings.php`: `bookings_for_user()`, `can_cancel()`, `can_join()`
- [ ] **J4** `bookings.php`: upcoming and past, buttons, recommendations, empty state
- [ ] **J5** `booking-cancel.php`: 24-hour rule, frees the slot
- [ ] **J6** Join button and `join.php` (10 minutes before to 60 minutes after)
- [ ] **J7** Messages: contacts, thread, send, `unread_count()`
- [ ] **J8** Reviews and `recalculate_rating()`

### Test cases
- [ ] TC-J01 Pending and deactivated counselors not listed
- [ ] TC-J02 Search "CV" finds Omar Fathy
- [ ] TC-J03 Filter by "Software"
- [ ] TC-J04 Minimum rating 4.5 and 5
- [ ] TC-J05 `' OR 1=1 --` and `%` searches
- [ ] TC-J06 Explore page as a guest
- [ ] TC-J07 All five statuses on `bookings.php`
- [ ] TC-J08 Cancel at 25 hours works, at 23 hours refused
- [ ] TC-J09 Cancelled slot free again
- [ ] TC-J10 Join off at 11 minutes, on at 10, off 61 minutes after
- [ ] TC-J11 `join.php` outside the window refused
- [ ] TC-J12 Messages with a non-contact, 403
- [ ] TC-J13 Empty message refused, `<b>hi</b>` shown as text
- [ ] TC-J14 Unread badge shows 1, then 0
- [ ] TC-J15 Second review refused
- [ ] TC-J16 Reviews 5 and 4 give 4.5 and count 2
- [ ] TC-J17 Review of a session that is not completed refused
- [ ] TC-J18 Review of another student's booking, 403

### Documents
- [ ] SDD: ER diagram of messages and reviews, cancel and message sequence diagrams, search query design, cancel and join time rules
- [ ] Testing: TC-J01 to TC-J18 with results, TC-J10 seeding

---

## Marwan Farag: home, resources, admin, header and footer, backups, documents

FR-06, FR-26 to FR-31, NFR-05, NFR-06, NFR-09, NFR-11

### Tasks
- [ ] **M1** Shared `header.php` and `footer.php`: menu by role, flash messages, no copied headers
  - Done so far: `includes/header.php` and `includes/footer.php` are used by every page except Yassin's four (assessment, results, student-dashboard, free-test), which he switches on his branch to avoid merge conflicts.
- [x] **M2** `index.php`: top 3 counselors, no sign-up buttons for logged-in users
- [x] **M3** Resources: `find_resources()` (`get_resources` is a built-in PHP name), `resources.php`, `counselor-resources.php`
- [ ] **M4** `docs/messages.md` and every action ends with a flash message
  - Done so far: `docs/messages.md` lists every action; the admin and account actions are checked. The booking, message and review actions are checked when Khaled and Youssef build them.
- [x] **M5** Admin dashboard numbers
- [x] **M6** Admin: approve, reject, deactivate, reactivate
- [x] **M7** Admin: questions (at least 30 active), resources, remove reviews
- [ ] **M8** Backup script, weekly schedule, restore guide, load test
  - Done so far: `tools/backup.php`, `tools/backup.bat` and `docs/backup.md` (schedule, restore, load test). Backup and restore tested. Still to do: create the weekly task on the laptop and run the 10-minute load test.
- [ ] **M9** Repository: shared repo, `.gitignore`, README (install, import, demo accounts, folders, pages and owners)
  - Done so far: everything except protecting `main` on GitHub (pull requests, one reviewer).
- [ ] **M10** Join the documents: template, requirement against test case table, final report

### Test cases
- [x] TC-M01 Each role sees only its own menu
- [x] TC-M02 One menu change shows on five pages
- [x] TC-M03 Guest sees sign-up buttons, student does not
- [x] TC-M04 Published resource appears under its category
- [x] TC-M05 Search finds a word inside the content
- [ ] TC-M06 Every action in `docs/messages.md` shows the right message
  - Done so far: admin and account messages checked; the rest when the booking, message and review actions exist.
- [ ] TC-M07 Approved counselor can log in and appears in search
  - Done so far: approved counselor logs in; "appears in search" is checked when Youssef's search page reads the database.
- [x] TC-M08 Rejected counselor can not log in
- [x] TC-M09 Deactivated student logged out at the next click
- [x] TC-M10 Deactivating the admin by hand refused
- [x] TC-M11 Admin numbers match `SELECT COUNT`
- [x] TC-M12 Hiding the 30th active question refused
- [x] TC-M13 New question appears in the assessment
- [x] TC-M14 Removing a review changes the average
- [x] TC-M15 Backup restored with the same row counts
- [ ] TC-M16 Load test: zero failures, pages under 3 seconds

### Documents
- [ ] SDD: architecture diagram, deployment view, folder structure, admin design, shared functions list
- [ ] Testing: test plan, TC-M01 to TC-M16, performance and backup results, NFR-05 privacy cases list
- [ ] Final: requirement against test case table, joined SRS, SDD, Testing document, final report
