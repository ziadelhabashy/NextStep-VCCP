<?php
// booking-action.php - counselor accepts or declines a booking, or edits the meeting link (Khaled)

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';

// only counselors, and only with a POST form
$counselor = require_role('counselor');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('counselor-dashboard.php');
}
verify_csrf();

$bookingId = (int) ($_POST['booking_id'] ?? 0);
$action    = (string) ($_POST['action'] ?? '');

// check the booking id and the action
if ($bookingId <= 0 || !in_array($action, ['accept', 'decline', 'set_link'], true)) {
    error_page(400, 'Invalid request', 'Invalid booking action.', 'counselor-dashboard.php', 'Back to dashboard');
}

// Accept and set_link need a pasted meeting link.
$meetingLink = null;
// accept and set_link need a valid meeting link
if ($action !== 'decline') {
    $meetingLink = clean_meeting_link((string) ($_POST['meeting_link'] ?? ''), $linkError);
    if ($meetingLink === null) {
        flash('error', $linkError);
        redirect('counselor-dashboard.php');
    }
}

// lock the booking while we change it
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT id, counselor_id, slot_id, status FROM bookings WHERE id = ? FOR UPDATE');
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();

    // the booking must exist and belong to this counselor
    if (!$booking) {
        $pdo->rollBack();
        error_page(404, 'Booking not found', 'This booking does not exist.', 'counselor-dashboard.php', 'Back to dashboard');
    }
    if ((int) $booking['counselor_id'] !== (int) $counselor['id']) {
        $pdo->rollBack();
        error_page(403, 'Access denied', 'You do not have permission to manage this booking.', 'counselor-dashboard.php', 'Back to dashboard');
    }
    $expected = $action === 'set_link' ? 'confirmed' : 'pending';
    // the booking must be in the right status for this action
    if ($booking['status'] !== $expected) {
        $pdo->rollBack();
        flash('error', $action === 'set_link'
            ? 'The meeting link can only be changed for a confirmed booking.'
            : 'This booking was already answered');
        redirect('counselor-dashboard.php');
    }

    if ($meetingLink !== null) {
        // Each booking gets its own link. The UNIQUE key on
        // bookings.meeting_link also enforces this if two requests race.
        $chk = $pdo->prepare('SELECT 1 FROM bookings WHERE meeting_link = ? AND id <> ? LIMIT 1');
        $chk->execute([$meetingLink, $bookingId]);
        if ($chk->fetchColumn()) {
            $pdo->rollBack();
            flash('error', 'That meeting link is already used by another booking. Create a new meeting and paste its link.');
            redirect('counselor-dashboard.php');
        }
    }

    // do the action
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
        // a declined booking frees the slot again
        $pdo->prepare('UPDATE availability_slots SET is_booked = 0 WHERE id = ?')
            ->execute([(int) $booking['slot_id']]);
        $pdo->commit();
        flash('success', 'Booking declined. The slot is free again.');
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // 23000 means the meeting link is already used by another booking
    if ($e->getCode() === '23000') {
        flash('error', 'That meeting link is already used by another booking. Create a new meeting and paste its link.');
        // back to the dashboard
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