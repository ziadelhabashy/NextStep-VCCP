# Testing: counselor profile, slots, booking and notes (Khaled)

Test cases TC-K01 to TC-K16 with results. This is the section that goes into the joined Testing
document (task M10).

**Run:** 15 December 2026, `Test` branch at `e5b120a` (same code as `main`), PHP 8.3, MariaDB 10.11,
fresh import of `database/schema.sql` and `database/seed.sql`, demo accounts from the README
(password `password123`). Every case was run through the real pages over HTTP (log in, send the
form with its CSRF token, follow the redirect, read the flash message) and the result was checked
in the database. The concurrent cases (TC-K07, TC-K12) used a PHP server with 4 workers so the two
requests really ran at the same time.

**Result: 16 of 16 passed.**

| ID | Requirement | Steps | Expected | Actual | Result |
| --- | --- | --- | --- | --- | --- |
| TC-K01 | FR-08 | Log in as nour@. Profile tab: title "Career Coach TC-K01", new bio, specialties "Software, CV Writing", 9 years. Save. Open `counselor.php?id=3` as a student. | New title and bio shown | Title and bio shown on `counselor.php?id=3` | Pass |
| TC-K02 | FR-08 | As nour@, save a 2000-character bio; then save 8 specialties. | Both refused, profile unchanged | "Bio must be 1500 characters or fewer." and "You can add at most 6 specialties."; title in the database still the TC-K01 value | Pass |
| TC-K03 | FR-14 | Open `counselor.php?id=9999` and `counselor.php?id=8` (Hana, pending). | Not found for both | HTTP 404 "Counselor not found" for both | Pass |
| TC-K04 | FR-15 | As nour@, add a slot on 2026-01-01 10:00. | Refused | "Choose a date and time in the future."; slot count unchanged | Pass |
| TC-K05 | FR-15 | As nour@, add the same future slot twice. | First added, second refused | "Slot added." then "You already have a slot at this time"; one row in `availability_slots` | Pass |
| TC-K06 | FR-15 | As nour@, remove the slot of booking 2 (confirmed). As omar@, remove nour@'s free slot from TC-K05. | Both refused | "A booked slot can not be removed" for both; both slots still in the table | Pass |
| TC-K07 | FR-16, NFR-10 | yassin@ and khaled@ both open nour@'s free slot and press Book at the same moment (two parallel requests). | Exactly one booking | One request went to `bookings.php` ("Booking requested"), the other back to `counselor.php?id=3` ("This time was just taken, please choose another"); one live booking for the slot | Pass |
| TC-K08 | FR-16, NFR-10 | Add a database trigger that makes `INSERT INTO bookings` fail, then book a free slot as yassin@. Remove the trigger. | Nothing saved | Slot still `is_booked = 0`, no booking row; error written to `logs/php-error.log`, student sees "This time was just taken" | Pass |
| TC-K09 | FR-17, FR-20 | As nour@, accept the booking from TC-K07. | Confirmed with a meeting link | Status `confirmed`, link `https://meet.google.com/nxs-hlsq-oyh`, "Booking confirmed." | Pass |
| TC-K10 | FR-17 | As omar@, decline booking 3 (pending). | Declined, slot free again | Status `declined`, slot `is_booked = 0` | Pass |
| TC-K11 | FR-17, NFR-05 | As nour@, POST accept for booking 4 (belongs to Mariam). | 403 | HTTP 403 "Access denied"; booking 4 still `pending` | Pass |
| TC-K12 | FR-17 | As nour@, send two accepts for the same pending booking at the same moment. | Confirmed once, second ignored | Booking `confirmed` with one link; dashboard shows "Booking confirmed." and "This booking was already answered" | Pass |
| TC-K13 | FR-21 | As nour@, save notes for booking 2 (confirmed, starts 17 Dec). | Refused | "Notes can only be added after the session starts"; still `confirmed`, no `session_notes` row | Pass |
| TC-K14 | FR-21, FR-22 | Move booking 2's slot to yesterday. As nour@, save notes "PRIVATE-K14" and recommendations "RECO-K14". Open `bookings.php` as yassin@. | Completed; student sees recommendations | Status `completed`; yassin@'s page shows "RECO-K14" and never "PRIVATE-K14" | Pass |
| TC-K15 | FR-20 | Compare the links of the bookings accepted in TC-K09 and TC-K12. | Different links | `nxs-hlsq-oyh` and `nxs-okyp-uoc`; no duplicate links in the table (UNIQUE key `uq_bookings_meeting_link`) | Pass |
| TC-K16 | FR-12, NFR-05 | Only yassin@ has a result (code IEA). Open the counselor dashboard as nour@ (has bookings with yassin@) and as mariam@ (none). | Only nour@ sees it | nour@'s dashboard shows "Code IEA"; mariam@'s does not | Pass |

## TC-K07 commands (show the lock by hand)

The test above used two parallel HTTP requests. To show the locked row in class, open two MySQL
windows (XAMPP Shell: `mysql -u root nextstep`) and pick a free slot, for example
`SELECT id FROM availability_slots WHERE is_booked = 0 AND start_time > NOW() LIMIT 1;` (say it is 60).

| Step | Window A | Window B |
| --- | --- | --- |
| 1 | `START TRANSACTION;` | `START TRANSACTION;` |
| 2 | `SELECT is_booked FROM availability_slots WHERE id = 60 FOR UPDATE;` → 0 | |
| 3 | | `SELECT is_booked FROM availability_slots WHERE id = 60 FOR UPDATE;` → **waits** |
| 4 | `UPDATE availability_slots SET is_booked = 1 WHERE id = 60;` | (still waiting) |
| 5 | `INSERT INTO bookings (student_id, counselor_id, slot_id, status) SELECT 1, counselor_id, 60, 'pending' FROM availability_slots WHERE id = 60;` | (still waiting) |
| 6 | `COMMIT;` | returns **1**: the slot is taken, so `book.php` would refuse |
| 7 | | `ROLLBACK;` |

The second safety net can be shown too: without the lock, a second
`INSERT INTO bookings (student_id, counselor_id, slot_id, status) VALUES (2, <counselor>, 60, 'pending');`
fails with `Duplicate entry '60' for key 'uq_bookings_active_slot'`.

Re-import `schema.sql` and `seed.sql` after the demo to get the clean data back.

## TC-K08 commands

```sql
CREATE TRIGGER tc_k08 BEFORE INSERT ON bookings FOR EACH ROW
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'TC-K08';
-- book a free slot on counselor.php as a student, then:
SELECT is_booked FROM availability_slots WHERE id = <slot>;   -- still 0
SELECT COUNT(*) FROM bookings WHERE slot_id = <slot>;         -- 0
DROP TRIGGER tc_k08;
```
