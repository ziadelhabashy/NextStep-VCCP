<!--
  By:     Ziad El-Habashy
  Covers: FR-01, FR-02, FR-08 (UR-02)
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
    <form data-validate="register" novalidate>
      <h1 style="font-size:2rem">Create an account</h1>
      <div class="field">
        <span style="display:block;font-weight:600;margin-bottom:6px">I am joining as</span>
        <div class="role-choice">
          <label><input type="radio" name="role" value="student" checked><strong>Student</strong><span class="muted small">Get career guidance</span></label>
          <label><input type="radio" name="role" value="counselor" ><strong>Counselor</strong><span class="muted small">Offer sessions</span></label>
        </div>
      </div>
              <div class="field">
          <label for="full_name">Full name</label>
          <input type="text" id="full_name" name="full_name" autocomplete="name" value="" required>
          <div class="field-error"></div>
        </div>
              <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" autocomplete="email" value="" required>
          <div class="field-error"></div>
        </div>
              <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="new-password" value="" required>
          <div class="field-error"></div>
        </div>
              <div class="field">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" value="" required>
          <div class="field-error"></div>
        </div>
            <button type="submit" class="btn btn-primary btn-block">Create account</button>
      <p class="muted small" style="margin-top:16px">Already have an account? <a href="login.php">Log in</a></p>
    </form>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
