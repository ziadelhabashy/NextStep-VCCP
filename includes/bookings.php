<?php
// includes/bookings.php - booking helpers (Youssef)

function bookings_for_user(array $user, string $scope = 'all'): array
{
    $role = $user['role'] ?? '';
    $id = (int) ($user['id'] ?? 0);

    // only students and counselors have bookings
    if (!in_array($role, ['student', 'counselor'], true) || $id < 1) {
        return [];
    }

    // students see the counselor's name, counselors see the student's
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

    // upcoming: pending or confirmed and not finished yet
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

// a booking can be cancelled up to 24 hours before the start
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

// the meeting can be joined from 10 minutes before to 60 minutes after the start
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

// Checks the meeting link the counselor pasted. Returns the clean link,
// or null and sets $error.
function clean_meeting_link(string $raw, ?string &$error = null): ?string
{
    $link = trim($raw);
    $error = null;

    if ($link === '') {
        $error = 'Paste the meeting link (for example a Google Meet, Zoom or Teams link).';
    } elseif (strlen($link) > 255) {
        $error = 'The meeting link is too long (255 characters at most).';
    } elseif (preg_match('/\s/', $link) || !filter_var($link, FILTER_VALIDATE_URL)) {
        $error = 'The meeting link is not a valid web address.';
    } elseif (strtolower((string) parse_url($link, PHP_URL_SCHEME)) !== 'https') {
        $error = 'The meeting link must start with https://';
    } elseif (parse_url($link, PHP_URL_USER) !== null || parse_url($link, PHP_URL_PASS) !== null) {
        $error = 'The meeting link must not contain a user name or password.';
    } elseif (!preg_match('/^[a-z0-9-]+(\.[a-z0-9-]+)+$/i', (string) parse_url($link, PHP_URL_HOST))) {
        $error = 'The meeting link must use a normal domain name (like meet.google.com).';
    }

    return $error === null ? $link : null;
}

// Short name of a meeting link, for example "meet.google.com".
function meeting_link_host(?string $link): string
{
    return strtolower((string) parse_url((string) $link, PHP_URL_HOST));
}
