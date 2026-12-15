# Messages after every action (task M4, FR-27)

Every action file ends with `flash($type, $message)` and `redirect(...)`, so no action ends silently.
Use the exact text from this table. Success messages are `success` (green), problems are `error` (red),
and `warning` (yellow) is only for "you need to do something first" messages.

Field errors (shown next to one field, not as a flash) use the same wording as `assets/js/main.js`:
"Enter your full name.", "Enter a valid email address, like name@example.com.", "Password must be at least 8 characters.",
"Passwords don't match.", "Enter your password.", "Enter your current password.".

**Status:** ✅ built and checked · ⬜ not built yet (the owner uses this text when building it)

## Accounts (Ziad)

| Action | File | Success | Error | Status |
| --- | --- | --- | --- | --- |
| Register (student) | register.php | Welcome to NextStep. Start with the career assessment to see which fields fit you. | Field errors; "An account with this email already exists. Log in instead." | ✅ |
| Register (counselor) | register.php | *warning:* Your application is waiting for admin approval | Field errors | ✅ |
| Log in | login.php | (goes to the dashboard) | Email or password is not correct / Your counselor account is waiting for approval / This account has been deactivated | ✅ |
| Log out | logout.php | You have logged out | – | ✅ |
| Forgot password | forgot-password.php | If this email has an account, we sent a reset link | Field error on the email | ✅ |
| Reset password | reset-password.php | Your password has been changed. Log in with your new password | This link is not valid or has expired | ✅ |
| Change password | change-password.php | Your password has been changed | Current password is not correct. / New password must be different from the current one. | ✅ |
| Session timeout | every page | *warning:* You were logged out after 30 minutes without activity | – | ✅ |
| Page that needs a login | every page | *warning:* Please log in to continue | – | ✅ |

## Students (Yassin)

| Action | File | Success | Error | Status |
| --- | --- | --- | --- | --- |
| Save profile | student-dashboard.php | Profile saved | Field errors | ⬜ (on Yassin's branch) |
| Upload CV | student-dashboard.php | Profile saved | CV file must be 5 MB or smaller. / Invalid file: please upload a real PDF document. | ⬜ (on Yassin's branch) |
| Submit assessment | assessment.php | Assessment completed! Your interest code is ABC. | Answer every question to see your results | ⬜ (on Yassin's branch) |

## Bookings and sessions (Khaled, Youssef)

| Action | File | Success | Error | Status |
| --- | --- | --- | --- | --- |
| Book a session | book.php | Booking requested. The counselor will confirm it. | This time was just taken, please choose another | ⬜ |
| Accept booking | booking-action.php | Booking confirmed. A meeting link was sent to the student. | This booking was already answered | ⬜ |
| Decline booking | booking-action.php | Booking declined. The slot is free again. | This booking was already answered | ⬜ |
| Cancel booking | booking-cancel.php | Booking cancelled. | This booking can no longer be cancelled | ⬜ |
| Add slot | counselor-dashboard.php | Slot added. | Choose a date and time in the future. | ⬜ |
| Remove slot | counselor-dashboard.php | Slot removed. | A booked slot can not be removed | ⬜ |
| Save notes | notes-save.php | Notes saved. The session is marked completed and the student can see your recommendations. | Write the recommendations for the student | ⬜ |
| Send message | messages.php / counselor-messages.php | Message sent | Write a message first | ⬜ |
| Review a session | review.php | Thanks, your review was posted. | You can only review a completed session once | ⬜ |

## Admin (Marwan)

| Action | File | Success | Error | Status |
| --- | --- | --- | --- | --- |
| Approve counselor | admin-action.php | Counselor approved. They can now log in | This counselor is not waiting for approval | ✅ |
| Reject counselor | admin-action.php | Application rejected | This counselor is not waiting for approval | ✅ |
| Deactivate user | admin-action.php | Account deactivated | This account can not be changed / You can not change your own account | ✅ |
| Reactivate user | admin-action.php | Account reactivated | This account can not be changed | ✅ |
| Add question | admin-action.php | Question added | The question must be 1 to 255 characters / Choose one of the six categories | ✅ |
| Hide or show question | admin-action.php | Question hidden / Question shown again | At least 30 questions must stay active | ✅ |
| Publish resource | admin-action.php | Resource published | The title must be 1 to 200 characters / Choose a category / Write the content of the resource / The video link must be a YouTube link (https://www.youtube.com/... or https://youtu.be/...) | ✅ |
| Delete resource | admin-action.php | Resource deleted | Resource not found | ✅ |
| Remove review | admin-action.php | Review removed and the rating updated | Review not found | ✅ |

When an action file is built, its owner changes ⬜ to ✅. Marwan checks in Stage 3 that every row works
once with a success and once with an error (TC-M06).
