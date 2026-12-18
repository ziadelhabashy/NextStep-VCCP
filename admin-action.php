<?php
// admin-action.php - every admin button posts here (Marwan)

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/resources.php'; // youtube_url()
if (is_file(__DIR__ . '/includes/reviews.php')) {
    require_once __DIR__ . '/includes/reviews.php'; // Youssef's recalculate_rating()
}

// only the admin can use this page
$admin = require_role('admin');

// only POST requests, with a valid CSRF token
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('admin-dashboard.php');
}
verify_csrf();

// which button was pressed, and which row
$action = (string) ($_POST['action'] ?? '');
$id     = (int) ($_POST['id'] ?? 0);
$tab    = in_array($_POST['tab'] ?? '', ['users', 'questions', 'resources', 'reviews'], true) ? $_POST['tab'] : 'users';
$back   = 'admin-dashboard.php?tab=' . $tab . '#users';

const MIN_ACTIVE_QUESTIONS = 30;

// Recomputes a counselor's avg_rating and review_count from the reviews.
// Uses Youssef's recalculate_rating() when it exists.
function refresh_rating(PDO $pdo, int $counselorId): void
{
    if (function_exists('recalculate_rating')) {
        recalculate_rating($counselorId);
        return;
    }
    $pdo->prepare(
        'UPDATE counselor_profiles cp
            SET cp.avg_rating = (SELECT COALESCE(ROUND(AVG(r.rating), 1), 0)
                                   FROM reviews r JOIN bookings b ON b.id = r.booking_id
                                  WHERE b.counselor_id = cp.user_id),
                cp.review_count = (SELECT COUNT(*)
                                     FROM reviews r JOIN bookings b ON b.id = r.booking_id
                                    WHERE b.counselor_id = cp.user_id)
          WHERE cp.user_id = ?'
    )->execute([$counselorId]);
}

// do the action of the button
switch ($action) {

    // counselors waiting for approval
    case 'approve':
    case 'reject':
        $newStatus = $action === 'approve' ? 'active' : 'inactive';
        // approve or reject a pending counselor
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'counselor' AND status = 'pending'");
        $stmt->execute([$newStatus, $id]);
        if ($stmt->rowCount() === 1) {
            flash('success', $action === 'approve' ? 'Counselor approved. They can now log in' : 'Application rejected');
        } else {
            flash('error', 'This counselor is not waiting for approval');
        }
        break;

    // deactivate and reactivate users (never an admin, never yourself)
    case 'deactivate':
    case 'reactivate':
        // the admin can not deactivate their own account
        if ($id === (int) $admin['id']) {
            flash('error', 'You can not change your own account');
            break;
        }
        [$from, $to] = $action === 'deactivate' ? ['active', 'inactive'] : ['inactive', 'active'];
        // change the status (admins are never changed)
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role <> 'admin' AND status = ?");
        $stmt->execute([$to, $id, $from]);
        if ($stmt->rowCount() === 1) {
            flash('success', $action === 'deactivate' ? 'Account deactivated' : 'Account reactivated');
        } else {
            flash('error', 'This account can not be changed');
        }
        break;

    // assessment questions
    case 'add_question':
        $text     = trim((string) ($_POST['text'] ?? ''));
        $category = (string) ($_POST['category'] ?? '');
        // check the question text
        if ($text === '' || mb_strlen($text, 'UTF-8') > 255) {
            flash('error', 'The question must be 1 to 255 characters');
        } elseif (!in_array($category, ['R', 'I', 'A', 'S', 'E', 'C'], true)) {
            flash('error', 'Choose one of the six categories');
        } else {
            $pdo->prepare('INSERT INTO assessment_questions (text, category, is_active) VALUES (?, ?, 1)')
                ->execute([$text, $category]);
            flash('success', 'Question added');
        }
        break;

    case 'toggle_question':
        // turn a question on or off, but keep at least 30 active questions
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT is_active FROM assessment_questions WHERE id = ? FOR UPDATE');
        $stmt->execute([$id]);
        $isActive = $stmt->fetchColumn();
        if ($isActive === false) {
            $pdo->rollBack();
            flash('error', 'Question not found');
            break;
        }
        if ((int) $isActive === 1) {
            $count = (int) $pdo->query('SELECT COUNT(*) FROM assessment_questions WHERE is_active = 1 FOR UPDATE')->fetchColumn();
            if ($count <= MIN_ACTIVE_QUESTIONS) {
                $pdo->rollBack();
                flash('error', 'At least 30 questions must stay active');
                break;
            }
        }
        $pdo->prepare('UPDATE assessment_questions SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
        $pdo->commit();
        flash('success', (int) $isActive === 1 ? 'Question hidden' : 'Question shown again');
        break;

    // resources
    case 'publish_resource':
        $title    = trim((string) ($_POST['title'] ?? ''));
        $category = (string) ($_POST['category'] ?? '');
        $content  = trim((string) ($_POST['content'] ?? ''));
        $video    = youtube_url((string) ($_POST['video_url'] ?? ''));
        // check the resource fields
        if ($title === '' || mb_strlen($title, 'UTF-8') > 200) {
            flash('error', 'The title must be 1 to 200 characters');
        } elseif (!in_array($category, ['Guide', 'Interview tips', 'Article'], true)) {
            flash('error', 'Choose a category');
        } elseif ($content === '') {
            flash('error', 'Write the content of the resource');
        } elseif ($video === null) {
            flash('error', 'The video link must be a YouTube link (https://www.youtube.com/... or https://youtu.be/...)');
        } else {
            $pdo->prepare('INSERT INTO resources (title, category, content, video_url) VALUES (?, ?, ?, ?)')
                ->execute([$title, $category, $content, $video === '' ? null : $video]);
            flash('success', 'Resource published');
        }
        break;

    case 'delete_resource':
        // delete only after the admin confirmed
        if (($_POST['confirm'] ?? '') !== 'yes') {
            redirect('admin-dashboard.php?tab=resources&confirm_resource=' . $id . '#users');
        }
        $stmt = $pdo->prepare('DELETE FROM resources WHERE id = ?');
        $stmt->execute([$id]);
        flash($stmt->rowCount() === 1 ? 'success' : 'error', $stmt->rowCount() === 1 ? 'Resource deleted' : 'Resource not found');
        break;

    // remove a review and recalculate the counselor's rating
    case 'remove_review':
        // delete the review, then update the counselor's rating
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT b.counselor_id FROM reviews r JOIN bookings b ON b.id = r.booking_id WHERE r.id = ? FOR UPDATE');
        $stmt->execute([$id]);
        $counselorId = $stmt->fetchColumn();
        if ($counselorId === false) {
            $pdo->rollBack();
            flash('error', 'Review not found');
            break;
        }
        $pdo->prepare('DELETE FROM reviews WHERE id = ?')->execute([$id]);
        refresh_rating($pdo, (int) $counselorId);
        $pdo->commit();
        flash('success', 'Review removed and the rating updated');
        break;

    default:
        flash('error', 'Unknown action');
}

// back to the same tab of the dashboard
redirect($back);
