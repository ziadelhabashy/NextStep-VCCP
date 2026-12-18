<?php
// booking-cancel.php - cancel a booking (Youssef)

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';
// students and counselors can cancel their own bookings
$user = require_role('student', 'counselor');
verify_csrf();
$bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
if (!$bookingId) error_page(400, 'Invalid booking', 'The booking id is invalid.', 'bookings.php', 'Back to bookings');
$column = $user['role'] === 'student' ? 'student_id' : 'counselor_id';
// find the booking (it must belong to this user)
$stmt = db()->prepare("SELECT b.*, sl.start_time FROM bookings b INNER JOIN availability_slots sl ON sl.id=b.slot_id WHERE b.id=? AND b.$column=?");
$stmt->execute([$bookingId, $user['id']]);
$booking = $stmt->fetch();
if (!$booking) error_page(403, 'Access denied', 'This booking does not belong to your account.', dashboard_for($user['role']), 'Back');
// only possible more than 24 hours before the start
if (!can_cancel($booking)) {
    flash('error', 'Bookings can only be cancelled up to 24 hours before the session');
    redirect($user['role'] === 'student' ? 'bookings.php' : 'counselor-dashboard.php');
}
$pdo = db();
// lock the booking, check again, then cancel it and free the slot
try {
    $pdo->beginTransaction();
    $lock = $pdo->prepare("SELECT b.status, sl.start_time FROM bookings b INNER JOIN availability_slots sl ON sl.id=b.slot_id WHERE b.id=? AND b.$column=? FOR UPDATE");
    $lock->execute([$bookingId, $user['id']]);
    $fresh = $lock->fetch();
    if (!$fresh || !can_cancel($fresh)) {
        $pdo->rollBack();
        flash('error', 'Bookings can only be cancelled up to 24 hours before the session');
        redirect($user['role'] === 'student' ? 'bookings.php' : 'counselor-dashboard.php');
    }
    $pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=?")->execute([$bookingId]);
    $pdo->prepare("UPDATE availability_slots SET is_booked=0 WHERE id=?")->execute([$booking['slot_id']]);
    $pdo->commit();
    flash('success', 'Booking cancelled');
} catch (Throwable $e) {
    // something failed: undo
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Booking cancellation failed: ' . $e->getMessage());
    flash('error', 'The booking could not be cancelled. Please try again.');
}
redirect($user['role'] === 'student' ? 'bookings.php' : 'counselor-dashboard.php');
