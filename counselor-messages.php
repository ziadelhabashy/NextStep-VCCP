<!--
  By:     Youssef Wael
  Covers: FR-35, FR-36 (UR-20)
-->

<?php
$pageTitle = 'Messages';
require __DIR__ . '/includes/header.php';
?>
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
<?php require __DIR__ . '/includes/footer.php'; ?>
