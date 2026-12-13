<?php
/*
 * File:    change-password.php
 * Owner:   Ziad El-Habashy
 * Covers:  FR-04, NFR-02 (task Z7)
 *
 * - For every logged-in user (student, counselor, admin).
 * - Asks for the current password and checks it with password_verify.
 * - The new password follows the registration rules, must be different from
 *   the current one, and must be typed twice.
 * - On success: the new hash is saved, waiting reset links are deleted, the
 *   session gets a new id and the user goes back to their dashboard.
 */
require_once __DIR__ . '/includes/functions.php';

$user = require_role('student', 'counselor', 'admin');
$fieldErrors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $current  = (string) ($_POST['current_password'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([(int) $user['id']]);
    $hash = (string) $stmt->fetchColumn();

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

    if (!$fieldErrors) {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')
            ->execute([(int) $user['id']]);
        $pdo->commit();

        session_regenerate_id(true);
        flash('success', 'Your password has been changed');
        redirect(dashboard_for($user['role']));
    }
}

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
  <title>Change password | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="<?= e(dashboard_for($user['role'])) ?>" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
      <a href="<?= e(dashboard_for($user['role'])) ?>">Dashboard</a>
      <a href="change-password.php" class="active">Change password</a>
      <a href="logout.php">Log out</a>
    </nav>
  </div>
</header>
<main class="auth">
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
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
