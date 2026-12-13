<?php
/*
  By:     Yassin Elnaggar
  Covers: FR-11, NFR-05
*/

declare(strict_types=1);

require_once __DIR__ . '/includes/assessment.php';

$user = require_role('student');
$studentId = (int) $user['id'];

$requestedId = (int) ($_GET['id'] ?? 0);
$result = null;

if ($requestedId > 0) {
    $resStmt = $pdo->prepare(
        'SELECT id, student_id, score_r, score_i, score_a, score_s, score_e, score_c, max_score, top_codes, taken_at
         FROM assessment_results
         WHERE id = ?
         LIMIT 1'
    );
    $resStmt->execute([$requestedId]);
    $found = $resStmt->fetch();

    if (!$found) {
        error_page(404, 'Result not found', 'This assessment result does not exist.', 'results.php', 'Back to results');
    }
    if ((int) $found['student_id'] !== $studentId) {
        error_page(403, 'Access denied', 'You do not have permission to view another student\'s result.', 'results.php', 'Back to your results');
    }
    $result = $found;
} else {
    $resStmt = $pdo->prepare(
        'SELECT id, student_id, score_r, score_i, score_a, score_s, score_e, score_c, max_score, top_codes, taken_at
         FROM assessment_results
         WHERE student_id = ?
         ORDER BY taken_at DESC, id DESC
         LIMIT 1'
    );
    $resStmt->execute([$studentId]);
    $result = $resStmt->fetch() ?: null;
}

$historyStmt = $pdo->prepare(
    'SELECT id, top_codes, max_score, taken_at
     FROM assessment_results
     WHERE student_id = ?
     ORDER BY taken_at DESC, id DESC'
);
$historyStmt->execute([$studentId]);
$allResults = $historyStmt->fetchAll();

$careerFieldsByCat = ['R' => [], 'I' => [], 'A' => [], 'S' => [], 'E' => [], 'C' => []];
$cfStmt = $pdo->query('SELECT name, category FROM career_fields ORDER BY id ASC');
foreach ($cfStmt->fetchAll() as $row) {
    $cat = strtoupper((string) $row['category']);
    if (isset($careerFieldsByCat[$cat])) {
        $careerFieldsByCat[$cat][] = (string) $row['name'];
    }
}

$scores = [
    'R' => $result ? (int) $result['score_r'] : 0,
    'I' => $result ? (int) $result['score_i'] : 0,
    'A' => $result ? (int) $result['score_a'] : 0,
    'S' => $result ? (int) $result['score_s'] : 0,
    'E' => $result ? (int) $result['score_e'] : 0,
    'C' => $result ? (int) $result['score_c'] : 0,
];
$maxScore = $result ? max(1, (int) $result['max_score']) : 25;
$hollandCode = $result ? (string) $result['top_codes'] : '---';

$topLetters = array_slice(str_split($hollandCode), 0, 3);
foreach (HOLLAND_ORDER as $fallbackLetter) {
    if (count($topLetters) >= 3) {
        break;
    }
    if (!in_array($fallbackLetter, $topLetters, true)) {
        $topLetters[] = $fallbackLetter;
    }
}

$topCategoriesPayload = [];
foreach ($topLetters as $letter) {
    $fields = !empty($careerFieldsByCat[$letter]) ? $careerFieldsByCat[$letter] : DEFAULT_CAREER_FIELDS[$letter];
    $topCategoriesPayload[] = [
        'code'     => $letter,
        'name'     => HOLLAND_NAMES[$letter] ?? $letter,
        'score'    => $scores[$letter] ?? 0,
        'maxScore' => $maxScore,
        'fields'   => $fields,
    ];
}

$unreadStmt = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0');
$unreadStmt->execute([$studentId]);
$unreadCount = (int) $unreadStmt->fetchColumn();

$flashes = take_flashes();
const SAFE_JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Assessment results | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="student-dashboard.php" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
      <a href="student-dashboard.php">Dashboard</a>
      <a href="assessment.php" class="active">Assessment</a>
      <a href="counselors.php">Counselors</a>
      <a href="bookings.php">My bookings</a>
      <a href="messages.php">Messages<?php if ($unreadCount > 0): ?><span class="badge-count"><?= e($unreadCount) ?></span><?php endif; ?></a>
      <a href="resources.php">Resources</a>
      <a href="logout.php">Log out</a>
    </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>

    <?php if (!$result): ?>
      <div class="page-head">
        <div>
          <p class="muted" style="margin:0">Assessment results</p>
          <h1>No results yet</h1>
        </div>
        <a href="assessment.php" class="btn btn-primary">Take assessment</a>
      </div>
      <section class="panel">
        <p class="muted">You have not completed a career assessment yet.</p>
        <a href="assessment.php" class="btn btn-primary btn-sm">Start assessment</a>
      </section>
    <?php else: ?>
      <div class="page-head">
        <div>
          <p class="muted" style="margin:0">Your interest code</p>
          <h1 id="holland-code" style="font-size:3.5rem;letter-spacing:.06em"><?= e($hollandCode) ?></h1>
          <p class="muted small">Taken on <?= e(format_datetime((string) $result['taken_at'])) ?></p>
        </div>
        <div class="row-actions">
          <a href="assessment.php" class="btn btn-outline">Retake assessment</a>
          <a href="counselors.php" class="btn btn-primary">Discuss with a counselor</a>
        </div>
      </div>

      <section class="panel">
        <h2>All six interest areas</h2>
        <p class="muted small">Each score is shown out of <?= e($maxScore) ?>.</p>
        <div class="score-bars">
          <?php foreach (HOLLAND_ORDER as $cat): ?>
            <?php
            $val = $scores[$cat];
            $pct = max(0, min(100, (int) round(($val / $maxScore) * 100)));
            ?>
            <div class="score-row">
              <div class="score-label">
                <strong><?= e(HOLLAND_NAMES[$cat]) ?> (<?= e($cat) ?>)</strong>
                <span><?= e($val) ?> / <?= e($maxScore) ?></span>
              </div>
              <div class="progress">
                <div class="progress-bar" style="width:<?= e($pct) ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="panel">
        <h2>Your top three areas</h2>
        <p class="muted small">The three highest scores form your Holland code and suggested career fields.</p>
        <ul class="career-list" id="top-categories">
          <?php foreach ($topCategoriesPayload as $catItem): ?>
            <li>
              <div>
                <strong><?= e($catItem['name']) ?> (<?= e($catItem['code']) ?>)</strong> — <?= e($catItem['score']) ?> / <?= e($catItem['maxScore']) ?>
                <div class="meta">Suggested fields: <?= e(implode(', ', $catItem['fields'])) ?></div>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <?php if ($allResults): ?>
      <section class="panel">
        <h2>Your past results</h2>
        <ul class="rows">
          <?php foreach ($allResults as $attempt): ?>
            <li>
              <div>
                <strong>Code <?= e($attempt['top_codes']) ?></strong>
                <div class="meta"><?= e(format_datetime((string) $attempt['taken_at'])) ?></div>
              </div>
              <div class="row-actions">
                <a href="results.php?id=<?= e((int) $attempt['id']) ?>" class="btn btn-outline btn-sm">View result</a>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>
  </div>
</main>
<script>
  window.RESULT_TYPES = {
    R: { name: "Realistic", fields: <?= json_encode(!empty($careerFieldsByCat['R']) ? $careerFieldsByCat['R'] : DEFAULT_CAREER_FIELDS['R'], SAFE_JSON_FLAGS) ?> },
    I: { name: "Investigative", fields: <?= json_encode(!empty($careerFieldsByCat['I']) ? $careerFieldsByCat['I'] : DEFAULT_CAREER_FIELDS['I'], SAFE_JSON_FLAGS) ?> },
    A: { name: "Artistic", fields: <?= json_encode(!empty($careerFieldsByCat['A']) ? $careerFieldsByCat['A'] : DEFAULT_CAREER_FIELDS['A'], SAFE_JSON_FLAGS) ?> },
    S: { name: "Social", fields: <?= json_encode(!empty($careerFieldsByCat['S']) ? $careerFieldsByCat['S'] : DEFAULT_CAREER_FIELDS['S'], SAFE_JSON_FLAGS) ?> },
    E: { name: "Enterprising", fields: <?= json_encode(!empty($careerFieldsByCat['E']) ? $careerFieldsByCat['E'] : DEFAULT_CAREER_FIELDS['E'], SAFE_JSON_FLAGS) ?> },
    C: { name: "Conventional", fields: <?= json_encode(!empty($careerFieldsByCat['C']) ? $careerFieldsByCat['C'] : DEFAULT_CAREER_FIELDS['C'], SAFE_JSON_FLAGS) ?> }
  };
  window.LATEST_ASSESSMENT_RESULT = <?= json_encode($result ? [
      'id'             => (int) $result['id'],
      'top_codes'      => (string) $result['top_codes'],
      'max_score'      => (int) $result['max_score'],
      'scores'         => $scores,
      'top_categories' => $topCategoriesPayload,
  ] : null, SAFE_JSON_FLAGS) ?>;
</script>
<script src="assets/js/main.js"></script>
</body>
</html>