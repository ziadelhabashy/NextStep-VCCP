<?php
/*
 * File:    login.php
 * Owner:   Ziad El-Habashy
 * Covers:  FR-02, FR-05, FR-29, NFR-02 (tasks Z5, Z9)
 *
 * - Finds the user by lower-case email and checks the password with
 *   password_verify. A wrong email and a wrong password give the same
 *   message, so nobody can learn which emails exist.
 * - Only after the password is right it checks the status (pending,
 *   inactive).
 * - On success: new session id, only user_id and last_seen stored, then the
 *   user's dashboard (a student with a waiting free test goes to results).
 * - A user who is already logged in is sent to their dashboard.
 */
require_once __DIR__ . '/includes/functions.php';

// A real bcrypt hash of a random string. Checked when the email is unknown so
// a wrong email takes as long as a wrong password.
const DUMMY_HASH = '$2y$10$NLYMglucL8QBWfGUzJwPQ.VSzVw8kDzLj09EuaKh9DcRdJ3zzmVjO';

$current = current_user();
if ($current !== null) {
    redirect(dashboard_for($current['role']));
}

$email = '';
$formError = '';
$fieldErrors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $email    = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors['email'] = 'Enter a valid email address, like name@example.com.';
    }
    if ($password === '') {
        $fieldErrors['password'] = 'Enter your password.';
    }

    if (!$fieldErrors) {
        $stmt = $pdo->prepare('SELECT id, password_hash, role, status FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $passwordOk = password_verify($password, $user ? $user['password_hash'] : DUMMY_HASH);

        if (!$user || !$passwordOk) {
            $formError = 'Email or password is not correct';
        } elseif ($user['status'] === 'pending') {
            $formError = 'Your counselor account is waiting for approval';
        } elseif ($user['status'] === 'inactive') {
            $formError = 'This account has been deactivated';
        } else {
            $userId = (int) $user['id'];

            // Upgrade the hash if PHP's default algorithm or cost changed.
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
            }

            login_user($userId);
            redirect($user['role'] === 'student' ? student_landing_page($userId) : dashboard_for($user['role']));
        }
    }
}

$flashes = take_flashes();
?>
<!--
  By:     Ziad El-Habashy
  Covers: FR-02, FR-05, FR-29
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in | NextStep</title>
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
    <h2>Welcome back</h2>
    <p>Log in to see your upcoming sessions, assessment results and recommendations.</p>
    <p class="small"><strong>Demo accounts</strong> (password: password123)<br>
      Student: yassin@nextstep.test<br>Counselor: nour@nextstep.test<br>Admin: admin@nextstep.test</p>
  </div>
  <div class="auth-form">
    <form method="post" action="login.php" data-validate="login" novalidate>
      <?= csrf_field() ?>
      <h1 style="font-size:2rem">Log in</h1>
      <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
      <div class="alert alert-error" id="form-error"<?= $formError === '' ? ' hidden' : '' ?>><?= e($formError) ?></div>
      <div class="field<?= isset($fieldErrors['email']) ? ' has-error' : '' ?>">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        <div class="field-error"><?= e($fieldErrors['email'] ?? '') ?></div>
      </div>
      <div class="field<?= isset($fieldErrors['password']) ? ' has-error' : '' ?>">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
        <div class="field-error"><?= e($fieldErrors['password'] ?? '') ?></div>
      </div>
      <p class="small"><a href="forgot-password.php">Forgot your password?</a></p>
      <button type="submit" class="btn btn-primary btn-block">Log in</button>
      <p class="muted small" style="margin-top:16px">New here? <a href="register.php">Create an account</a></p>
    </form>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
