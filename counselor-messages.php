<!--
  By:     Youssef Wael
  Covers: FR-35, FR-36 (UR-20)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Messages | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="counselor-dashboard.php" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
              <a href="counselor-dashboard.php">Dashboard</a>
              <a href="counselor-dashboard.php#availability">Availability</a>
              <a href="counselor-messages.php" class="active">Messages<span class="badge-count">1</span></a>
              <a href="counselor-resources.php">Resources</a>
              <a href="logout.php">Log out</a>
                </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <div class="page-head"><h1>Messages</h1></div>
    <div class="chat">
      <nav class="panel chat-list">
                  <a href="counselor-messages.php" class="chat-contact active">
            <span class="avatar">YE</span>
            <span><strong>Yassin Elnaggar</strong><span class="muted small" style="display:block"><span data-day-offset="0"></span>, 6:57 AM</span></span>
          </a>
                  <a href="counselor-messages.php" class="chat-contact">
            <span class="avatar">KM</span>
            <span><strong>Khaled Mohamed</strong><span class="muted small" style="display:block">No messages yet</span></span>
          </a>
              </nav>
      <section class="panel chat-thread">
        <h2 style="margin-bottom:16px">Yassin Elnaggar</h2>
        <div class="bubbles" id="bubbles">
                      <div class="bubble">Hi Dr. Nour, thanks for the session last week. I started the first data project you suggested.<span class="bubble-time"><span data-day-offset="-3"></span>, 11:57 AM</span></div>
                      <div class="bubble mine">Great to hear! Share the GitHub link when you have a first version and we can look at it in our next session.<span class="bubble-time"><span data-day-offset="-2"></span>, 11:57 AM</span></div>
                      <div class="bubble">Will do. Should I use a public dataset or scrape my own?<span class="bubble-time"><span data-day-offset="-1"></span>, 11:57 AM</span></div>
                      <div class="bubble mine">Start with a public dataset from Kaggle so you can focus on the analysis. Scraping can come later.<span class="bubble-time"><span data-day-offset="0"></span>, 6:57 AM</span></div>
                  </div>
        <form class="chat-form" id="chat-form">
          <label for="body" class="sr-only">Message</label>
          <textarea id="body" rows="2" required placeholder="Write a message"></textarea>
          <button class="btn btn-primary">Send</button>
        </form>
      </section>
    </div>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
