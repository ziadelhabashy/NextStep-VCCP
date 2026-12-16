<?php
/*
 * File:    tests/unit-tests.php
 * Purpose: Unit tests for the shared functions (SDD section 6.1, UT-01 to UT-20).
 * Run:     C:\xampp\php\php.exe tests\unit-tests.php      (from the project folder)
 *          Import database/schema.sql and database/seed.sql first: UT-16 to UT-20 read the seed data
 *          and UT-19 adds one review inside a transaction that is rolled back.
 * Prints one PASS or FAIL line per test and exits with code 1 if any test fails.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command line only');
}

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/assessment.php';
require_once __DIR__ . '/../includes/bookings.php';
require_once __DIR__ . '/../includes/counselors.php';
require_once __DIR__ . '/../includes/reviews.php';
require_once __DIR__ . '/../includes/messages.php';

$failed = 0;
function check(string $id, string $name, bool $ok): void
{
    global $failed;
    if (!$ok) {
        $failed++;
    }
    printf("%s  %-6s %s\n", $ok ? 'PASS' : 'FAIL', $id, $name);
}

// Six questions, one per RIASEC type, ids 1 to 6.
$questions = [];
foreach (['R', 'I', 'A', 'S', 'E', 'C'] as $i => $cat) {
    $questions[] = ['id' => $i + 1, 'category' => $cat];
}
$at = static fn (int $hours): array => ['status' => 'confirmed', 'start_time' => date('Y-m-d H:i:s', time() + $hours * 3600)];
$atMin = static fn (int $minutes): array => ['status' => 'confirmed', 'start_time' => date('Y-m-d H:i:s', time() + $minutes * 60)];

// ---- Validation and security helpers
check('UT-01', 'password_rule_error refuses 7 characters', password_rule_error('abcdefg') !== null);
check('UT-02', 'password_rule_error accepts 8 characters', password_rule_error('abcdefgh') === null);
check('UT-03', 'password_hash gives a bcrypt hash that password_verify accepts',
    str_starts_with($h = password_hash('password123', PASSWORD_DEFAULT), '$2y$') && password_verify('password123', $h));
check('UT-04', 'e() escapes <script> and quotes', e('<script>"x"</script>') === '&lt;script&gt;&quot;x&quot;&lt;/script&gt;');
check('UT-05', 'csrf_token is 64 hex characters and stable in a session',
    preg_match('/^[0-9a-f]{64}$/', csrf_token()) === 1 && csrf_token() === csrf_token());
check('UT-06', 'dashboard_for sends each role to its own dashboard',
    dashboard_for('student') === 'student-dashboard.php' && dashboard_for('counselor') === 'counselor-dashboard.php'
    && dashboard_for('admin') === 'admin-dashboard.php');

// ---- Assessment
$v = validate_assessment_answers($questions, ['1' => '5', '2' => '4', '3' => '3', '4' => '2', '5' => '1']);
check('UT-07', 'validate_assessment_answers reports the one empty question', !$v['valid'] && $v['missing_ids'] === [6]);
$v = validate_assessment_answers($questions, ['1' => '9', '2' => '4', '3' => '3', '4' => '2', '5' => '1', '6' => '1']);
check('UT-08', 'validate_assessment_answers refuses an answer of 9', !$v['valid'] && $v['missing_ids'] === [1]);
$s = score_answers($questions, [1 => 3, 2 => 5, 3 => 4, 4 => 1, 5 => 2, 6 => 1]);
check('UT-09', 'score_answers totals each type and ranks I, A, R', $s['scores']['I'] === 5 && $s['top_codes'] === 'IAR');
$s = score_answers($questions, [1 => 3, 2 => 3, 3 => 3, 4 => 3, 5 => 3, 6 => 3]);
check('UT-10', 'score_answers tie-break gives RIA for equal scores', $s['top_codes'] === 'RIA');

// ---- Booking rules
check('UT-11', 'can_cancel is true 25 hours before the start', can_cancel($at(25)));
check('UT-12', 'can_cancel is false 23 hours before the start', !can_cancel($at(23)));
check('UT-13', 'can_join is false 11 minutes before, true 10 minutes before',
    !can_join($atMin(11)) && can_join($atMin(10)));
check('UT-14', 'can_join is false 61 minutes after the start', !can_join($atMin(-61)));
check('UT-15', 'clean_meeting_link accepts https and refuses empty, http and spaces',
    clean_meeting_link('https://meet.google.com/abc-defg-hij') !== null
    && clean_meeting_link('') === null
    && clean_meeting_link('http://meet.google.com/abc') === null
    && clean_meeting_link('https://meet google.com') === null);

// ---- Database functions (seed data)
$names = array_column(find_counselors('CV'), 'full_name');
check('UT-16', 'find_counselors("CV") finds Omar Fathy', in_array('Omar Fathy', $names, true));
$all = array_column(find_counselors(), 'full_name');
check('UT-17', 'find_counselors hides pending counselors', !in_array('Hana Samir', $all, true) && !in_array('Tarek Ibrahim', $all, true));
check('UT-18', "find_counselors(\"' OR 1=1 --\") returns no rows", find_counselors("' OR 1=1 --") === []);

$pdo = db();
$pdo->beginTransaction();
try {
    $c = (int) $pdo->query("SELECT id FROM users WHERE email = 'omar@nextstep.test'")->fetchColumn();
    $before = $pdo->query("SELECT avg_rating, review_count FROM counselor_profiles WHERE user_id = $c")->fetch();
    $slot = $pdo->prepare("INSERT INTO availability_slots (counselor_id, start_time, is_booked) VALUES (?, '2020-01-01 10:00:00', 1)");
    $slot->execute([$c]);
    $slotId = (int) $pdo->lastInsertId();
    $s = (int) $pdo->query("SELECT id FROM users WHERE email = 'yassin@nextstep.test'")->fetchColumn();
    $pdo->prepare("INSERT INTO bookings (student_id, counselor_id, slot_id, status) VALUES (?, ?, ?, 'completed')")->execute([$s, $c, $slotId]);
    $pdo->prepare('INSERT INTO reviews (booking_id, rating) VALUES (?, 1)')->execute([(int) $pdo->lastInsertId()]);
    recalculate_rating($c);
    $after = $pdo->query("SELECT avg_rating, review_count FROM counselor_profiles WHERE user_id = $c")->fetch();
    check('UT-19', 'recalculate_rating adds the new review to count and average',
        (int) $after['review_count'] === (int) $before['review_count'] + 1 && (float) $after['avg_rating'] < (float) $before['avg_rating']);
} finally {
    $pdo->rollBack();
}
$admin = (int) $pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetchColumn();
$expected = (int) $pdo->query("SELECT COUNT(*) FROM messages WHERE receiver_id = $admin AND is_read = 0")->fetchColumn();
check('UT-20', 'unread_count matches SELECT COUNT for the same user', unread_count($admin) === $expected);

echo $failed === 0 ? "\nAll tests passed\n" : "\n$failed test(s) failed\n";
exit($failed === 0 ? 0 : 1);
