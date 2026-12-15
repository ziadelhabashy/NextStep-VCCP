# Joining the documents (task M10)

Owner: Marwan Farag. This folder is where the four Phase 2 documents are put together before they are
submitted. Each member writes their own parts (see "Documents" under their name in `TASKS.md`), then
pastes them into the matching section here or sends them to Marwan, who joins them using
[template.md](template.md).

| File | What it is | Status |
| --- | --- | --- |
| [template.md](template.md) | The format every document follows: cover page, headings, numbering, figures, tables | Ready |
| [traceability.md](traceability.md) | Requirement against test case table | Draft: every row needs its owner to confirm the requirement wording against the SRS |
| [srs.md](srs.md) | Outline of the joined SRS with the owner of each section | Skeleton, waiting for updates |
| [sdd.md](sdd.md) | Outline of the joined SDD with the owner of each section | Skeleton, waiting for every member |
| [testing.md](testing.md) | Testing document: test plan and every member's test case table | Skeleton; test plan and performance and backup results written |
| [final-report.md](final-report.md) | Final report | Skeleton, written last |

## What is still missing

Each `> TODO (name)` line in these files marks a part that has not been written yet.
To see them all, search the folder for `TODO`.

- **Ziad:** SDD sequence diagrams, session and security design, ER diagram of users; Testing TC-Z01 to TC-Z18 results table; SRS Sections 5 and 6 updates.
- **Yassin:** SDD scoring flowchart, free test sequence diagram, assessment ER diagram, upload design; Testing TC-Y01 to TC-Y16 with the TC-Y09 comparison table.
- **Khaled:** SDD booking status diagram, booking and accept sequence diagrams, double-booking design; Testing TC-K01 to TC-K16 with the TC-K07 commands; SRS FR-20 wording.
- **Youssef:** SDD messages and reviews ER diagram, cancel and message sequence diagrams, search design, time rules; Testing TC-J01 to TC-J18 with the TC-J10 seeding.
- **Marwan:** SDD architecture diagram, deployment view, admin design; Testing TC-M01 to TC-M16 table and NFR-05 privacy cases list; final report text.
- **Everyone:** the SRS itself is not in the repository. Add the final SRS (or its requirement list) so the traceability table can be checked against the real requirement names.

## How to join

1. Every member finishes their parts in this folder (or in a Word file that follows `template.md`).
2. Marwan copies each part into one Word document per deliverable, in the order of the outline files.
3. Number the headings, figures and tables, then update the table of contents (References > Update Table).
4. Check every requirement in `traceability.md` has at least one test case with a result.
5. Export each document to PDF and submit.
