<?php
/*
  File:   booking-action.php
  Owner:  Khaled Mohamed
  Covers: FR-17, FR-20, NFR-02, NFR-05, NFR-10 (Tasks K5, K6)
  FR-20 decision (b): the counselor pastes the meeting link when accepting,
  and can change it later while the booking is confirmed (action set_link).
*/
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';

$counselor = require_role('counselor');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('counselor-dashboard.php');
}
verify_csrf();

$bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT) ?: 0;
$action    = (string) ($_POST['action'] ?? '');

if ($bookingId <= 0 || !in_array($action, ['accept', 'decline', 'set_link'], true)) {
    error_page(400, 'Invalid request', 'Invalid booking action.', 'counselor-dashboard.php', 'Back to dashboard');
}

// Accept and set_link need a pasted meeting link (FR-20, option b).
$meetingLink = null;
if ($action !== 'decline') {
    $meetingLink = clean_meeting_link((string) ($_POST['meeting_link'] ?? ''), $linkError);
    if ($meetingLink === null) {
        flash('error', $linkError);
        redirect('counselor-dashboard.php');
    }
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
    $expected = $action === 'set_link' ? 'confirmed' : 'pending';
    if ($booking['status'] !== $expected) {
        $pdo->rollBack();
        flash('error', $action === 'set_link'
            ? 'The meeting link can only be changed for a confirmed booking.'
            : 'This booking was already answered');
        redirect('counselor-dashboard.php');
    }

    if ($meetingLink !== null) {
        // Each booking gets its own link (K6, TC-K15). The UNIQUE key on
        // bookings.meeting_link also enforces this if two requests race.
        $chk = $pdo->prepare('SELECT 1 FROM bookings WHERE meeting_link = ? AND id <> ? LIMIT 1');
        $chk->execute([$meetingLink, $bookingId]);
        if ($chk->fetchColumn()) {
            $pdo->rollBack();
            flash('error', 'That meeting link is already used by another booking. Create a new meeting and paste its link.');
            redirect('counselor-dashboard.php');
        }
    }

    if ($action === 'accept') {
        $pdo->prepare("UPDATE bookings SET status = 'confirmed', meeting_link = ? WHERE id = ? AND status = 'pending'")
            ->execute([$meetingLink, $bookingId]);
        $pdo->commit();
        flash('success', 'Booking confirmed. The student can join with your meeting link.');
    } elseif ($action === 'set_link') {
        $pdo->prepare("UPDATE bookings SET meeting_link = ? WHERE id = ? AND status = 'confirmed'")
            ->execute([$meetingLink, $bookingId]);
        $pdo->commit();
        flash('success', 'Meeting link updated.');
    } else {
        $pdo->prepare("UPDATE bookings SET status = 'declined' WHERE id = ? AND status = 'pending'")
            ->execute([$bookingId]);
        $pdo->prepare('UPDATE availability_slots SET is_booked = 0 WHERE id = ?')
            ->execute([(int) $booking['slot_id']]);
        $pdo->commit();
        flash('success', 'Booking declined. The slot is free again.');
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($e->getCode() === '23000') {
        flash('error', 'That meeting link is already used by another booking. Create a new meeting and paste its link.');
        redirect('counselor-dashboard.php');
    }
    error_log('Booking action failed: ' . $e->getMessage());
    flash('error', 'Could not update the booking. Please try again.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Booking action failed: ' . $e->getMessage());
    flash('error', 'Could not update the booking. Please try again.');
}

redirect('counselor-dashboard.php');