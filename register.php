<?php
/*
 * File:    register.php
 * Owner:   Ziad El-Habashy
 * Covers:  FR-01, FR-05, NFR-01, NFR-02, NFR-13 (tasks Z4, Z9)
 *
 * - Checks every field on the server (the checks in main.js are only a help).
 * - Saves the user and an empty profile row in one transaction, with the
 *   password stored by password_hash().
 * - Student: active, logged in at once, then dashboard (or results when a
 *   free test was waiting).
 * - Counselor: pending, not logged in, sent to the login page with
 *   "Your application is waiting for admin approval".
 */
require_once __DIR__ . '/includes/functions.php';

const ALLOWED_ROLES = ['student', 'counselor'];

$current = current_user();
if ($current !== null) {
    redirect(dashboard_for($current['role']));
}

$fullName  = '';
$email     = '';
$role      = (($_GET['role'] ?? '') === 'counselor') ? 'counselor' : 'student';
$errors    = [];
$formError = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $fullName = trim((string) preg_replace('/\s+/u', ' ', (string) ($_POST['full_name'] ?? '')));
    $email    = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');
    $role     = (string) ($_POST['role'] ?? '');

    // Same wording as main.js, so the message is the same with or without JavaScript.
    if (mb_strlen($fullName, 'UTF-8') < 3) {
        $errors['full_name'] = 'Enter your full name.';
    } elseif (mb_strlen($fullName, 'UTF-8') > 100) {
        $errors['full_name'] = 'Your name can be at most 100 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, 'UTF-8') > 190) {
        $errors['email'] = 'Enter a valid email address, like name@example.com.';
    }

    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    } elseif (strlen($password) > 72) {
        // bcrypt only uses the first 72 bytes, so longer passwords are refused.
        $errors['password'] = 'Password can be at most 72 characters.';
    }

    if ($confirm !== $password) {
        $errors['confirm_password'] = "Passwords don't match.";
    }

    if (!in_array($role, ALLOWED_ROLES, true)) {
        $formError = 'Choose Student or Counselor.';
        $role = 'student';
    }

    if (!isset($errors['email'])) {
        $stmt = $pdo->prepare('SELECT 1 FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetchColumn()) {
            $errors['email'] = 'An account with this email already exists. Log in instead.';
        }
    }

    if (!$errors && $formError === '') {
        $status = $role === 'student' ? 'active' : 'pending';
        try {
            $pdo->beginTransaction();

            $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?)')
                ->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT), $role, $status]);
            $userId = (int) $pdo->lastInsertId();

            $profileSql = $role === 'student'
                ? 'INSERT INTO student_profiles (user_id) VALUES (?)'
                : 'INSERT INTO counselor_profiles (user_id) VALUES (?)';
            $pdo->prepare($profileSql)->execute([$userId]);

            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            // Two people registering the same email at the same moment: the
            // UNIQUE key stops the second one (MySQL error 1062).
            if (($e->errorInfo[1] ?? null) === 1062) {
                $errors['email'] = 'An account with this email already exists. Log in instead.';
            } else {
                throw $e;
            }
        }

        if (!$errors) {
            if ($role === 'student') {
                login_user($userId);
                flash('success', 'Welcome to NextStep. Start with the career assessment to see which fields fit you.');
                redirect(student_landing_page($userId));
            }
            flash('warning', 'Your application is waiting for admin approval');
            redirect('login.php');
        }
    }
}

// Prints ' has-error' for a field with an error, so the field turns red.
function error_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' has-error' : '';
}
?>
<!--
  By:     Ziad El-Habashy
  Covers: FR-01, FR-05, NFR-01
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create an account | NextStep</title>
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
              <a href="login.php">Log in</a>
                    <a href="register.php" class="btn btn-primary btn-sm" style="color:#fff;margin-left:8px">Get started</a>
          </nav>
  </div>
</header>
<main class="auth">
  <div class="auth-side">
    <h2>Start with what you enjoy</h2>
    <p>Your account gives you the career assessment, counselor booking and online sessions.</p>
    <p>Counselor accounts are reviewed by our team before they appear in search.</p>
  </div>
  <div class="auth-form">
    <form method="post" action="register.php" data-validate="register" novalidate>
      <?= csrf_field() ?>
      <h1 style="font-size:2rem">Create an account</h1>
      <div class="alert alert-error" id="form-error"<?= $formError === '' ? ' hidden' : '' ?>><?= e($formError) ?></div>
      <div class="field">
        <span style="display:block;font-weight:600;margin-bottom:6px">I am joining as</span>
        <div class="role-choice">
          <label><input type="radio" name="role" value="student"<?= $role === 'student' ? ' checked' : '' ?>><strong>Student</strong><span class="muted small">Get career guidance</span></label>
          <label><input type="radio" name="role" value="counselor"<?= $role === 'counselor' ? ' checked' : '' ?>><strong>Counselor</strong><span class="muted small">Offer sessions</span></label>
        </div>
      </div>
        <div class="field<?= error_class($errors, 'full_name') ?>">
          <label for="full_name">Full name</label>
          <input type="text" id="full_name" name="full_name" autocomplete="name" value="<?= e($fullName) ?>" required>
          <div class="field-error"><?= e($errors['full_name'] ?? '') ?></div>
        </div>
        <div class="field<?= error_class($errors, 'email') ?>">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" autocomplete="email" value="<?= e($email) ?>" required>
          <div class="field-error"><?= e($errors['email'] ?? '') ?></div>
        </div>
        <div class="field<?= error_class($errors, 'password') ?>">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="new-password" value="" required>
          <div class="field-error"><?= e($errors['password'] ?? '') ?></div>
        </div>
        <div class="field<?= error_class($errors, 'confirm_password') ?>">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" value="" required>
          <div class="field-error"><?= e($errors['confirm_password'] ?? '') ?></div>
        </div>
      <button type="submit" class="btn btn-primary btn-block">Create account</button>
      <p class="muted small" style="margin-top:16px">Already have an account? <a href="login.php">Log in</a></p>
    </form>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
