<?php
// includes/messages.php - message helpers (Youssef)

function unread_count(int $userId): int
{
    // number of unread messages for the menu badge
    $stmt = db()->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0');
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}

// Returns the people this user has a booking with (pending, confirmed or completed).
function message_contacts(array $user): array
{
    $id = (int)$user['id'];
    // students talk to their counselors, counselors to their students
    if (($user['role'] ?? '') === 'student') {
        $sql = "SELECT DISTINCT u.id, u.full_name,
                (SELECT MAX(m.sent_at) FROM messages m WHERE
                    (m.sender_id=? AND m.receiver_id=u.id) OR (m.sender_id=u.id AND m.receiver_id=?)) AS last_message,
                (SELECT COUNT(*) FROM messages m WHERE m.sender_id=u.id AND m.receiver_id=? AND m.is_read=0) AS unread
            FROM bookings b INNER JOIN users u ON u.id=b.counselor_id
            WHERE b.student_id=? AND b.status IN ('pending','confirmed','completed')
            ORDER BY last_message DESC, u.full_name";
        $params = [$id,$id,$id,$id];
    } else {
        $sql = "SELECT DISTINCT u.id, u.full_name,
                (SELECT MAX(m.sent_at) FROM messages m WHERE
                    (m.sender_id=? AND m.receiver_id=u.id) OR (m.sender_id=u.id AND m.receiver_id=?)) AS last_message,
                (SELECT COUNT(*) FROM messages m WHERE m.sender_id=u.id AND m.receiver_id=? AND m.is_read=0) AS unread
            FROM bookings b INNER JOIN users u ON u.id=b.student_id
            WHERE b.counselor_id=? AND b.status IN ('pending','confirmed','completed')
            ORDER BY last_message DESC, u.full_name";
        $params = [$id,$id,$id,$id];
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// true if the two users have a booking together, so they can message each other
function is_message_contact(int $userId, int $otherId): bool
{
    $stmt = db()->prepare("SELECT 1 FROM bookings
        WHERE status IN ('pending','confirmed','completed')
          AND ((student_id=? AND counselor_id=?) OR (student_id=? AND counselor_id=?))
        LIMIT 1");
    $stmt->execute([$userId,$otherId,$otherId,$userId]);
    return (bool)$stmt->fetchColumn();
}
