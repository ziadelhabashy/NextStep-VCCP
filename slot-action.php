<?php
/*
  File:   slot-action.php
  Owner:  Khaled Mohamed
  Covers: FR-15, NFR-02, NFR-05 (Task K3)
*/
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$counselor = require_role('counselor');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('counselor-dashboard.php?tab=availability#manage');
}
verify_csrf();

$counselorId = (int) $counselor['id'];
$action = (string) ($_POST['action'] ?? '');
$backUrl = 'counselor-dashboard.php?tab=availability#manage';

if ($action === 'add') {
    $date = trim((string) ($_POST['slot_date'] ?? ''));
    $rawTime = trim((string) ($_POST['slot_time'] ?? ''));
    $time = strlen($rawTime) >= 5 ? substr($rawTime, 0, 5) : $rawTime;

    $tz = new DateTimeZone('Africa/Cairo');
    $dt = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $time, $tz);

    if (!$dt) {
        flash('error', 'Invalid date or time format.');
        redirect($backUrl);
    }

    $now = new DateTime('now', $tz);
    if ($dt <= $now) {
        flash('error', 'Choose a date and time in the future (after ' . $now->format('Y-m-d H:i') . ').');
        redirect($backUrl);
    }

    $formattedStart = $dt->format('Y-m-d H:i:s');

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO availability_slots (counselor_id, start_time, is_booked)
             VALUES (?, ?, 0)'
        );
        $stmt->execute([$counselorId, $formattedStart]);
        flash('success', 'Slot added for ' . $formattedStart);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) === 1062) {
            flash('error', 'You already have a slot at this time.');
        } else {
            error_log('Add slot failed: ' . $e->getMessage());
            flash('error', 'Database error: ' . $e->getMessage());
        }
    }

    redirect($backUrl);
}

if ($action === 'remove') {
    $slotId = filter_input(INPUT_POST, 'slot_id', FILTER_VALIDATE_INT) ?: 0;
    if ($slotId <= 0) {
        flash('error', 'Invalid slot ID.');
        redirect($backUrl);
    }

    $stmt = $pdo->prepare(
        'DELETE FROM availability_slots
          WHERE id = ? AND counselor_id = ? AND is_booked = 0'
    );
    $stmt->execute([$slotId, $counselorId]);

    if ($stmt->rowCount() === 1) {
        flash('success', 'Slot removed.');
    } else {
        flash('error', 'A booked slot can not be removed.');
    }

    redirect($backUrl);
}

flash('error', 'Unknown action.');
redirect($backUrl);