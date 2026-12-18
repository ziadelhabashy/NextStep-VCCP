<?php
// change-password.php - change password for any logged-in user (Ziad)

require_once __DIR__ . '/includes/functions.php';

// any logged-in user can change their password
$user = require_role('student', 'counselor', 'admin');
$fieldErrors = [];

// the form was sent
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $current  = (string) ($_POST['current_password'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    // get the current password hash to compare with
    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([(int) $user['id']]);
    $hash = (string) $stmt->fetchColumn();

    // check the current password and the new one
    if ($current === '') {
        $fieldErrors['current_password'] = 'Enter your current password.';
    } elseif (!password_verify($current, $hash)) {
        $fieldErrors['current_password'] = 'Current password is not correct.';
    }

    $passwordError = password_rule_error($password);
    if ($passwordError !== null) {
        $fieldErrors['password'] = $passwordError;
    } elseif (password_verify($password, $hash)) {
        $fieldErrors['password'] = 'New password must be different from the current one.';
    }
    if ($confirm !== $password) {
        $fieldErrors['confirm_password'] = "Passwords don't match.";
    }

    // save the new password and delete old reset links
    if (!$fieldErrors) {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')
            ->execute([(int) $user['id']]);
        $pdo->commit();

        session_regenerate_id(true);
        flash('success', 'Your password has been changed');
        // back to the dashboard
        redirect(dashboard_for($user['role']));
    }
}

$flashes = take_flashes();

$pageTitle = 'Change password';
$mainClass = 'auth';
$showFlashes = false; // this page shows them inside the form
$showSiteFooter = false;
require __DIR__ . '/includes/header.php';
?>
  <div class="auth-side">
    <h2>Change your password</h2>
    <p>Logged in as <?= e($user['email']) ?>. Pick a new password with at least 8 characters.</p>
  </div>
  <div class="auth-form">
    <form method="post" action="change-password.php" data-validate="change-password" novalidate>
      <?= csrf_field() ?>
      <h1 style="font-size:2rem">Change password</h1>
      <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
      <div class="field<?= isset($fieldErrors['current_password']) ? ' has-error' : '' ?>">
        <label for="current_password">Current password</label>
        <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        <div class="field-error"><?= e($fieldErrors['current_password'] ?? 'Enter your current password.') ?></div>
      </div>
      <div class="field<?= isset($fieldErrors['password']) ? ' has-error' : '' ?>">
        <label for="password">New password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" required>
        <div class="field-error"><?= e($fieldErrors['password'] ?? 'Password must be at least 8 characters.') ?></div>
      </div>
      <div class="field<?= isset($fieldErrors['confirm_password']) ? ' has-error' : '' ?>">
        <label for="confirm_password">Confirm new password</label>
        <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
        <div class="field-error"><?= e($fieldErrors['confirm_password'] ?? "Passwords don't match.") ?></div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Save new password</button>
      <p class="muted small" style="margin-top:16px"><a href="<?= e(dashboard_for($user['role'])) ?>">Cancel</a></p>
    </form>
  </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
