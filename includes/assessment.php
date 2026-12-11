<?php
/*
  By:     Yassin Elnaggar
  Covers: FR-09, FR-10, FR-11, FR-12, FR-22, NFR-05
*/

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

const HOLLAND_ORDER = ['R', 'I', 'A', 'S', 'E', 'C'];

const HOLLAND_NAMES = [
    'R' => 'Realistic',
    'I' => 'Investigative',
    'A' => 'Artistic',
    'S' => 'Social',
    'E' => 'Enterprising',
    'C' => 'Conventional',
];

const DEFAULT_CAREER_FIELDS = [
    'R' => ['Mechanical engineering', 'Civil engineering', 'Network technician', 'Architecture technologist'],
    'I' => ['Software engineering', 'Data science', 'Medical research', 'Cybersecurity analysis'],
    'A' => ['UI/UX design', 'Graphic design', 'Content creation', 'Interior design'],
    'S' => ['Teaching', 'Human resources', 'Psychology and counseling', 'Nursing'],
    'E' => ['Marketing', 'Sales management', 'Entrepreneurship', 'Product management'],
    'C' => ['Accounting', 'Financial analysis', 'Data administration', 'Quality assurance'],
];

/**
 * Validates answers for the given questions.
 * Every question ID must have an integer answer in 1..5.
 * Returns ['valid' => bool, 'answers' => [qid => int], 'missing_ids' => [qid, ...]].
 */
function validate_assessment_answers(array $questions, array $rawAnswers): array
{
    $cleaned = [];
    $missing = [];

    foreach ($questions as $q) {
        $qid = (int) ($q['id'] ?? 0);
        if ($qid <= 0) {
            continue;
        }
        if (!array_key_exists((string) $qid, $rawAnswers) && !array_key_exists($qid, $rawAnswers)) {
            $missing[] = $qid;
            continue;
        }
        $val = $rawAnswers[$qid] ?? $rawAnswers[(string) $qid];
        if (is_array($val) || $val === '' || $val === null) {
            $missing[] = $qid;
            continue;
        }
        $str = trim((string) $val);
        if (!preg_match('/^[1-5]$/', $str)) {
            $missing[] = $qid;
            continue;
        }
        $cleaned[$qid] = (int) $str;
    }

    return [
        'valid'       => count($missing) === 0,
        'answers'     => $cleaned,
        'missing_ids' => $missing,
    ];
}

/**
 * Scores validated answers against questions.
 * Returns:
 * [
 *   'scores'     => ['R' => int, 'I' => int, 'A' => int, 'S' => int, 'E' => int, 'C' => int],
 *   'max_per_type' => ['R' => int, ...],
 *   'max_score'  => int, // highest max_per_type (minimum 5)
 *   'top_codes'  => string // e.g. 'RIA'
 * ]
 */
function score_answers(array $questions, array $answers): array
{
    $scores = ['R' => 0, 'I' => 0, 'A' => 0, 'S' => 0, 'E' => 0, 'C' => 0];
    $counts = ['R' => 0, 'I' => 0, 'A' => 0, 'S' => 0, 'E' => 0, 'C' => 0];

    foreach ($questions as $q) {
        $qid = (int) ($q['id'] ?? 0);
        $cat = strtoupper((string) ($q['category'] ?? ''));
        if (!isset($scores[$cat])) {
            continue;
        }
        $counts[$cat]++;
        $ans = (int) ($answers[$qid] ?? 0);
        if ($ans >= 1 && $ans <= 5) {
            $scores[$cat] += $ans;
        }
    }

    $maxPerType = [];
    $maxScore = 0;
    foreach (HOLLAND_ORDER as $cat) {
        $m = $counts[$cat] * 5;
        $maxPerType[$cat] = $m;
        if ($m > $maxScore) {
            $maxScore = $m;
        }
    }
    if ($maxScore <= 0) {
        $maxScore = 25;
    }

    // Sort by score descending; tie-break by fixed HOLLAND_ORDER (R, I, A, S, E, C)
    $orderIndex = array_flip(HOLLAND_ORDER);
    $ranked = HOLLAND_ORDER;
    usort($ranked, static function (string $a, string $b) use ($scores, $orderIndex): int {
        if ($scores[$a] !== $scores[$b]) {
            return $scores[$b] <=> $scores[$a];
        }
        return $orderIndex[$a] <=> $orderIndex[$b];
    });

    $topCodes = implode('', array_slice($ranked, 0, 3));

    return [
        'scores'       => $scores,
        'max_per_type' => $maxPerType,
        'max_score'    => $maxScore,
        'top_codes'    => $topCodes,
    ];
}

/**
 * Inserts one assessment_results row for $studentId and returns the new ID.
 */
function insert_assessment_result(PDO $pdo, int $studentId, array $scored): int
{
    $scores = $scored['scores'];
    $stmt = $pdo->prepare(
        'INSERT INTO assessment_results
            (student_id, score_r, score_i, score_a, score_s, score_e, score_c, max_score, top_codes, taken_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([
        $studentId,
        (int) ($scores['R'] ?? 0),
        (int) ($scores['I'] ?? 0),
        (int) ($scores['A'] ?? 0),
        (int) ($scores['S'] ?? 0),
        (int) ($scores['E'] ?? 0),
        (int) ($scores['C'] ?? 0),
        (int) ($scored['max_score'] ?? 25),
        (string) ($scored['top_codes'] ?? 'RIA'),
    ]);

    return (int) $pdo->lastInsertId();
}

/**
 * Saves $_SESSION['free_answers'] (if valid, complete, and < 2 hours old) for $userId.
 * Returns the new assessment_results ID, or null if not applicable/expired/invalid.
 */
function save_free_test(int $userId): ?int
{
    if ($userId <= 0 || empty($_SESSION['free_answers']) || !is_array($_SESSION['free_answers'])) {
        return null;
    }

    $payload = $_SESSION['free_answers'];
    $savedAt = (int) ($payload['saved_at'] ?? 0);
    $answers = $payload['answers'] ?? null;

    // Must be less than 2 hours (7200 seconds) old
    if ($savedAt <= 0 || (time() - $savedAt) >= 7200 || !is_array($answers)) {
        unset($_SESSION['free_answers']);
        return null;
    }

    $pdo = db();
    $stmt = $pdo->query('SELECT id, text, category FROM assessment_questions WHERE is_active = 1 ORDER BY id ASC');
    $questions = $stmt->fetchAll();
    if (!$questions) {
        return null;
    }

    $validation = validate_assessment_answers($questions, $answers);
    if (!$validation['valid']) {
        unset($_SESSION['free_answers']);
        return null;
    }

    $scored = score_answers($questions, $validation['answers']);
    $newId = insert_assessment_result($pdo, $userId, $scored);
    unset($_SESSION['free_answers']);

    return $newId;
}

/**
 * Returns the newest assessment_results row for $studentId ONLY if $counselorId
 * has a booking with $studentId whose status is pending, confirmed, or completed.
 * Otherwise returns null.
 */
function latest_result_for_counselor(int $counselorId, int $studentId): ?array
{
    if ($counselorId <= 0 || $studentId <= 0) {
        return null;
    }

    $stmt = db()->prepare(
        "SELECT ar.id, ar.student_id, ar.score_r, ar.score_i, ar.score_a, ar.score_s, ar.score_e, ar.score_c,
                ar.max_score, ar.top_codes, ar.taken_at
         FROM assessment_results ar
         WHERE ar.student_id = ?
           AND EXISTS (
               SELECT 1
               FROM bookings b
               WHERE b.counselor_id = ?
                 AND b.student_id = ?
                 AND b.status IN ('pending', 'confirmed', 'completed')
           )
         ORDER BY ar.taken_at DESC, ar.id DESC
         LIMIT 1"
    );
    $stmt->execute([$studentId, $counselorId, $studentId]);
    $row = $stmt->fetch();

    return $row ?: null;
}

/**
 * Returns counselor recommendations for $studentId.
 * Never selects private session_notes.notes.
 */
function recommendations_for_student(int $studentId, ?int $limit = null): array
{
    if ($studentId <= 0) {
        return [];
    }

    $sql =
        "SELECT b.id AS booking_id,
                s.start_time AS session_date,
                u.full_name AS counselor_name,
                sn.recommendations,
                sn.created_at
         FROM session_notes sn
         JOIN bookings b ON b.id = sn.booking_id
         JOIN availability_slots s ON s.id = b.slot_id
         JOIN users u ON u.id = b.counselor_id
         WHERE b.student_id = ?
           AND sn.recommendations IS NOT NULL
           AND TRIM(sn.recommendations) <> ''
         ORDER BY sn.created_at DESC, sn.id DESC";

    if ($limit !== null && $limit > 0) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    $stmt = db()->prepare($sql);
    $stmt->execute([$studentId]);

    return $stmt->fetchAll();
}