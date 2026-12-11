<!--
  By:     Ziad El-Habashy
  Covers: FR-07 (UR-03)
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
    <p>Enter the email you signed up with and we'll send you a link to choose a new password. The link works for 30 minutes.</p>
  </div>
  <div class="auth-form">
    <form data-validate="reset" novalidate>
      <h1 style="font-size:2rem">Reset your password</h1>
      <div class="alert alert-success" id="reset-sent" hidden></div>
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="" autocomplete="email" required>
        <div class="field-error">Enter a valid email address, like name@example.com.</div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Send reset link</button>
      <p class="muted small" style="margin-top:16px"><a href="login.php">Back to log in</a></p>
    </form>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
