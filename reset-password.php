<?php
// reset-password.php - set a new password from the reset link (Ziad)

require_once __DIR__ . '/includes/functions.php';

// The reset page must never be stored by the browser or sent as a Referer.
header('Cache-Control: no-store');

// Returns the reset row (id, user_id) for a token that can still be used,
// or null. With $lock the row stays locked until the transaction ends, so
// the same link can not be used twice at the same moment.
function find_reset(PDO $pdo, string $token, bool $lock = false): ?array
{
    // the token must be 64 hex characters
    if (!preg_match('/^[0-9a-f]{64}$/', $token)) {
        return null;
    }
    // find the token by its hash (not used and not expired)
    $stmt = $pdo->prepare('SELECT id, user_id FROM password_resets
                           WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()'
                           . ($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([hash('sha256', $token)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

$token = (string) ($_POST['token'] ?? $_GET['token'] ?? '');
$fieldErrors = [];

// the form was sent
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    $passwordError = password_rule_error($password);
    // check the new password
    if ($passwordError !== null) {
        $fieldErrors['password'] = $passwordError;
    }
    if ($confirm !== $password) {
        $fieldErrors['confirm_password'] = "Passwords don't match.";
    }

    // save the new password, mark the link as used and delete other links
    if (!$fieldErrors) {
        $pdo->beginTransaction();
        $reset = find_reset($pdo, $token, true);
        if ($reset === null) {
            $pdo->rollBack();
            flash('error', 'This link is not valid or has expired');
            redirect('forgot-password.php');
        }
        $userId = (int) $reset['user_id'];
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
        $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = ?')
            ->execute([(int) $reset['id']]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ? AND id <> ?')
            ->execute([$userId, (int) $reset['id']]);
        $pdo->commit();

        // If someone was logged in on this browser, log them out.
        end_session();
        flash('success', 'Your password has been changed. Log in with your new password');
        redirect('login.php');
    }
}

$valid = find_reset($pdo, $token) !== null;
$flashes = take_flashes();

$pageTitle = 'Choose a new password';
$mainClass = 'auth';
$showFlashes = false; // this page shows them inside the form
$showSiteFooter = false;
require __DIR__ . '/includes/header.php';
?>
  <div class="auth-side">
    <h2>Choose a new password</h2>
    <p>Pick a password with at least 8 characters that you don't use on other sites.</p>
  </div>
  <div class="auth-form">
    <?php if (!$valid): ?>
      <div>
        <h1 style="font-size:2rem">Reset your password</h1>
        <div class="alert alert-error">This link is not valid or has expired</div>
        <p>Reset links work once and for one hour. You can ask for a new one.</p>
        <a href="forgot-password.php" class="btn btn-primary btn-block">Send a new link</a>
        <p class="muted small" style="margin-top:16px"><a href="login.php">Back to log in</a></p>
      </div>
    <?php else: ?>
      <form method="post" action="reset-password.php" data-validate="new-password" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <h1 style="font-size:2rem">New password</h1>
        <?php foreach ($flashes as $f): ?>
          <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
        <?php endforeach; ?>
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
      </form>
    <?php endif; ?>
  </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
