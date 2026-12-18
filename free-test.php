<?php
// free-test.php - free assessment for visitors (Yassin)

require_once __DIR__ . '/includes/assessment.php';

$existingUser = current_user();
// logged-in users take the normal assessment instead
if ($existingUser !== null) {
    redirect(dashboard_for($existingUser['role']));
}

// load the active questions
$qStmt = $pdo->query('SELECT id, text, category FROM assessment_questions WHERE is_active = 1 ORDER BY id ASC');
$questions = $qStmt->fetchAll();

$postedAnswers = [];
$missingIds = [];
$showGate = false;

// the answers were sent
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $rawAnswers = $_POST['answers'] ?? [];
    if (!is_array($rawAnswers)) {
        $rawAnswers = [];
    }
    $postedAnswers = $rawAnswers;

    $validation = validate_assessment_answers($questions, $rawAnswers);
    // some questions are not answered: show the form again
    if (!$validation['valid']) {
        $missingIds = $validation['missing_ids'];
        flash('error', 'Answer every question to see your results');
    } else {
        $_SESSION['free_answers'] = [
            'answers'  => $validation['answers'],
            'saved_at' => time(),
        ];
        $showGate = true;
    }
} elseif (!empty($_SESSION['free_answers']) && is_array($_SESSION['free_answers'])) {
    $savedAt = (int) ($_SESSION['free_answers']['saved_at'] ?? 0);
    // a free test from less than 2 hours ago is still waiting in the session
    if ($savedAt > 0 && (time() - $savedAt) < 7200 && is_array($_SESSION['free_answers']['answers'] ?? null)) {
        $postedAnswers = $_SESSION['free_answers']['answers'];
        $showGate = true;
    }
}

// the five answer choices
$choices = [
    1 => 'Strongly disagree',
    2 => 'Disagree',
    3 => 'Not sure',
    4 => 'Agree',
    5 => 'Strongly agree',
];

$pageTitle = 'Free career test';
require __DIR__ . '/includes/header.php';
?>
  <div class="wrap">

    <div class="page-head">
      <div>
        <p class="muted" style="margin:0">Free preview</p>
        <h1>Career interest test</h1>
      </div>
    </div>

    <?php if ($showGate): ?>
      <section class="panel" id="signup-gate">
        <h2>Your answers are saved</h2>
        <p>Create a free account or log in within 2 hours to calculate and save your full Holland interest profile and career recommendations.</p>
        <div class="row-actions" style="margin-top:16px">
          <a href="register.php" class="btn btn-primary">Create a free account</a>
          <a href="login.php" class="btn btn-outline">Log in</a>
        </div>
      </section>
    <?php endif; ?>

    <?php if (!$questions): ?>
      <section class="panel">
        <p class="muted">No active questions are available right now.</p>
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
          <button type="submit" class="btn btn-primary">Continue</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
