<?php
// login.php - login page (Ziad)

require_once __DIR__ . '/includes/functions.php';

$current = current_user();
// someone who is already logged in goes to their dashboard
if ($current !== null) {
    redirect(dashboard_for($current['role']));
}

// values shown again in the form after an error
$email = '';
$formError = '';
$fieldErrors = [];

// the form was sent
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    // read the form (emails are saved in lower case)
    $email    = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
    $password = (string) ($_POST['password'] ?? '');

    // check the fields are filled correctly
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors['email'] = 'Enter a valid email address, like name@example.com.';
    }
    if ($password === '') {
        $fieldErrors['password'] = 'Enter your password.';
    }

    if (!$fieldErrors) {
        // find the user by email
        $stmt = $pdo->prepare('SELECT id, password_hash, role, status FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Same message for a wrong email and a wrong password, so nobody can
        // find out which emails have an account.
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $formError = 'Email or password is not correct';
        } elseif ($user['status'] === 'pending') {
            $formError = 'Your counselor account is waiting for approval';
        } elseif ($user['status'] === 'inactive') {
            $formError = 'This account has been deactivated';
        } else {
            $userId = (int) $user['id'];

            // password is right and account is active: log in and go to the dashboard
            login_user($userId);
            redirect($user['role'] === 'student' ? student_landing_page($userId) : dashboard_for($user['role']));
        }
    }
}

$flashes = take_flashes();

$pageTitle = 'Log in';
$mainClass = 'auth';
$showFlashes = false; // this page shows them inside the form
$showSiteFooter = false;
require __DIR__ . '/includes/header.php';
?>
  <div class="auth-side">
    <h2>Welcome back</h2>
    <p>Log in to see your upcoming sessions, assessment results and recommendations.</p>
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
<?php require __DIR__ . '/includes/footer.php'; ?>
