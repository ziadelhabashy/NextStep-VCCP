<?php
// join.php - opens the meeting link of a booking (Youssef)

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';
// students and counselors open the meeting from here
$user = require_role('student', 'counselor');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) error_page(400, 'Invalid booking', 'The booking id is invalid.');
$column = $user['role'] === 'student' ? 'student_id' : 'counselor_id';
// find the booking (it must belong to this user)
$stmt = db()->prepare("SELECT b.*, sl.start_time FROM bookings b INNER JOIN availability_slots sl ON sl.id=b.slot_id WHERE b.id=? AND b.$column=?");
$stmt->execute([$id, $user['id']]);
$booking = $stmt->fetch();
if (!$booking) error_page(403, 'Access denied', 'This booking does not belong to your account.', dashboard_for($user['role']), 'Back');
// the link only works from 10 minutes before to 60 minutes after the start
if (!can_join($booking)) {
    error_page(403, 'Session unavailable', 'The session can be joined from 10 minutes before its start until 60 minutes after it begins.', $user['role'] === 'student' ? 'bookings.php' : 'counselor-dashboard.php', 'Back to bookings');
}
$meetingLink = (string)$booking['meeting_link'];
// The counselor pasted this link; check it again before redirecting.
if (clean_meeting_link($meetingLink) === null) {
    error_page(503, 'Meeting link unavailable', 'The counselor has not provided a valid meeting link yet.', $user['role'] === 'student' ? 'bookings.php' : 'counselor-dashboard.php', 'Back');
}
// open the meeting
header('Location: ' . $meetingLink, true, 302);
exit;
