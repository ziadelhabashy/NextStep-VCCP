<?php
/*
  File:   booking-action.php
  Owner:  Khaled Mohamed
  Covers: FR-17, FR-20, NFR-02, NFR-05, NFR-10 (Tasks K5, K6)
*/
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$counselor = require_role('counselor');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('counselor-dashboard.php');
}
verify_csrf();

$bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT) ?: 0;
$action    = (string) ($_POST['action'] ?? '');

if ($bookingId <= 0 || !in_array($action, ['accept', 'decline'], true)) {
    error_page(400, 'Invalid request', 'Invalid booking action.', 'counselor-dashboard.php', 'Back to dashboard');
}

function generate_unique_meet_link(PDO $pdo): string
{
    $chars = 'abcdefghijklmnopqrstuvwxyz';
    for ($attempt = 0; $attempt < 10; $attempt++) {
        $p1 = '';
        $p2 = '';
        for ($i = 0; $i < 4; $i++) $p1 .= $chars[random_int(0, 25)];
        for ($i = 0; $i < 3; $i++) $p2 .= $chars[random_int(0, 25)];
        $link = 'https://meet.google.com/nxs-' . $p1 . '-' . $p2;
        $chk  = $pdo->prepare('SELECT 1 FROM bookings WHERE meeting_link = ? LIMIT 1');
        $chk->execute([$link]);
        if (!$chk->fetchColumn()) {
            return $link;
        }
    }
    return 'https://meet.google.com/nxs-' . bin2hex(random_bytes(4));
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT id, counselor_id, slot_id, status FROM bookings WHERE id = ? FOR UPDATE');
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();

    if (!$booking) {
        $pdo->rollBack();
        error_page(404, 'Booking not found', 'This booking does not exist.', 'counselor-dashboard.php', 'Back to dashboard');
    }
    if ((int) $booking['counselor_id'] !== (int) $counselor['id']) {
        $pdo->rollBack();
        error_page(403, 'Access denied', 'You do not have permission to manage this booking.', 'counselor-dashboard.php', 'Back to dashboard');
    }
    if ($booking['status'] !== 'pending') {
        $pdo->rollBack();
        flash('error', 'This booking was already answered');
        redirect('counselor-dashboard.php');
    }

    if ($action === 'accept') {
        $meetingLink = generate_unique_meet_link($pdo);
        $pdo->prepare("UPDATE bookings SET status = 'confirmed', meeting_link = ? WHERE id = ? AND status = 'pending'")
            ->execute([$meetingLink, $bookingId]);
        $pdo->commit();
        flash('success', 'Booking confirmed. A meeting link was sent to the student.');
    } else {
        $pdo->prepare("UPDATE bookings SET status = 'declined' WHERE id = ? AND status = 'pending'")
            ->execute([$bookingId]);
        $pdo->prepare('UPDATE availability_slots SET is_booked = 0 WHERE id = ?')
            ->execute([(int) $booking['slot_id']]);
        $pdo->commit();
        flash('success', 'Booking declined. The slot is free again.');
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Booking action failed: ' . $e->getMessage());
    flash('error', 'Could not update the booking. Please try again.');
}

redirect('counselor-dashboard.php');