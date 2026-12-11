<?php
/*
 * File:    forgot-password.php
 * Owner:   Ziad El-Habashy
 * Covers:  FR-04, NFR-02 (task Z7)
 *
 * - One email field. The answer is always "If this email has an account, we
 *   sent a reset link", so nobody can learn which emails exist.
 * - If the account exists: its old reset tokens are deleted and a new one is
 *   made (64 random hex characters). Only the sha256 hash of the token is
 *   stored, with expires_at one hour from now.
 * - The email with the link is written to logs/emails.log. While DEMO_MAIL
 *   is true the link is also shown on this page.
 */
require_once __DIR__ . '/includes/functions.php';

const SENT_MESSAGE = 'If this email has an account, we sent a reset link';

$email = '';
$fieldErrors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors['email'] = 'Enter a valid email address, like name@example.com.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $userId = (int) $user['id'];
            $token  = bin2hex(random_bytes(32));
            $link   = APP_URL . '/reset-password.php?token=' . $token;

            $pdo->beginTransaction();
            $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$userId]);
            $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at)
                           VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))')
                ->execute([$userId, hash('sha256', $token)]);
            $pdo->commit();

            log_email(
                $email,
                'Reset your NextStep password',
                "Hello " . $user['full_name'] . ",\n\n"
                . "Someone asked to reset the password of your NextStep account.\n"
                . "To choose a new password, open this link within one hour:\n\n"
                . $link . "\n\n"
                . "The link works only once. If you did not ask for this, ignore this email; "
                . "your password stays the same."
            );

            if (DEMO_MAIL) {
                $_SESSION['demo_reset_link'] = $link;
            }
        }

        flash('success', SENT_MESSAGE);
        redirect('forgot-password.php');
    }
}

$flashes  = take_flashes();
$demoLink = $_SESSION['demo_reset_link'] ?? null;
unset($_SESSION['demo_reset_link']);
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
  <title>Reset your password | NextStep</title>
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
    <h2>Forgot your password?</h2>
    <p>Enter the email you signed up with and we'll send you a link to choose a new password. The link works for one hour.</p>
  </div>
  <div class="auth-form">
    <form method="post" action="forgot-password.php" data-validate="forgot" novalidate>
      <?= csrf_field() ?>
      <h1 style="font-size:2rem">Reset your password</h1>
      <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
      <?php if ($demoLink !== null): ?>
        <div class="alert alert-warning">
          <strong>Demo mode:</strong> there is no mail service, so here is the link from the email
          (also saved in logs/emails.log):<br>
          <a href="<?= e($demoLink) ?>" style="word-break:break-all"><?= e($demoLink) ?></a>
        </div>
      <?php endif; ?>
      <div class="field<?= isset($fieldErrors['email']) ? ' has-error' : '' ?>">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        <div class="field-error"><?= e($fieldErrors['email'] ?? '') ?></div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Send reset link</button>
      <p class="muted small" style="margin-top:16px"><a href="login.php">Back to log in</a></p>
    </form>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
