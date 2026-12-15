# Software Design Document: joined outline

1. Introduction (purpose, scope, how to read this document) [Marwan]
   > TODO (Marwan)
2. Architecture [Marwan]
   - 2.1 Architecture diagram (browser, Apache + PHP pages, includes, MySQL)
   - 2.2 Deployment view (XAMPP on one laptop, folders closed with `.htaccess`)
   - 2.3 Folder structure (copy the table in the main `README.md`)
   - 2.4 Shared functions list (the "Shared functions" list in `TASKS.md`, with one line each)
   > TODO (Marwan): diagrams 2.1 and 2.2.
3. Database design
   - 3.1 Full ER diagram [Ziad, from `database/schema.sql`]
   - 3.2 Users and profiles [Ziad]
   - 3.3 Assessment tables [Yassin]
   - 3.4 Bookings, slots and notes [Khaled]
   - 3.5 Messages and reviews [Youssef]
   > TODO (each owner): ER diagram of their tables.
4. Accounts and security [Ziad]
   - Registration and login sequence diagrams, session and timeout design, reset flow
   - Access matrix (from `docs/security.md`), SQL injection, XSS and CSRF design
   - NFR-12 personal data paragraph
   > TODO (Ziad)
5. Profile, CV and assessment [Yassin]
   - Scoring flowchart and tie-break rule, free test sequence diagram, CV upload design
   > TODO (Yassin)
6. Booking and sessions [Khaled]
   - Booking status diagram, booking and accept sequence diagrams, double-booking design (locked row)
   > TODO (Khaled)
7. Search, bookings page, messages and reviews [Youssef]
   - Search query design, cancel and message sequence diagrams, cancel and join time rules
   > TODO (Youssef)
8. Home page, resources and admin [Marwan]
   - Admin design (approve, reject, deactivate, questions, resources, reviews), shared header and footer
   > TODO (Marwan)
9. Backup design [Marwan]: summary of `docs/backup.md` (what is saved, schedule, how many kept, restore).
