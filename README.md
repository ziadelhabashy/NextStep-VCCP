# NextStep – Phase 1 front end (Team 40)

- **By:** Ziad El-Habashy
- **Covers:** The whole Phase 1 front end

Built with plain **HTML5, CSS3 and JavaScript** only. No PHP, no server, no database, no frameworks or libraries.

## Open it

Double-click **`index.html`**. It runs in any modern browser and works offline, because the two fonts in `assets/fonts/`.

## Demo accounts (password: `password123`)

| Email | Role | Opens |
| --- | --- | --- |
| yassin@nextstep.test | Student | student-dashboard.html |
| nour@nextstep.test | Counselor | counselor-dashboard.html |
| admin@nextstep.test | Admin | admin-dashboard.html |

You can also register: a new student is logged in straight away, and a new counselor sees the "waiting for approval" message.

## Pages

| File | Page |
| --- | --- |
| index.html | Landing page |
| register.html, login.html, forgot-password.html, logout.html | Accounts |
| student-dashboard.html | Student dashboard and profile form |
| assessment.html, results.html | 30-question career assessment, interest code and results |
| free-test.html | Free test for visitors: they answer the questions without an account, then create an account to see their score |
| counselors.html | Counselor search and filters |
| explore-counselors.html | The counselor list for visitors, with a sign-up button to book |
| counselor-1.html to counselor-5.html | Counselor profiles with reviews and the booking form |
| bookings.html | Upcoming and past bookings, cancel, review form |
| messages.html, resources.html | Messaging and the resource library (student view) |
| counselor-dashboard.html | Booking requests, session notes, availability, profile |
| counselor-messages.html, counselor-resources.html | The same two pages with the counselor navigation |
| admin-dashboard.html | Approvals, users, assessment questions, resources, reviews |

## How it is organised

- **Every page is its own `.html` file** with the same header and footer markup.
- **`assets/css/style.css`** holds all the styling: colors, fonts, layout and the mobile-responsive design.
- **`assets/js/main.js`** holds all the behavior:
  - checking the login against the demo accounts and remembering who logged in (in the browser tab)
  - form validation
  - assessment scoring and the results page
  - search and filters, booking, accept and decline, messages
  - filling in dates relative to today
- **`assets/img/`** holds the logo icon and the favicons. **`assets/fonts/`** holds the fonts.

## What is simulated

There is no back end in Phase 1, so actions update the page on screen but nothing is saved. Refreshing a page brings it back to how it started. Saving real data is part of Phase 2.
