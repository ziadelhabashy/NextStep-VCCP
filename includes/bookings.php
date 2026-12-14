
<?php

function bookings_for_user(array $user, string $scope = 'all'): array
{
    $role = $user['role'] ?? '';
    $id = (int) ($user['id'] ?? 0);

    if (!in_array($role, ['student', 'counselor'], true) || $id < 1) {
        return [];
    }

    $ownerColumn = $role === 'student' ? 'b.student_id' : 'b.counselor_id';
    $otherName = $role === 'student' ? 'c.full_name' : 's.full_name';

    $sql = "SELECT
                b.id,
                b.student_id,
                b.counselor_id,
                b.slot_id,
                b.topic,
                b.status,
                b.meeting_link,
                sl.start_time,
                $otherName AS other_name,
                IF(b.student_id = ?, b.counselor_id, b.student_id) AS other_id,
                r.id AS review_id,
                sn.recommendations
            FROM bookings b
            INNER JOIN availability_slots sl ON sl.id = b.slot_id
            INNER JOIN users s ON s.id = b.student_id
            INNER JOIN users c ON c.id = b.counselor_id
            LEFT JOIN reviews r ON r.booking_id = b.id
            LEFT JOIN session_notes sn ON sn.booking_id = b.id
            WHERE $ownerColumn = ?";

    $params = [$id, $id];

    if ($scope === 'upcoming') {
        $sql .= " AND b.status IN ('pending', 'confirmed')
                  AND sl.start_time >= DATE_SUB(NOW(), INTERVAL 1 HOUR)";
        $sql .= " ORDER BY sl.start_time ASC";
    } elseif ($scope === 'past') {
        $sql .= " AND (
                    b.status NOT IN ('pending', 'confirmed')
                    OR sl.start_time < DATE_SUB(NOW(), INTERVAL 1 HOUR)
                  )";
        $sql .= " ORDER BY sl.start_time DESC";
    } else {
        $sql .= " ORDER BY sl.start_time DESC";
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function can_cancel(array $booking): bool
{
    if (!in_array($booking['status'] ?? '', ['pending', 'confirmed'], true)) {
        return false;
    }

    if (empty($booking['start_time'])) {
        return false;
    }

    $timezone = new DateTimeZone('Africa/Cairo');
    $start = new DateTime((string) $booking['start_time'], $timezone);
    $now = new DateTime('now', $timezone);

    return ($start->getTimestamp() - $now->getTimestamp()) >= 24 * 60 * 60;
}

function can_join(array $booking): bool
{
    if (
        ($booking['status'] ?? '') !== 'confirmed'
        || empty($booking['start_time'])
    ) {
        return false;
    }

    $timezone = new DateTimeZone('Africa/Cairo');
    $start = new DateTime((string) $booking['start_time'], $timezone);
    $now = new DateTime('now', $timezone);

    $delta = $now->getTimestamp() - $start->getTimestamp();

    return $delta >= -600 && $delta <= 3600;
}
