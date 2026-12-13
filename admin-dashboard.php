<?php
/*
 * File:    admin-dashboard.php
 * Owner:   Marwan Farag
 * Covers:  FR-28 to FR-31, FR-25, FR-30 (UR-21 to UR-24)
 *
 * Admin only. Shows the numbers (M5), the counselors waiting for approval and
 * four tabs: users (M6), assessment questions, resources and reviews (M7).
 * Every button posts to admin-action.php, which changes the data, sets a
 * flash message and comes back here (?tab=... opens the right tab).
 */
require_once __DIR__ . '/includes/functions.php';

$admin = require_role('admin');

const ADMIN_TABS = ['users', 'questions', 'resources', 'reviews'];
const CATEGORY_NAMES = [
    'R' => 'Realistic', 'I' => 'Investigative', 'A' => 'Artistic',
    'S' => 'Social', 'E' => 'Enterprising', 'C' => 'Conventional',
];
$tab = in_array($_GET['tab'] ?? '', ADMIN_TABS, true) ? $_GET['tab'] : 'users';

// ---- M5: the numbers, in one query
$stats = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM users WHERE role = 'student') AS students,
        (SELECT COUNT(*) FROM users WHERE role = 'counselor' AND status = 'active') AS active_counselors,
        (SELECT COUNT(*) FROM users WHERE role = 'counselor' AND status = 'pending') AS pending_counselors,
        (SELECT COUNT(*) FROM bookings WHERE created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')) AS bookings_month,
        (SELECT ROUND(AVG(rating), 1) FROM reviews) AS avg_rating"
)->fetch();
$students          = (int) $stats['students'];
$activeCounselors  = (int) $stats['active_counselors'];
$pendingCounselors = (int) $stats['pending_counselors'];
$bookingsMonth     = (int) $stats['bookings_month'];
$avgRating         = $stats['avg_rating'] === null ? 'No reviews yet' : 'avg rating ' . number_format((float) $stats['avg_rating'], 1);

// ---- Counselors waiting for approval
$pending = $pdo->query(
    "SELECT u.id, u.full_name, u.email, u.created_at, cp.title, cp.experience_years
       FROM users u
       LEFT JOIN counselor_profiles cp ON cp.user_id = u.id
      WHERE u.role = 'counselor' AND u.status = 'pending'
      ORDER BY u.created_at ASC, u.id ASC"
)->fetchAll();

// ---- Tabs
$users = $pdo->query(
    "SELECT id, full_name, email, role, status FROM users
      ORDER BY FIELD(role, 'admin', 'counselor', 'student'), full_name"
)->fetchAll();

$questions = $pdo->query('SELECT id, text, category, is_active FROM assessment_questions ORDER BY id')->fetchAll();
$activeQuestions = count(array_filter($questions, fn ($q) => (int) $q['is_active'] === 1));

$resources = $pdo->query(
    "SELECT id, title, category, video_url, published_at FROM resources
      ORDER BY FIELD(category, 'Guide', 'Interview tips', 'Article'), published_at DESC, id DESC"
)->fetchAll();
$confirmResource = (int) ($_GET['confirm_resource'] ?? 0);

$reviews = $pdo->query(
    "SELECT r.id, r.rating, r.comment, r.created_at,
            c.full_name AS counselor_name, s.full_name AS student_name
       FROM reviews r
       JOIN bookings b ON b.id = r.booking_id
       JOIN users c ON c.id = b.counselor_id
       JOIN users s ON s.id = b.student_id
      ORDER BY r.created_at DESC, r.id DESC"
)->fetchAll();

$statusClass = ['active' => 'status-confirmed', 'pending' => 'status-pending', 'inactive' => 'status-declined'];

// Prints a small form that posts one action to admin-action.php.
function action_button(string $action, int $id, string $label, string $class, string $tab, array $extra = []): string
{
    $html = '<form method="post" action="admin-action.php" style="display:inline">' . csrf_field()
        . '<input type="hidden" name="action" value="' . e($action) . '">'
        . '<input type="hidden" name="id" value="' . e($id) . '">'
        . '<input type="hidden" name="tab" value="' . e($tab) . '">';
    foreach ($extra as $name => $value) {
        $html .= '<input type="hidden" name="' . e($name) . '" value="' . e($value) . '">';
    }
    return $html . '<button type="submit" class="btn ' . e($class) . ' btn-sm">' . e($label) . '</button></form>';
}

$pageTitle = 'Admin dashboard';
require __DIR__ . '/includes/header.php';
?>
  <div class="wrap">
    <div class="page-head"><h1>Admin dashboard</h1></div>
    <div class="grid-3" style="margin-bottom:24px">
      <div class="panel stat"><strong><?= e($students) ?></strong>Students</div>
      <div class="panel stat mustard"><strong><?= e($activeCounselors) ?></strong>Counselors (<?= e($pendingCounselors) ?> pending)</div>
      <div class="panel stat ink"><strong><?= e($bookingsMonth) ?></strong>Bookings this month · <?= e($avgRating) ?></div>
    </div>

    <section class="panel">
      <h2>Counselors waiting for approval</h2>
      <?php if (!$pending): ?>
        <p class="muted">No counselors are waiting for approval.</p>
      <?php else: ?>
        <ul class="rows">
          <?php foreach ($pending as $p): ?>
            <li>
              <div><strong><?= e($p['full_name']) ?></strong> <span class="status status-pending">Pending</span>
                <div class="meta"><?= e($p['email']) ?> · <?= e($p['title'] ?: 'No title yet') ?> · <?= e((int) $p['experience_years']) ?> years · Applied <?= e(format_datetime((string) $p['created_at'], 'D j M')) ?></div></div>
              <div class="row-actions">
                <?= action_button('approve', (int) $p['id'], 'Approve', 'btn-primary', 'users') ?>
                <?= action_button('reject', (int) $p['id'], 'Reject', 'btn-danger', 'users') ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <section class="panel" id="users" data-tabs>
      <div class="tabs">
        <button<?= $tab === 'users' ? ' class="active"' : '' ?> data-tab="tab-users">Users</button>
        <button<?= $tab === 'questions' ? ' class="active"' : '' ?> data-tab="tab-questions">Assessment questions</button>
        <button<?= $tab === 'resources' ? ' class="active"' : '' ?> data-tab="tab-resources">Resources</button>
        <button<?= $tab === 'reviews' ? ' class="active"' : '' ?> data-tab="tab-reviews">Reviews</button>
      </div>

      <div class="tab-panel" id="tab-users"<?= $tab === 'users' ? '' : ' hidden' ?>>
        <div class="table-wrap"><table>
          <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <tr>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e(ucfirst($u['role'])) ?></td>
                <td><span class="status <?= e($statusClass[$u['status']] ?? '') ?>"><?= e(ucfirst($u['status'])) ?></span></td>
                <td>
                  <?php if ($u['role'] !== 'admin' && (int) $u['id'] !== (int) $admin['id']): ?>
                    <?php if ($u['status'] === 'active'): ?>
                      <?= action_button('deactivate', (int) $u['id'], 'Deactivate', 'btn-danger', 'users') ?>
                    <?php elseif ($u['status'] === 'inactive'): ?>
                      <?= action_button('reactivate', (int) $u['id'], 'Reactivate', 'btn-outline', 'users') ?>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>

      <div class="tab-panel" id="tab-questions"<?= $tab === 'questions' ? '' : ' hidden' ?>>
        <form method="post" action="admin-action.php" style="display:grid;grid-template-columns:1fr 180px auto;gap:12px;align-items:end;margin-bottom:16px">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_question">
          <input type="hidden" name="tab" value="questions">
          <div class="field" style="margin:0"><label for="qtext">New question</label><input id="qtext" name="text" maxlength="255" required></div>
          <div class="field" style="margin:0"><label for="qcat">Category</label><select id="qcat" name="category">
            <?php foreach (CATEGORY_NAMES as $code => $name): ?><option value="<?= e($code) ?>"><?= e($name) ?></option><?php endforeach; ?>
          </select></div>
          <button type="submit" class="btn btn-outline">Add question</button>
        </form>
        <p class="muted small"><?= e($activeQuestions) ?> active questions. At least 30 must stay active.</p>
        <div class="table-wrap"><table>
          <thead><tr><th>Question</th><th>Category</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($questions as $q): ?>
              <tr>
                <td><?= e($q['text']) ?></td>
                <td><?= e(CATEGORY_NAMES[$q['category']] ?? $q['category']) ?></td>
                <td><?= (int) $q['is_active'] === 1 ? 'Active' : 'Hidden' ?></td>
                <td><?= action_button('toggle_question', (int) $q['id'], (int) $q['is_active'] === 1 ? 'Hide' : 'Show', 'btn-ghost', 'questions') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>

      <div class="tab-panel" id="tab-resources"<?= $tab === 'resources' ? '' : ' hidden' ?>>
        <form method="post" action="admin-action.php" style="margin-bottom:16px">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="publish_resource">
          <input type="hidden" name="tab" value="resources">
          <div class="grid-2" style="grid-template-columns:2fr 1fr;gap:12px">
            <div class="field"><label for="rtitle">Title</label><input id="rtitle" name="title" maxlength="200" required></div>
            <div class="field"><label for="rcat">Category</label><select id="rcat" name="category"><option>Guide</option><option>Interview tips</option><option>Article</option></select></div>
          </div>
          <div class="field"><label for="rcontent">Content</label><textarea id="rcontent" name="content" rows="3" required></textarea></div>
          <div class="field"><label for="rvideo">YouTube link (optional)</label><input id="rvideo" name="video_url" type="url" maxlength="255" placeholder="https://www.youtube.com/watch?v=..."></div>
          <button type="submit" class="btn btn-outline btn-sm">Publish resource</button>
        </form>
        <?php if (!$resources): ?>
          <p class="muted">No resources yet.</p>
        <?php endif; ?>
        <ul class="rows">
          <?php foreach ($resources as $r): ?>
            <li>
              <div><strong><?= e($r['title']) ?></strong><div class="meta"><?= e($r['category']) ?> · <?= e(format_datetime((string) $r['published_at'], 'j M Y')) ?><?= !empty($r['video_url']) ? ' · &#9654; YouTube' : '' ?></div></div>
              <div class="row-actions">
                <?php if ($confirmResource === (int) $r['id']): ?>
                  <span class="small">Delete this resource?</span>
                  <?= action_button('delete_resource', (int) $r['id'], 'Yes, delete', 'btn-danger', 'resources', ['confirm' => 'yes']) ?>
                  <a href="admin-dashboard.php?tab=resources#users" class="btn btn-ghost btn-sm">Cancel</a>
                <?php else: ?>
                  <a href="admin-dashboard.php?tab=resources&amp;confirm_resource=<?= e((int) $r['id']) ?>#users" class="btn btn-danger btn-sm">Delete</a>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="tab-panel" id="tab-reviews"<?= $tab === 'reviews' ? '' : ' hidden' ?>>
        <?php if (!$reviews): ?>
          <p class="muted">No reviews yet.</p>
        <?php endif; ?>
        <ul class="rows">
          <?php foreach ($reviews as $rv): ?>
            <li>
              <div><span class="stars"><?= e(stars((float) $rv['rating'])) ?></span> for <strong><?= e($rv['counselor_name']) ?></strong> by <?= e($rv['student_name']) ?>
                <?php if ($rv['comment'] !== null && $rv['comment'] !== ''): ?><p class="small" style="margin:4px 0 0"><?= e($rv['comment']) ?></p><?php endif; ?></div>
              <?= action_button('remove_review', (int) $rv['id'], 'Remove', 'btn-danger', 'reviews') ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
