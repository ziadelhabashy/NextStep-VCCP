<?php
/*
  By:     Yassin Elnaggar
  Covers: FR-07, FR-11, FR-22, NFR-04, NFR-05
*/

declare(strict_types=1);

require_once __DIR__ . '/includes/assessment.php';

$user = require_role('student');
$studentId = (int) $user['id'];

$uploadDir = __DIR__ . '/uploads/cvs';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0775, true);
}

$allowedEducationLevels = ['High school', 'Undergraduate', 'Graduate', 'Postgraduate', 'Other'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? 'save_profile');

    if ($action === 'save_profile') {
        $fieldOfStudy = trim((string) ($_POST['field_of_study'] ?? ''));
        $educationLevel = trim((string) ($_POST['education_level'] ?? ''));
        $skills = trim((string) ($_POST['skills'] ?? ''));

        if (mb_strlen($fieldOfStudy, 'UTF-8') > 100) {
            flash('error', 'Field of study must be 100 characters or fewer.');
            redirect('student-dashboard.php');
        }
        if (mb_strlen($skills, 'UTF-8') > 1000) {
            flash('error', 'Skills must be 1000 characters or fewer.');
            redirect('student-dashboard.php');
        }
        if ($educationLevel !== '' && !in_array($educationLevel, $allowedEducationLevels, true)) {
            flash('error', 'Please choose a valid education level.');
            redirect('student-dashboard.php');
        }

        $existingStmt = $pdo->prepare('SELECT cv_path FROM student_profiles WHERE user_id = ?');
        $existingStmt->execute([$studentId]);
        $existingProfile = $existingStmt->fetch();
        $newCvName = $existingProfile['cv_path'] ?? null;

        if (!empty($_FILES['cv']['name']) || (isset($_FILES['cv']['error']) && (int) $_FILES['cv']['error'] !== UPLOAD_ERR_NO_FILE)) {
            $err = (int) ($_FILES['cv']['error'] ?? UPLOAD_ERR_NO_FILE);
            $size = (int) ($_FILES['cv']['size'] ?? 0);
            $tmpName = (string) ($_FILES['cv']['tmp_name'] ?? '');

            if ($size > 5 * 1024 * 1024 || $err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                flash('error', 'CV file must be 5 MB or smaller.');
                redirect('student-dashboard.php');
            }
            if ($err !== UPLOAD_ERR_OK || $tmpName === '' || !is_uploaded_file($tmpName)) {
                flash('error', 'Could not upload CV file.');
                redirect('student-dashboard.php');
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmpName);
            $fh = fopen($tmpName, 'rb');
            $header = $fh ? fread($fh, 5) : '';
            if ($fh) {
                fclose($fh);
            }

            if ($mime !== 'application/pdf' || $header !== '%PDF-') {
                flash('error', 'Invalid file: please upload a real PDF document.');
                redirect('student-dashboard.php');
            }

            $generatedName = bin2hex(random_bytes(16)) . '.pdf';
            $targetPath = $uploadDir . '/' . $generatedName;
            if (!move_uploaded_file($tmpName, $targetPath)) {
                flash('error', 'Failed to save CV file.');
                redirect('student-dashboard.php');
            }

            if (!empty($newCvName)) {
                $oldPath = $uploadDir . '/' . basename((string) $newCvName);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $newCvName = $generatedName;
        }

        $upsert = $pdo->prepare(
            'INSERT INTO student_profiles (user_id, field_of_study, education_level, skills, cv_path)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               field_of_study = VALUES(field_of_study),
               education_level = VALUES(education_level),
               skills = VALUES(skills),
               cv_path = VALUES(cv_path)'
        );
        $upsert->execute([
            $studentId,
            $fieldOfStudy !== '' ? $fieldOfStudy : null,
            $educationLevel !== '' ? $educationLevel : null,
            $skills !== '' ? $skills : null,
            $newCvName,
        ]);

        flash('success', 'Profile saved');
        redirect('student-dashboard.php');
    } elseif ($action === 'delete_cv') {
        $existingStmt = $pdo->prepare('SELECT cv_path FROM student_profiles WHERE user_id = ?');
        $existingStmt->execute([$studentId]);
        $existingProfile = $existingStmt->fetch();
        if (!empty($existingProfile['cv_path'])) {
            $oldPath = $uploadDir . '/' . basename((string) $existingProfile['cv_path']);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
            $delCv = $pdo->prepare('UPDATE student_profiles SET cv_path = NULL WHERE user_id = ?');
            $delCv->execute([$studentId]);
            flash('success', 'CV removed.');
        }
        redirect('student-dashboard.php');
    }
}

$profileStmt = $pdo->prepare('SELECT field_of_study, education_level, skills, cv_path FROM student_profiles WHERE user_id = ?');
$profileStmt->execute([$studentId]);
$profile = $profileStmt->fetch() ?: [
    'field_of_study'  => '',
    'education_level' => 'Undergraduate',
    'skills'          => '',
    'cv_path'         => null,
];

// Next 3 upcoming sessions (uses bookings_for_user() if Youssef has defined it)
if (function_exists('bookings_for_user')) {
    $allBookings = bookings_for_user($studentId, 'student');
    $upcomingSessions = array_slice(
        array_values(array_filter($allBookings, static fn(array $b): bool => in_array((string) ($b['status'] ?? ''), ['pending', 'confirmed'], true))),
        0,
        3
    );
} else {
    $upcomingStmt = $pdo->prepare(
        "SELECT b.id, b.topic, b.status, s.start_time, u.full_name AS counselor_name
         FROM bookings b
         JOIN availability_slots s ON s.id = b.slot_id
         JOIN users u ON u.id = b.counselor_id
         WHERE b.student_id = ? AND b.status IN ('pending', 'confirmed')
         ORDER BY s.start_time ASC
         LIMIT 3"
    );
    $upcomingStmt->execute([$studentId]);
    $upcomingSessions = $upcomingStmt->fetchAll();
}

$unreadStmt = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0');
$unreadStmt->execute([$studentId]);
$unreadCount = (int) $unreadStmt->fetchColumn();

$latestResultStmt = $pdo->prepare(
    'SELECT id, top_codes, taken_at
     FROM assessment_results
     WHERE student_id = ?
     ORDER BY taken_at DESC, id DESC
     LIMIT 1'
);
$latestResultStmt->execute([$studentId]);
$latestResult = $latestResultStmt->fetch() ?: null;

$recommendations = recommendations_for_student($studentId, 3);

$topCounselorsStmt = $pdo->query(
    "SELECT u.id, u.full_name, cp.title, cp.avg_rating, cp.review_count
     FROM users u
     JOIN counselor_profiles cp ON cp.user_id = u.id
     WHERE u.role = 'counselor' AND u.status = 'active'
     ORDER BY cp.avg_rating DESC, cp.review_count DESC, u.full_name ASC
     LIMIT 3"
);
$topCounselors = $topCounselorsStmt->fetchAll();

$flashes = take_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | NextStep</title>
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
      <a href="student-dashboard.php" class="active">Dashboard</a>
      <a href="assessment.php">Assessment</a>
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
      <div><p class="muted" style="margin:0">Student</p><h1 data-user-name data-role="student"><?= e($user['full_name']) ?></h1></div>
      <a href="counselors.php" class="btn btn-primary">Book a session</a>
    </div>

    <div class="grid-3" style="margin-bottom:24px">
      <div class="panel stat"><strong><?= e(count($upcomingSessions)) ?></strong>Upcoming sessions</div>
      <div class="panel stat mustard"><strong data-holland-code><?= e($latestResult ? $latestResult['top_codes'] : '---') ?></strong>Your interest code</div>
      <div class="panel stat ink"><strong><?= e($unreadCount) ?></strong>Unread message<?= $unreadCount === 1 ? '' : 's' ?></div>
    </div>

    <div class="grid-2">
      <div>
        <section class="panel">
          <div class="panel-head"><h2>Upcoming sessions</h2><a href="bookings.php">View all</a></div>
          <?php if ($upcomingSessions): ?>
            <ul class="rows">
              <?php foreach ($upcomingSessions as $session): ?>
                <?php $status = (string) ($session['status'] ?? 'pending'); ?>
                <li>
                  <div>
                    <strong><?= e($session['counselor_name'] ?? 'Counselor') ?></strong>
                    <div class="meta">
                      <?= e(format_datetime((string) ($session['start_time'] ?? 'now'))) ?>
                      <?php if (!empty($session['topic'])): ?> · <?= e($session['topic']) ?><?php endif; ?>
                    </div>
                  </div>
                  <span class="status status-<?= e($status) ?>"><?= e(ucfirst($status)) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="muted small">No upcoming sessions yet.</p>
            <a href="counselors.php" class="btn btn-outline btn-sm">Find a counselor</a>
          <?php endif; ?>
        </section>

        <section class="panel">
          <h2>Recommendations from your counselor</h2>
          <?php if ($recommendations): ?>
            <ul class="rows">
              <?php foreach ($recommendations as $rec): ?>
                <li>
                  <div>
                    <strong><?= e($rec['counselor_name']) ?></strong>
                    <span class="muted small">· Session <?= e(format_datetime((string) $rec['session_date'], 'D j M')) ?></span>
                    <p style="margin:6px 0 0"><?= nl2br(e($rec['recommendations'])) ?></p>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="muted small">No recommendations yet.</p>
            <a href="bookings.php" class="btn btn-outline btn-sm">View your sessions</a>
          <?php endif; ?>
        </section>

        <section class="panel">
          <div class="panel-head"><h2>Top-rated counselors</h2><a href="counselors.php">All counselors</a></div>
          <?php if ($topCounselors): ?>
            <ul class="rows">
              <?php foreach ($topCounselors as $c): ?>
                <li>
                  <div>
                    <strong><?= e($c['full_name']) ?></strong>
                    <div class="meta">
                      <?php if (!empty($c['title'])): ?><?= e($c['title']) ?> · <?php endif; ?>
                      <span class="stars"><?= e(stars((float) ($c['avg_rating'] ?? 0))) ?></span>
                      (<?= e(number_format((float) ($c['avg_rating'] ?? 0), 1)) ?>)
                    </div>
                  </div>
                  <a href="counselor.php?id=<?= e((int) $c['id']) ?>" class="btn btn-outline btn-sm">View profile</a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="muted small">No counselors available yet.</p>
          <?php endif; ?>
        </section>
      </div>

      <aside>
        <section class="panel">
          <h2>Latest assessment</h2>
          <?php if ($latestResult): ?>
            <p class="muted small">Taken on <?= e(format_datetime((string) $latestResult['taken_at'], 'D j M')) ?></p>
            <p>Your interest code: <strong><?= e($latestResult['top_codes']) ?></strong></p>
            <a href="results.php?id=<?= e((int) $latestResult['id']) ?>" class="btn btn-outline btn-sm">See full results</a>
            <a href="assessment.php" class="btn btn-ghost btn-sm">Retake</a>
          <?php else: ?>
            <p class="muted small">No assessment result yet.</p>
            <a href="assessment.php" class="btn btn-primary btn-sm">Take assessment</a>
          <?php endif; ?>
        </section>

        <section class="panel">
          <h2>Your profile</h2>
          <p class="muted small">Counselors see this before your session.</p>
          <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_profile">
            <div class="field">
              <label for="field">Field of study</label>
              <input id="field" name="field_of_study" maxlength="100" value="<?= e($profile['field_of_study']) ?>">
            </div>
            <div class="field">
              <label for="level">Education level</label>
              <select id="level" name="education_level">
                <?php foreach ($allowedEducationLevels as $lvl): ?>
                  <option value="<?= e($lvl) ?>"<?= ($profile['education_level'] === $lvl) ? ' selected' : '' ?>><?= e($lvl) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label for="skills">Skills</label>
              <textarea id="skills" name="skills" rows="4" maxlength="1000"><?= e($profile['skills']) ?></textarea>
            </div>
            <div class="field">
              <label for="cv">CV (PDF, max 5 MB)</label>
              <input type="file" id="cv" name="cv" accept="application/pdf">
            </div>
            <?php if (!empty($profile['cv_path'])): ?>
              <p class="small">Uploaded CV: <a href="cv.php?student=<?= e($studentId) ?>">Download PDF</a></p>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary btn-sm">Save profile</button>
          </form>
          <?php if (!empty($profile['cv_path'])): ?>
            <form method="post" style="margin-top:8px">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete_cv">
              <button type="submit" class="btn btn-danger btn-sm">Delete CV</button>
            </form>
          <?php endif; ?>
        </section>
      </aside>
    </div>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>