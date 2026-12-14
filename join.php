<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';
$user = require_role('student', 'counselor');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) error_page(400, 'Invalid booking', 'The booking id is invalid.');
$column = $user['role'] === 'student' ? 'student_id' : 'counselor_id';
$stmt = db()->prepare("SELECT b.*, sl.start_time FROM bookings b INNER JOIN availability_slots sl ON sl.id=b.slot_id WHERE b.id=? AND b.$column=?");
$stmt->execute([$id, $user['id']]);
$booking = $stmt->fetch();
if (!$booking) error_page(403, 'Access denied', 'This booking does not belong to your account.', dashboard_for($user['role']), 'Back');
if (!can_join($booking)) {
    error_page(403, 'Session unavailable', 'The session can be joined from 10 minutes before its start until 60 minutes after it begins.', $user['role'] === 'student' ? 'bookings.php' : 'counselor-dashboard.php', 'Back to bookings');
}
$meetingLink = (string)$booking['meeting_link'];
if (!filter_var($meetingLink, FILTER_VALIDATE_URL) || !in_array((string)parse_url($meetingLink, PHP_URL_SCHEME), ['http', 'https'], true)) {
    error_page(503, 'Meeting link unavailable', 'The counselor has not provided a valid meeting link yet.', $user['role'] === 'student' ? 'bookings.php' : 'counselor-dashboard.php', 'Back');
}
header('Location: ' . $meetingLink, true, 302);
exit;
