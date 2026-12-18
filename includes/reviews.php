<?php
// includes/reviews.php - review helpers (Youssef)

// Updates a counselor's average rating and review count.
function recalculate_rating(int $counselorId): void
{
    $pdo = db();
    $stmt = $pdo->prepare("SELECT COUNT(*) AS review_count, COALESCE(ROUND(AVG(r.rating), 1), 0) AS avg_rating
        FROM reviews r INNER JOIN bookings b ON b.id = r.booking_id
        WHERE b.counselor_id = ?");
    $stmt->execute([$counselorId]);
    $stats = $stmt->fetch();
    $update = $pdo->prepare("UPDATE counselor_profiles SET avg_rating = ?, review_count = ? WHERE user_id = ?");
    $update->execute([(float) $stats['avg_rating'], (int) $stats['review_count'], $counselorId]);
}
