<?php
declare(strict_types=1);

/**
 * Search active, approved counselors. Search text covers name, title, bio and specialties.
 */
function find_counselors(string $q = '', string $specialty = '', float $minRating = 0): array
{
    $pdo = db();
    $where = ["u.role = 'counselor'", "u.status = 'active'"];
    $params = [];

    $q = trim($q);
    if ($q !== '') {
        $where[] = "(u.full_name LIKE ? ESCAPE '!' OR cp.title LIKE ? ESCAPE '!' OR cp.bio LIKE ? ESCAPE '!' OR cp.specialties LIKE ? ESCAPE '!')";
        $literal = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);
        $like = '%' . $literal . '%';
        array_push($params, $like, $like, $like, $like);
    }

    $specialty = trim($specialty);
    if ($specialty !== '') {
        // specialties are comma-separated in the agreed schema.
        $where[] = "FIND_IN_SET(?, REPLACE(cp.specialties, ', ', ',')) > 0";
        $params[] = $specialty;
    }

    $where[] = "cp.avg_rating >= ?";
    $params[] = max(0, min(5, $minRating));

    $sql = "SELECT u.id, u.full_name, cp.title, cp.bio, cp.specialties,
                   cp.experience_years, cp.qualifications, cp.avg_rating, cp.review_count
            FROM users u
            INNER JOIN counselor_profiles cp ON cp.user_id = u.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY cp.avg_rating DESC, cp.review_count DESC, u.full_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function counselor_specialties(): array
{
    $rows = db()->query("SELECT specialties FROM counselor_profiles cp
        INNER JOIN users u ON u.id = cp.user_id
        WHERE u.role='counselor' AND u.status='active' AND cp.specialties IS NOT NULL
        ORDER BY u.full_name")->fetchAll(PDO::FETCH_COLUMN);
    $all = [];
    foreach ($rows as $row) {
        foreach (explode(',', (string) $row) as $item) {
            $item = trim($item);
            if ($item !== '') $all[$item] = $item;
        }
    }
    $values = array_values($all);
    natcasesort($values);
    return array_values($values);
}
