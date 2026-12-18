<?php
// book.php - a student books a slot (Khaled)

require_once __DIR__ . '/includes/functions.php';

// only students can book, and only with a POST form
$student = require_role('student');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('counselors.php');
}
verify_csrf();

// read the form
$slotId      = (int) ($_POST['slot_id'] ?? 0);
$counselorId = (int) ($_POST['counselor_id'] ?? 0);
$topic       = trim((string) ($_POST['topic'] ?? ''));

$fallbackRedirect = $counselorId > 0 ? 'counselor.php?id=' . $counselorId : 'counselors.php';

// check the input
if ($slotId <= 0) {
    flash('error', 'Please select an available time slot');
    redirect($fallbackRedirect);
}

if (mb_strlen($topic, 'UTF-8') > 255) {
    flash('error', 'Topic can be at most 255 characters');
    redirect($fallbackRedirect);
}

// lock the slot so two students can not book it at the same time
$pdo->beginTransaction();
try {
    // Lock the slot row so concurrent requests wait until this transaction finishes
    $stmt = $pdo->prepare(
        "SELECT s.id, s.counselor_id, s.start_time, s.is_booked, u.status AS counselor_status
           FROM availability_slots s
           INNER JOIN users u ON u.id = s.counselor_id AND u.role = 'counselor'
          WHERE s.id = ?
          FOR UPDATE"
    );
    $stmt->execute([$slotId]);
    $slot = $stmt->fetch();

    // the slot must exist, be free and be in the future
    if (
        !$slot
        || (int) $slot['is_booked'] !== 0
        || $slot['counselor_status'] !== 'active'
        || strtotime((string) $slot['start_time']) <= time()
    ) {
        $pdo->rollBack();
        flash('error', 'This time was just taken, please choose another');
        redirect($slot ? 'counselor.php?id=' . (int) $slot['counselor_id'] : $fallbackRedirect);
    }

    $actualCounselorId = (int) $slot['counselor_id'];

    // mark the slot as booked and save the booking
    $pdo->prepare('UPDATE availability_slots SET is_booked = 1 WHERE id = ?')
        ->execute([$slotId]);

    $pdo->prepare(
        "INSERT INTO bookings (student_id, counselor_id, slot_id, topic, status)
         VALUES (?, ?, ?, ?, 'pending')"
    )->execute([
        (int) $student['id'],
        $actualCounselorId,
        $slotId,
        $topic !== '' ? $topic : null,
    ]);

    $pdo->commit();
    flash('success', 'Booking requested. The counselor will confirm it.');
    redirect('bookings.php');
} catch (Throwable $e) {
    // something failed: undo everything
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Booking failed: ' . $e->getMessage());
    flash('error', 'This time was just taken, please choose another');
    redirect($fallbackRedirect);
}