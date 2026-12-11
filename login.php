<!--
  By:     Ziad El-Habashy
  Covers: FR-03, FR-04, FR-08 (UR-03, UR-04)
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
    <form data-validate="login" novalidate>
      <h1 style="font-size:2rem">Log in</h1>
      <div class="alert alert-warning" id="pending-note" hidden>Your counselor account was created. You can log in once an admin approves it.</div>
      <div class="alert alert-error" id="form-error" hidden></div>
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="" autocomplete="email" required>
        <div class="field-error"></div>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
        <div class="field-error"></div>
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
