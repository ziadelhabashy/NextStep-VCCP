<?php
/*
 * File:    reset-password.php
 * Owner:   Ziad El-Habashy
 * Covers:  FR-04, NFR-02 (task Z7)
 *
 * - Opened from the link in the reset email: reset-password.php?token=...
 * - The token is looked up by its sha256 hash. It must not be used and not
 *   expired, otherwise the page shows "This link is not valid or has expired".
 * - The new password follows the same rules as registration.
 * - On success, in one transaction: the password_hash is updated, the token
 *   is marked used and the user's other tokens are deleted. Then the user is
 *   sent to the login page.
 */
require_once __DIR__ . '/includes/functions.php';

// The reset page must never be stored by the browser or sent as a Referer.
header('Cache-Control: no-store');

// Returns the reset row (id, user_id) for a token that can still be used,
// or null. With $lock the row stays locked until the transaction ends, so
// the same link can not be used twice at the same moment.
function find_reset(PDO $pdo, string $token, bool $lock = false): ?array
{
    if (!preg_match('/^[0-9a-f]{64}$/', $token)) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT id, user_id FROM password_resets
                           WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()'
                           . ($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([hash('sha256', $token)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

$token = (string) ($_POST['token'] ?? $_GET['token'] ?? '');
$fieldErrors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    $passwordError = password_rule_error($password);
    if ($passwordError !== null) {
        $fieldErrors['password'] = $passwordError;
    }
    if ($confirm !== $password) {
        $fieldErrors['confirm_password'] = "Passwords don't match.";
    }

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
?>
<!--
  By:     Ziad El-Habashy
  Covers: FR-04
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Choose a new password | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="index.php" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
              <a href="index.php#how">How it works</a>
              <a href="explore-counselors.php">Explore counselors</a>
              <a href="login.php" class="active">Log in</a>
                    <a href="register.php" class="btn btn-primary btn-sm" style="color:#fff;margin-left:8px">Get started</a>
          </nav>
  </div>
</header>
<main class="auth">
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
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
