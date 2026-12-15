# Document template

Every document (SRS, SDD, Testing document, final report) uses the same format so the joined file
looks like one document.

## Cover page

- NextStep: Virtual Career Counseling Platform
- Document name and version (for example "Software Design Document, version 2.0")
- Team 38, Software Engineering course
- Members: Ziad El-Habashy, Yassin Elnaggar, Khaled Mohamed, Youssef Wael, Marwan Farag
- Submission date

## Page setup

- A4, margins 2.5 cm
- Body text: Calibri 11, line spacing 1.15, 6 pt after each paragraph
- Headings: Heading 1 (16 pt), Heading 2 (13 pt), Heading 3 (11 pt bold), numbered 1, 1.1, 1.1.1
- Header: document name on the left, "NextStep" on the right. Footer: page number "Page X of Y"
- Table of contents after the cover page; list of figures and list of tables after it

## Writing rules

- Use the same names as the code and the SRS: requirement ids `FR-xx` and `NFR-xx`, test case ids
  `TC-Z01`, `TC-Y01`, `TC-K01`, `TC-J01`, `TC-M01`, page names such as `bookings.php`.
- Write in the present tense ("The system shows ...").
- Put code, file names and SQL in a monospace font (Consolas 10).

## Figures and tables

- Every figure and table has a numbered caption: "Figure 3.2: Booking sequence diagram",
  "Table 4.1: Test cases for booking". Captions go under figures and above tables.
- Diagrams: draw.io (diagrams.net) or StarUML, exported as PNG at 150% zoom, same colours for every diagram.
- Refer to each figure or table in the text before it appears.

## Test case table (Testing document)

Every test case uses these columns:

| ID | Requirement | Steps | Test data | Expected result | Actual result | Pass/Fail | Tested by, date |
| --- | --- | --- | --- | --- | --- | --- | --- |

## Section owner tag

While the documents are being written, start each section with the owner's name in brackets, for
example `[Khaled]`. Marwan removes the tags when joining.
