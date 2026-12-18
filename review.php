<?php
// review.php - student reviews a finished session (Youssef)

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/reviews.php';
// only students write reviews
$user = require_role('student');
verify_csrf();

$bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
$comment = trim((string)($_POST['comment'] ?? ''));

// check the input: rating 1 to 5, comment up to 1000 characters
if (!$bookingId || !$rating || $rating < 1 || $rating > 5 || mb_strlen($comment, 'UTF-8') > 1000) {
    flash('error', 'Please provide a valid rating from 1 to 5 and a review no longer than 1000 characters.');
    redirect('bookings.php');
}

$pdo = db();
// lock the booking and check it belongs to this student
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id, counselor_id, status FROM bookings WHERE id=? AND student_id=? FOR UPDATE");
    $stmt->execute([$bookingId, (int)$user['id']]);
    $booking = $stmt->fetch();

    if (!$booking) {
        $pdo->rollBack();
        error_page(403, 'Access denied', 'This booking does not belong to your account.', 'bookings.php', 'Back to bookings');
    }
    // only completed sessions can be reviewed
    if ($booking['status'] !== 'completed') {
        $pdo->rollBack();
        flash('error', 'Only completed sessions can be reviewed.');
        redirect('bookings.php');
    }

    // only one review for each booking
    $existing = $pdo->prepare('SELECT id FROM reviews WHERE booking_id=?');
    $existing->execute([$bookingId]);
    if ($existing->fetchColumn()) {
        $pdo->rollBack();
        flash('error', 'You already rated this session');
        redirect('bookings.php');
    }

    // save the review and update the counselor's rating
    $insert = $pdo->prepare('INSERT INTO reviews (booking_id, rating, comment) VALUES (?, ?, ?)');
    $insert->execute([$bookingId, $rating, $comment === '' ? null : $comment]);
    recalculate_rating((int)$booking['counselor_id']);
    $pdo->commit();
    flash('success', 'Thanks, your review was posted.');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // 23000 means a review for this booking already exists
    if ($e->getCode() === '23000') {
        flash('error', 'You already rated this session');
    } else {
        error_log('Review save failed: ' . $e->getMessage());
        flash('error', 'Your review could not be saved. Please try again.');
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Review save failed: ' . $e->getMessage());
    flash('error', 'Your review could not be saved. Please try again.');
}
redirect('bookings.php');
