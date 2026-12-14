<?php
/*
  By:     Yassin Elnaggar
  Covers: FR-09, FR-10, FR-11, NFR-06
*/

declare(strict_types=1);

require_once __DIR__ . '/includes/assessment.php';

$user = require_role('student');
$studentId = (int) $user['id'];

$qStmt = $pdo->query('SELECT id, text, category FROM assessment_questions WHERE is_active = 1 ORDER BY id ASC');
$questions = $qStmt->fetchAll();

$postedAnswers = [];
$missingIds = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $rawAnswers = $_POST['answers'] ?? [];
    if (!is_array($rawAnswers)) {
        $rawAnswers = [];
    }
    $postedAnswers = $rawAnswers;

    $validation = validate_assessment_answers($questions, $rawAnswers);
    if (!$validation['valid']) {
        $missingIds = $validation['missing_ids'];
        flash('error', 'Answer every question to see your results');
    } else {
        $scored = score_answers($questions, $validation['answers']);
        $newResultId = insert_assessment_result($pdo, $studentId, $scored);
        flash('success', 'Assessment completed! Your interest code is ' . $scored['top_codes'] . '.');
        redirect('results.php?id=' . $newResultId);
    }
}

$unreadStmt = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0');
$unreadStmt->execute([$studentId]);
$unreadCount = (int) $unreadStmt->fetchColumn();

$flashes = take_flashes();
$choices = [
    1 => 'Strongly disagree',
    2 => 'Disagree',
    3 => 'Not sure',
    4 => 'Agree',
    5 => 'Strongly agree',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Career assessment | NextStep</title>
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

    <div class="page-head">
      <div>
        <p class="muted" style="margin:0">Holland interest assessment</p>
        <h1>Career assessment</h1>
      </div>
    </div>

    <?php if (!$questions): ?>
      <section class="panel">
        <p class="muted">No active assessment questions are available right now.</p>
      </section>
    <?php else: ?>
      <form method="post" id="assessment-form" novalidate>
        <?= csrf_field() ?>
        <div class="panel" style="margin-bottom:20px">
          <p class="muted small" id="progress-text">0 of <?= e(count($questions)) ?> answered</p>
          <div class="progress"><div class="progress-bar" id="progress-bar" style="width:0%"></div></div>
        </div>

        <?php foreach ($questions as $idx => $q): ?>
          <?php
          $qid = (int) $q['id'];
          $isMissing = in_array($qid, $missingIds, true);
          $selectedVal = isset($postedAnswers[$qid]) ? (string) $postedAnswers[$qid] : (isset($postedAnswers[(string) $qid]) ? (string) $postedAnswers[(string) $qid] : '');
          ?>
          <section class="panel question-card<?= $isMissing ? ' missing' : '' ?>" data-qid="<?= e($qid) ?>">
            <p class="question-title"><strong><?= e($idx + 1) ?>.</strong> <?= e($q['text']) ?></p>
            <div class="likert-options">
              <?php foreach ($choices as $val => $label): ?>
                <label class="likert-option">
                  <input type="radio" name="answers[<?= e($qid) ?>]" value="<?= e($val) ?>"<?= $selectedVal === (string) $val ? ' checked' : '' ?>>
                  <span><?= e($label) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endforeach; ?>

        <div class="panel" style="display:flex;justify-content:flex-end;gap:12px">
          <button type="submit" class="btn btn-primary">See my results</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>