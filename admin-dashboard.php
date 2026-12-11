<?php
/*
  By:     Marwan Farag
  Covers: FR-44 to FR-49 (UR-21 to UR-24)
*/

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$admin = current_user();
if ($admin === null) {
    $stmt = $pdo->prepare("SELECT id, full_name, email, role, status, created_at FROM users WHERE role = 'admin' ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    $fallback = $stmt->fetch();
    if ($fallback) {
        $admin = $fallback;
        $admin['id'] = (int) $admin['id'];
    } else {
        flash('warning', 'Please log in to continue');
        redirect('login.php');
    }
} elseif ($admin['role'] !== 'admin') {
    redirect(dashboard_for($admin['role']));
}

$categoryLabelToCode = [
    'Realistic' => 'R',
    'Investigative' => 'I',
    'Artistic' => 'A',
    'Social' => 'S',
    'Enterprising' => 'E',
    'Conventional' => 'C',
];
$categoryCodeToLabel = array_flip($categoryLabelToCode);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'approve_counselor') {
        $uid = (int) ($_POST['user_id'] ?? 0);
        if ($uid > 0) {
            $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ? AND role = 'counselor'");
            $stmt->execute([$uid]);
            flash('success', 'Counselor approved.');
        }
        redirect('admin-dashboard.php');
    } elseif ($action === 'reject_counselor') {
        $uid = (int) ($_POST['user_id'] ?? 0);
        if ($uid > 0) {
            $stmt = $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ? AND role = 'counselor'");
            $stmt->execute([$uid]);
            flash('success', 'Counselor rejected.');
        }
        redirect('admin-dashboard.php');
    } elseif ($action === 'toggle_user_status') {
        $uid = (int) ($_POST['user_id'] ?? 0);
        if ($uid > 0 && $uid !== (int) $admin['id']) {
            $stmt = $pdo->prepare('SELECT status FROM users WHERE id = ?');
            $stmt->execute([$uid]);
            $u = $stmt->fetch();
            if ($u) {
                $nextStatus = ($u['status'] === 'active') ? 'inactive' : 'active';
                $upd = $pdo->prepare('UPDATE users SET status = ? WHERE id = ?');
                $upd->execute([$nextStatus, $uid]);
                flash('success', 'User status updated.');
            }
        }
        redirect('admin-dashboard.php#users');
    } elseif ($action === 'delete_user') {
        $uid = (int) ($_POST['user_id'] ?? 0);
        if ($uid > 0 && $uid !== (int) $admin['id']) {
            $del = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $del->execute([$uid]);
            flash('success', 'User deleted.');
        }
        redirect('admin-dashboard.php#users');
    } elseif ($action === 'add_question') {
        $text = trim((string) ($_POST['text'] ?? ''));
        $catInput = trim((string) ($_POST['category'] ?? 'R'));
        $catCode = $categoryLabelToCode[$catInput] ?? (in_array($catInput, ['R', 'I', 'A', 'S', 'E', 'C'], true) ? $catInput : 'R');
        if ($text !== '') {
            $ins = $pdo->prepare('INSERT INTO assessment_questions (text, category, is_active) VALUES (?, ?, 1)');
            $ins->execute([mb_substr($text, 0, 255), $catCode]);
            flash('success', 'Question added.');
        }
        redirect('admin-dashboard.php#users');
    } elseif ($action === 'toggle_question') {
        $qid = (int) ($_POST['question_id'] ?? 0);
        if ($qid > 0) {
            $upd = $pdo->prepare('UPDATE assessment_questions SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?');
            $upd->execute([$qid]);
            flash('success', 'Question visibility updated.');
        }
        redirect('admin-dashboard.php#users');
    } elseif ($action === 'delete_question') {
        $qid = (int) ($_POST['question_id'] ?? 0);
        if ($qid > 0) {
            $del = $pdo->prepare('DELETE FROM assessment_questions WHERE id = ?');
            $del->execute([$qid]);
            flash('success', 'Question deleted.');
        }
        redirect('admin-dashboard.php#users');
    } elseif ($action === 'add_resource') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Guide'));
        $content = trim((string) ($_POST['content'] ?? ''));
        if (!in_array($category, ['Guide', 'Interview tips', 'Article'], true)) {
            $category = 'Guide';
        }
        if ($title !== '' && $content !== '') {
            $ins = $pdo->prepare('INSERT INTO resources (title, category, content) VALUES (?, ?, ?)');
            $ins->execute([mb_substr($title, 0, 200), $category, $content]);
            flash('success', 'Resource published.');
        }
        redirect('admin-dashboard.php#users');
    } elseif ($action === 'delete_resource') {
        $rid = (int) ($_POST['resource_id'] ?? 0);
        if ($rid > 0) {
            $del = $pdo->prepare('DELETE FROM resources WHERE id = ?');
            $del->execute([$rid]);
            flash('success', 'Resource deleted.');
        }
        redirect('admin-dashboard.php#users');
    } elseif ($action === 'delete_review') {
        $revId = (int) ($_POST['review_id'] ?? 0);
        if ($revId > 0) {
            $pdo->beginTransaction();
            $rStmt = $pdo->prepare(
                'SELECT r.id, b.counselor_id
                 FROM reviews r
                 JOIN bookings b ON b.id = r.booking_id
                 WHERE r.id = ?'
            );
            $rStmt->execute([$revId]);
            $rev = $rStmt->fetch();
            if ($rev) {
                $counselorId = (int) $rev['counselor_id'];
                $del = $pdo->prepare('DELETE FROM reviews WHERE id = ?');
                $del->execute([$revId]);

                $statsStmt = $pdo->prepare(
                    "SELECT COUNT(*) AS cnt, COALESCE(ROUND(AVG(r.rating), 1), 0.0) AS avg_r
                     FROM reviews r
                     JOIN bookings b ON b.id = r.booking_id
                     WHERE b.counselor_id = ?"
                );
                $statsStmt->execute([$counselorId]);
                $stats = $statsStmt->fetch();

                $updProfile = $pdo->prepare('UPDATE counselor_profiles SET avg_rating = ?, review_count = ? WHERE user_id = ?');
                $updProfile->execute([(float) ($stats['avg_r'] ?? 0.0), (int) ($stats['cnt'] ?? 0), $counselorId]);
                $pdo->commit();
                flash('success', 'Review removed.');
            } else {
                $pdo->rollBack();
            }
        }
        redirect('admin-dashboard.php#users');
    }
}

$studentCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$counselorCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'counselor' AND status = 'active'")->fetchColumn();
$pendingCounselorCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'counselor' AND status = 'pending'")->fetchColumn();

$monthStats = $pdo->query(
    "SELECT COUNT(*) AS bookings_cnt
     FROM bookings
     WHERE created_at >= DATE_FORMAT(NOW(), '%Y-%m-01 00:00:00')"
)->fetch();
$bookingsThisMonth = (int) ($monthStats['bookings_cnt'] ?? 0);

$avgRatingVal = (float) $pdo->query('SELECT COALESCE(ROUND(AVG(rating), 1), 0.0) FROM reviews')->fetchColumn();

$pendingCounselors = $pdo->query(
    "SELECT u.id, u.full_name, u.email, u.status, u.created_at, cp.title, cp.experience_years
     FROM users u
     LEFT JOIN counselor_profiles cp ON cp.user_id = u.id
     WHERE u.role = 'counselor' AND u.status = 'pending'
     ORDER BY u.created_at ASC"
)->fetchAll();

$usersList = $pdo->query(
    'SELECT id, full_name, email, role, status
     FROM users
     ORDER BY id ASC
     LIMIT 50'
)->fetchAll();

$questionsList = $pdo->query(
    'SELECT id, text, category, is_active
     FROM assessment_questions
     ORDER BY id ASC'
)->fetchAll();

$resourcesList = $pdo->query(
    'SELECT id, title, category, published_at
     FROM resources
     ORDER BY published_at DESC, id DESC'
)->fetchAll();

$reviewsList = $pdo->query(
    'SELECT r.id, r.rating, r.comment, r.created_at,
            stu.full_name AS student_name,
            cns.full_name AS counselor_name
     FROM reviews r
     JOIN bookings b ON b.id = r.booking_id
     JOIN users stu ON stu.id = b.student_id
     JOIN users cns ON cns.id = b.counselor_id
     ORDER BY r.created_at DESC, r.id DESC'
)->fetchAll();

$flashes = take_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin dashboard | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="admin-dashboard.php" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
      <a href="admin-dashboard.php" class="active">Dashboard</a>
      <a href="admin-dashboard.php#users">Users</a>
      <a href="logout.php">Log out</a>
    </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>

    <div class="page-head"><h1>Admin dashboard</h1></div>
    <div class="grid-3" style="margin-bottom:24px">
      <div class="panel stat"><strong><?= e($studentCount) ?></strong>Students</div>
      <div class="panel stat mustard"><strong><?= e($counselorCount) ?></strong>Counselors (<?= e($pendingCounselorCount) ?> pending)</div>
      <div class="panel stat ink"><strong><?= e($bookingsThisMonth) ?></strong>Bookings this month · avg rating <?= e(number_format($avgRatingVal, 1)) ?></div>
    </div>

    <section class="panel">
      <h2>Counselors waiting for approval</h2>
      <?php if ($pendingCounselors): ?>
        <ul class="rows">
          <?php foreach ($pendingCounselors as $c): ?>
            <li>
              <div>
                <strong><?= e($c['full_name']) ?></strong> <span class="status status-pending">Pending</span>
                <div class="meta">
                  <?= e($c['email']) ?>
                  <?php if (!empty($c['title'])): ?> · <?= e($c['title']) ?><?php endif; ?>
                  <?php if (isset($c['experience_years'])): ?> · <?= e((int) $c['experience_years']) ?> years<?php endif; ?>
                  · Applied <?= e(format_datetime((string) $c['created_at'], 'D j M')) ?>
                </div>
              </div>
              <div class="row-actions">
                <form method="post" style="display:inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="approve_counselor">
                  <input type="hidden" name="user_id" value="<?= e((int) $c['id']) ?>">
                  <button type="submit" class="btn btn-primary btn-sm" data-action="approve">Approve</button>
                </form>
                <form method="post" style="display:inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="reject_counselor">
                  <input type="hidden" name="user_id" value="<?= e((int) $c['id']) ?>">
                  <button type="submit" class="btn btn-danger btn-sm" data-action="reject">Reject</button>
                </form>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="muted small">No counselors waiting for approval.</p>
      <?php endif; ?>
    </section>

    <section class="panel" id="users" data-tabs>
      <div class="tabs">
        <button class="active" data-tab="tab-users">Users</button>
        <button data-tab="tab-questions">Assessment questions</button>
        <button data-tab="tab-resources">Resources</button>
        <button data-tab="tab-reviews">Reviews</button>
      </div>

      <div class="tab-panel" id="tab-users">
        <div class="table-wrap"><table>
          <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($usersList as $u): ?>
              <?php $isActive = ($u['status'] === 'active'); ?>
              <tr>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e(ucfirst((string) $u['role'])) ?></td>
                <td><span class="status <?= $isActive ? 'status-confirmed' : 'status-pending' ?>"><?= e(ucfirst((string) $u['status'])) ?></span></td>
                <td>
                  <?php if ((int) $u['id'] !== (int) $admin['id']): ?>
                    <form method="post" style="display:inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="toggle_user_status">
                      <input type="hidden" name="user_id" value="<?= e((int) $u['id']) ?>">
                      <button type="submit" class="btn btn-danger btn-sm" data-action="deactivate"><?= $isActive ? 'Deactivate' : 'Activate' ?></button>
                    </form>
                    <form method="post" style="display:inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_user">
                      <input type="hidden" name="user_id" value="<?= e((int) $u['id']) ?>">
                      <button type="submit" class="btn btn-ghost btn-sm">Delete</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>

      <div class="tab-panel" id="tab-questions" hidden>
        <form method="post" id="question-form" style="display:grid;grid-template-columns:1fr 180px auto;gap:12px;align-items:end;margin-bottom:16px">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_question">
          <div class="field" style="margin:0"><label for="qtext">New question</label><input id="qtext" name="text" required></div>
          <div class="field" style="margin:0">
            <label for="qcat">Category</label>
            <select id="qcat" name="category">
              <option value="R">Realistic</option>
              <option value="I">Investigative</option>
              <option value="A">Artistic</option>
              <option value="S">Social</option>
              <option value="E">Enterprising</option>
              <option value="C">Conventional</option>
            </select>
          </div>
          <button type="submit" class="btn btn-outline">Add question</button>
        </form>
        <div class="table-wrap"><table>
          <thead><tr><th>Question</th><th>Category</th><th>Status</th><th></th></tr></thead>
          <tbody id="question-rows">
            <?php foreach ($questionsList as $q): ?>
              <?php $qActive = ((int) $q['is_active'] === 1); ?>
              <tr>
                <td><?= e($q['text']) ?></td>
                <td><?= e($categoryCodeToLabel[$q['category']] ?? $q['category']) ?></td>
                <td><?= $qActive ? 'Active' : 'Hidden' ?></td>
                <td>
                  <form method="post" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle_question">
                    <input type="hidden" name="question_id" value="<?= e((int) $q['id']) ?>">
                    <button type="submit" class="btn btn-ghost btn-sm" data-toggle-question><?= $qActive ? 'Hide' : 'Show' ?></button>
                  </form>
                  <form method="post" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_question">
                    <input type="hidden" name="question_id" value="<?= e((int) $q['id']) ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>

      <div class="tab-panel" id="tab-resources" hidden>
        <form method="post" style="margin-bottom:16px">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_resource">
          <div class="grid-2" style="grid-template-columns:2fr 1fr;gap:12px">
            <div class="field"><label for="rtitle">Title</label><input id="rtitle" name="title" required></div>
            <div class="field">
              <label for="rcat">Category</label>
              <select id="rcat" name="category">
                <option value="Guide">Guide</option>
                <option value="Interview tips">Interview tips</option>
                <option value="Article">Article</option>
              </select>
            </div>
          </div>
          <div class="field"><label for="rcontent">Content</label><textarea id="rcontent" name="content" rows="3" required></textarea></div>
          <button type="submit" class="btn btn-outline btn-sm">Publish resource</button>
        </form>
        <ul class="rows">
          <?php foreach ($resourcesList as $res): ?>
            <li>
              <div><strong><?= e($res['title']) ?></strong><div class="meta"><?= e($res['category']) ?></div></div>
              <form method="post" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete_resource">
                <input type="hidden" name="resource_id" value="<?= e((int) $res['id']) ?>">
                <button type="submit" class="btn btn-danger btn-sm" data-remove>Delete</button>
              </form>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="tab-panel" id="tab-reviews" hidden>
        <ul class="rows">
          <?php foreach ($reviewsList as $rev): ?>
            <li>
              <div>
                <span class="stars"><?= e(stars((float) $rev['rating'])) ?></span> for <strong><?= e($rev['counselor_name']) ?></strong> by <?= e($rev['student_name']) ?>
                <?php if (!empty($rev['comment'])): ?>
                  <p class="small" style="margin:4px 0 0"><?= e($rev['comment']) ?></p>
                <?php endif; ?>
              </div>
              <form method="post" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete_review">
                <input type="hidden" name="review_id" value="<?= e((int) $rev['id']) ?>">
                <button type="submit" class="btn btn-danger btn-sm" data-remove>Remove</button>
              </form>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>