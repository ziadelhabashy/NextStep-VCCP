# SDD: counselor profile, slots, booking and notes (Khaled)

Covers FR-08, FR-14 to FR-17, FR-20 (link), FR-21, NFR-10. Files: `counselor-dashboard.php`,
`counselor.php`, `book.php`, `booking-action.php`, `notes-save.php`. This is the section that
goes into the joined SDD (task M10). The diagrams are Mermaid, which GitHub shows as pictures;
to put them in Word, paste each block into https://mermaid.live and export a PNG.

## 1. Booking status diagram

A booking has one of five statuses (`bookings.status`). Only the arrows below exist in the code.

```mermaid
stateDiagram-v2
    [*] --> pending: student books a free slot (book.php)
    pending --> confirmed: counselor accepts (booking-action.php)\nmeeting link created
    pending --> declined: counselor declines (booking-action.php)\nslot freed
    pending --> cancelled: student or counselor cancels\n(booking-cancel.php, 24-hour rule)
    confirmed --> cancelled: cancel at least 24 hours before\nslot freed
    confirmed --> completed: counselor saves notes after the start time\n(notes-save.php)
    declined --> [*]
    cancelled --> [*]
    completed --> [*]: student can review (review.php)
```

| Status | Slot `is_booked` | Counselor dashboard |
| --- | --- | --- |
| pending | 1 | Requests (accept / decline) |
| confirmed | 1 | Upcoming; moves to Needs notes once the start time has passed |
| declined | 0 | Past |
| cancelled | 0 | Past |
| completed | 1 | Past |

## 2. Sequence diagram: booking a session (FR-16)

```mermaid
sequenceDiagram
    actor S as Student
    participant P as counselor.php?id=
    participant B as book.php
    participant DB as MariaDB
    S->>P: open counselor page
    P->>DB: SELECT active counselor, profile, reviews, free future slots
    P-->>S: profile, reviews, slot buttons, booking form (CSRF token)
    S->>B: POST slot_id, counselor_id, topic, csrf_token
    B->>B: require_role('student'), verify_csrf(), topic <= 255
    B->>DB: BEGIN
    B->>DB: SELECT slot JOIN users ... WHERE id = ? FOR UPDATE
    alt slot missing, booked, in the past or counselor not active
        B->>DB: ROLLBACK
        B-->>S: redirect counselor.php, "This time was just taken, please choose another"
    else slot free
        B->>DB: UPDATE availability_slots SET is_booked = 1
        B->>DB: INSERT bookings (status 'pending')
        B->>DB: COMMIT
        B-->>S: redirect bookings.php, "Booking requested. The counselor will confirm it."
    end
```

The counselor id saved on the booking is read from the locked slot row, never from the form, so a
student can not book one counselor's slot under another counselor's name.

## 3. Sequence diagram: accept or decline (FR-17, FR-20)

```mermaid
sequenceDiagram
    actor C as Counselor
    participant A as booking-action.php
    participant DB as MariaDB
    C->>A: POST booking_id, action (accept | decline), csrf_token
    A->>A: require_role('counselor'), verify_csrf()
    A->>DB: BEGIN; SELECT booking WHERE id = ? FOR UPDATE
    alt not found
        A-->>C: 404
    else another counselor's booking
        A-->>C: 403
    else status is not pending
        A-->>C: "This booking was already answered"
    else accept
        A->>DB: SELECT 1 WHERE meeting_link = ? (until a new link is found)
        A->>DB: UPDATE status = 'confirmed', meeting_link = ?
        A->>DB: COMMIT
        A-->>C: "Booking confirmed. A meeting link was sent to the student."
    else decline
        A->>DB: UPDATE status = 'declined'
        A->>DB: UPDATE availability_slots SET is_booked = 0
        A->>DB: COMMIT
        A-->>C: "Booking declined. The slot is free again."
    end
```

## 4. Session notes (FR-21)

`notes-save.php` locks the booking row, then checks in this order: the booking exists (404), it
belongs to this counselor (403), its status is `confirmed`, and its start time (Cairo time) has
passed. It then inserts one `session_notes` row and sets the booking to `completed` in the same
transaction. `session_notes.booking_id` is UNIQUE, so notes can be saved only once.

`notes` is private to the counselor. The student only ever sees `recommendations`:
`recommendations_for_student()` never selects `session_notes.notes` (checked in TC-Y16 and TC-K14).

## 5. ER diagram (booking tables)

```mermaid
erDiagram
    users ||--o| counselor_profiles : "has (counselors)"
    users ||--o{ availability_slots : "offers"
    users ||--o{ bookings : "books (student_id)"
    users ||--o{ bookings : "receives (counselor_id)"
    availability_slots ||--o{ bookings : "is booked by"
    bookings ||--o| session_notes : "has"
    bookings ||--o| reviews : "has"

    users {
        int id PK
        varchar full_name
        varchar email UK
        enum role "student, counselor, admin"
        enum status "active, pending, inactive"
    }
    counselor_profiles {
        int user_id PK,FK
        varchar title "<= 120"
        varchar bio "<= 1500"
        varchar specialties "comma-separated, <= 6"
        tinyint experience_years "0-60"
        varchar qualifications "<= 255"
        decimal avg_rating
        int review_count
    }
    availability_slots {
        int id PK
        int counselor_id FK
        datetime start_time "UK with counselor_id"
        tinyint is_booked
    }
    bookings {
        int id PK
        int student_id FK
        int counselor_id FK
        int slot_id FK
        varchar topic "<= 255"
        enum status
        varchar meeting_link UK
        int active_slot_id UK "generated"
        datetime created_at
    }
    session_notes {
        int id PK
        int booking_id FK,UK
        text notes "private"
        text recommendations
    }
    reviews {
        int id PK
        int booking_id FK,UK
        tinyint rating "1-5"
    }
```

## 6. Double-booking design (NFR-10)

Three layers stop two students from getting the same slot:

1. **Locked row.** `book.php` reads the slot with `SELECT ... FOR UPDATE` inside a transaction. A
   second request for the same slot waits at that line until the first one commits, then sees
   `is_booked = 1` and is refused with "This time was just taken, please choose another".
2. **Unique key.** `bookings.active_slot_id` is a generated column that equals `slot_id` while the
   booking is pending, confirmed or completed, and NULL when it is declined or cancelled. Its UNIQUE
   key means the database itself refuses a second live booking of one slot, even if a future
   change forgets the lock. Declined and cancelled bookings keep their history and do not block
   the slot.
3. **One transaction.** The slot update and the booking insert commit together. If anything fails
   between them, the catch block rolls both back, so a slot is never marked booked without a
   booking (TC-K08).

Accept and decline use the same pattern: the booking row is locked and the update has
`AND status = 'pending'`, so two quick clicks confirm the booking once (TC-K12).

Slots: `uq_slots_counselor_time (counselor_id, start_time)` refuses a second slot at the same time
(error 1062 becomes "You already have a slot at this time"). A slot is removed with
`DELETE ... WHERE id = ? AND counselor_id = ? AND is_booked = 0`, so a booked slot or another
counselor's slot is never removed.

## 7. Meeting link (FR-20)

When a counselor accepts, `booking-action.php` makes a link of the form
`https://meet.google.com/nxs-xxxx-xxx` from random letters, checks it is not used by another
booking, and saves it. `bookings.meeting_link` is UNIQUE as a second check (TC-K15). The student
sees it through the Join button (`join.php`, Youssef) from 10 minutes before to 60 minutes after the
start.

**Open decision.** The link has the Google Meet format but no real meeting is created, so it does
not open a working call. This is neither option (a) Google Calendar API nor option (b) the
counselor pastes a link from the Stage 1 decisions. The team needs to pick one and update FR-20
in the SRS to match (see TASKS.md, Decisions).
