<?php
// notes-save.php - counselor saves session notes (Khaled)

require_once __DIR__ . '/includes/functions.php';

// only counselors, and only with a POST form
$counselor = require_role('counselor');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('counselor-dashboard.php');
}
verify_csrf();

// read the form
$counselorId     = (int) $counselor['id'];
$bookingId       = (int) ($_POST['booking_id'] ?? 0);
$notes           = trim((string) ($_POST['notes'] ?? ''));
$recommendations = trim((string) ($_POST['recommendations'] ?? ''));

// check the input
if ($bookingId <= 0 || $recommendations === '') {
    flash('error', 'Write the recommendations for the student');
    redirect('counselor-dashboard.php');
}
if (mb_strlen($notes, 'UTF-8') > 5000 || mb_strlen($recommendations, 'UTF-8') > 5000) {
    flash('error', 'Notes and recommendations must be 5000 characters or fewer.');
    redirect('counselor-dashboard.php');
}

// lock the booking while we save the notes
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare(
        'SELECT b.id, b.counselor_id, b.status, sl.start_time
           FROM bookings b
           INNER JOIN availability_slots sl ON sl.id = b.slot_id
          WHERE b.id = ?
          FOR UPDATE'
    );
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();

    // the booking must exist and belong to this counselor
    if (!$booking) {
        $pdo->rollBack();
        error_page(404, 'Booking not found', 'This session does not exist.', 'counselor-dashboard.php', 'Back to dashboard');
    }
    if ((int) $booking['counselor_id'] !== $counselorId) {
        $pdo->rollBack();
        error_page(403, 'Access denied', 'You do not have permission to add notes to this session.', 'counselor-dashboard.php', 'Back to dashboard');
    }
    // only a confirmed session that already started
    if ($booking['status'] !== 'confirmed') {
        $pdo->rollBack();
        flash('error', 'Notes can only be saved for confirmed sessions.');
        redirect('counselor-dashboard.php');
    }

    $tz = new DateTimeZone('Africa/Cairo');
    if (new DateTime((string) $booking['start_time'], $tz) > new DateTime('now', $tz)) {
        $pdo->rollBack();
        flash('error', 'Notes can only be added after the session starts');
        redirect('counselor-dashboard.php');
    }

    // save the notes and mark the session as completed
    $pdo->prepare('INSERT INTO session_notes (booking_id, notes, recommendations) VALUES (?, ?, ?)')
        ->execute([$bookingId, $notes !== '' ? $notes : null, $recommendations]);
    $pdo->prepare("UPDATE bookings SET status = 'completed' WHERE id = ?")->execute([$bookingId]);

    $pdo->commit();
    flash('success', 'Notes saved. The session is marked completed and the student can see your recommendations.');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // 1062 means notes were already saved for this booking
    if (($e->errorInfo[1] ?? null) === 1062) {
        flash('error', 'Notes have already been saved for this session.');
    } else {
        error_log('Notes save failed: ' . $e->getMessage());
        flash('error', 'Could not save notes. Please try again.');
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Notes save failed: ' . $e->getMessage());
    flash('error', 'Could not save notes. Please try again.');
}

redirect('counselor-dashboard.php');