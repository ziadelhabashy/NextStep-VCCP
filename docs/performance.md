# Performance tests (NFR-06)

## TC-Y11: assessment submission under 2 seconds

**Requirement:** after the student presses "See my results", the results page is shown in under 2 seconds.

**What is measured:** from pressing the button to the results page being fully loaded. This includes
the POST to `assessment.php` (check the 30 answers, score them, save the result), the redirect, and
loading `results.php` with its bars.

**How to test in the browser:**

1. Log in as `yassin@nextstep.test` and open **Assessment**.
2. Press F12, open the **Network** tab and tick **Preserve log**.
3. Answer all 30 questions and press **See my results**.
4. Read **Finish** (or **Load**) at the bottom of the Network tab. It must be under 2 s.

**How to test from the command line** (many runs, no browser): log in with `curl` keeping the cookie,
read the `csrf_token` and the question ids from `assessment.php`, then post all answers with
`curl -L -w "%{time_total}"`, which times the POST, the redirect and `results.php` together.

**Why it is fast:** one `SELECT` for the active questions, scoring in PHP (30 numbers), one `INSERT`
into `assessment_results`, then one redirect. `assessment_results` has an index on
`(student_id, taken_at)`, so the results page and the past results list stay fast as rows are added.

### Results

| Date | Where | How | Runs | Time | Pass |
| --- | --- | --- | --- | --- | --- |
| 15 Dec 2026 | XAMPP on Ziad's laptop (Windows) | Browser, button press to results page loaded | 1 | 0.09 s (redirect 0.02 s) | Yes |
| 15 Dec 2026 | Test server (Apache, PHP 8.3, MariaDB, Linux) | `curl`, POST + redirect + results page | 10 | 0.004 s to 0.006 s each | Yes |

## TC-M16: load test and page load times

See `docs/backup.md`, section "Test results (TC-M15, TC-M16)".
