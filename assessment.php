<?php
// assessment.php - the career assessment for students (Yassin)

require_once __DIR__ . '/includes/assessment.php';

// only students take the assessment
$user = require_role('student');
$studentId = (int) $user['id'];

// load the active questions
$qStmt = $pdo->query('SELECT id, text, category FROM assessment_questions WHERE is_active = 1 ORDER BY id ASC');
$questions = $qStmt->fetchAll();

$postedAnswers = [];
$missingIds = [];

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
        $scored = score_answers($questions, $validation['answers']);
        $newResultId = insert_assessment_result($pdo, $studentId, $scored);
        flash('success', 'Assessment completed! Your interest code is ' . $scored['top_codes'] . '.');
        // all answered: the result was saved, show it
        redirect('results.php?id=' . $newResultId);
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

$pageTitle = 'Career assessment';
require __DIR__ . '/includes/header.php';
?>
  <div class="wrap">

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
<?php require __DIR__ . '/includes/footer.php'; ?>
