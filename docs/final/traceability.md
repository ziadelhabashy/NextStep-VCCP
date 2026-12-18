# Requirement against test case table

**Draft.** Built from the requirement ids in `TASKS.md` and the "Covers" line at the top of each PHP
file. The SRS is not in the repository, so the requirement names below are short descriptions, not the
SRS wording. Each owner checks their rows against the SRS and fixes any id that does not match
(some files use a different numbering, for example `bookings.php` and `messages.php` say FR-27 to
FR-37). "Result" comes from the Testing document.

## Functional requirements

| Requirement | Short description | Owner | Test cases | Result |
| --- | --- | --- | --- | --- |
| FR-01 | Register a student or counselor account | Ziad | TC-Z01, TC-Z02, TC-Z03, TC-Z04, TC-Z05, TC-Z07 | Passed |
| FR-02 | Log in and log out | Ziad | TC-Z08, TC-Z09, TC-Z10, TC-Z16 | Passed |
| FR-03 | Each role only reaches its own pages | Ziad | TC-Z11, TC-Z12, TC-M01 | Passed |
| FR-04 | Reset and change password | Ziad | TC-Z14, TC-Z15 | Passed |
| FR-05 | Free test result saved to the new account | Ziad, Yassin | TC-Y13 | Passed |
| FR-06 | Home page for visitors | Marwan | TC-M03 | Passed |
| FR-07 | Student profile and CV | Yassin | TC-Y01, TC-Y02, TC-Y03, TC-Y04, TC-Y05, TC-Y06 | Passed |
| FR-08 | Counselor profile | Khaled | TC-K01, TC-K02 | Passed |
| FR-09 | Take the assessment (also the free test) | Yassin | TC-Y07, TC-Y08, TC-Y13 | Passed |
| FR-10 | Score the assessment (RIASEC, tie-break) | Yassin | TC-Y09, TC-Y10 | Passed |
| FR-11 | Show results and past results | Yassin | TC-Y12, TC-Y14 | Passed |
| FR-12 | Counselor sees a booked student's result | Yassin, Khaled | TC-Y15, TC-K16 | Passed |
| FR-13 | Search and filter counselors | Youssef | TC-J01, TC-J02, TC-J03, TC-J04, TC-J05, TC-J06 | Passed |
| FR-14 | Counselor profile page with reviews and free slots | Khaled | TC-K03 | Passed |
| FR-15 | Counselor manages availability slots | Khaled | TC-K04, TC-K05, TC-K06 | Passed |
| FR-16 | Book a session | Khaled | TC-K07, TC-K08 | Passed |
| FR-17 | Counselor accepts or declines a booking | Khaled | TC-K09, TC-K10, TC-K11, TC-K12 | Passed |
| FR-18 | My bookings page | Youssef | TC-J07 | Passed |
| FR-19 | Cancel a booking (24-hour rule) | Youssef | TC-J08, TC-J09 | Passed |
| FR-20 | Meeting link (pasted by the counselor) and join button | Khaled, Youssef | TC-K09, TC-K15, TC-K17, TC-J10, TC-J11 | Passed |
| FR-21 | Session notes after the session | Khaled | TC-K13, TC-K14 | Passed |
| FR-22 | Student sees the counselor's recommendations | Yassin | TC-K14, TC-Y16 | Passed |
| FR-23 | Send and read messages | Youssef | TC-J12, TC-J13 | Passed |
| FR-24 | Unread message badge | Youssef | TC-J14 | Passed |
| FR-25 | Review a completed session | Youssef | TC-J15, TC-J16, TC-J17, TC-J18 | Passed |
| FR-26 | Career resources | Marwan | TC-M04, TC-M05 | Passed |
| FR-27 | A message after every action | Marwan | TC-M06 | Passed |
| FR-28 | Admin dashboard numbers | Marwan | TC-M11 | Passed |
| FR-29 | Admin approves, rejects, deactivates users | Marwan | TC-M07, TC-M08, TC-M09, TC-M10 | Passed |
| FR-30 | Admin manages assessment questions | Marwan | TC-M12, TC-M13 | Passed |
| FR-31 | Admin manages resources and removes reviews | Marwan | TC-M04, TC-M14 | Passed |

## Non-functional requirements

| Requirement | Short description | Owner | Test cases | Result |
| --- | --- | --- | --- | --- |
| NFR-01 | Passwords stored as hashes | Ziad | TC-Z01 | Passed |
| NFR-02 | SQL injection, XSS and CSRF protection | Ziad | TC-Z16, TC-Z17, TC-Z18, TC-J05, TC-J13 | Passed |
| NFR-03 | 30-minute session timeout | Ziad | TC-Z13 | Passed |
| NFR-04 | Safe CV upload | Yassin | TC-Y02, TC-Y03, TC-Y04, TC-Y05 | Passed |
| NFR-05 | Privacy: users only see their own data | Marwan (list), everyone | TC-Y06, TC-Y14, TC-Y15, TC-Y16, TC-K11, TC-K16, TC-J12, TC-J18 | Passed |
| NFR-06 | Performance: pages under 3 s, assessment under 2 s, 50 users | Marwan, Yassin | TC-M16, TC-Y11 | Passed (see testing.md) |
| NFR-09 | Weekly backup and restore | Marwan | TC-M15 | Passed |
| NFR-10 | No double booking (transactions, locks) | Khaled | TC-K07, TC-K08, TC-K12 | Passed |
| NFR-11 | One shared header and footer | Marwan | TC-M01, TC-M02 | Passed |
| NFR-12 | Personal data handling | Ziad | Z10 checklist in `docs/security.md` | Passed |
| NFR-13 | Arabic names shown correctly | Ziad | TC-Z06 | Passed |

> TODO (everyone): NFR-07 and NFR-08 are not assigned to anyone in `TASKS.md`. Check the SRS and add
> them here with a test case, or write why they are not tested.
