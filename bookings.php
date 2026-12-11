<!--
  By:     Youssef Wael
  Covers: FR-27, FR-28, FR-29, FR-31, FR-33, FR-37 (UR-09, UR-10, UR-11, UR-13)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My bookings | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="student-dashboard.php" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
              <a href="student-dashboard.php">Dashboard</a>
              <a href="assessment.php">Assessment</a>
              <a href="counselors.php">Counselors</a>
              <a href="bookings.php" class="active">My bookings</a>
              <a href="messages.php">Messages<span class="badge-count">1</span></a>
              <a href="resources.php">Resources</a>
              <a href="logout.php">Log out</a>
                </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <div class="page-head"><h1>My bookings</h1><a href="counselors.php" class="btn btn-primary">Book a session</a></div>
    <section class="panel" data-tabs>
      <div class="tabs">
        <button class="active" data-tab="upcoming">Upcoming (2)</button>
        <button data-tab="past">Past (2)</button>
      </div>
      <div class="tab-panel" id="upcoming">
        <ul class="rows">
          <li>
            <div><strong>Dr. Nour Hassan</strong> <span class="status status-confirmed">Confirmed</span>
              <div class="meta"><span data-day-offset="2"></span>, 6:00 PM · Choosing between data science and software</div></div>
            <div class="row-actions">
              <button class="btn btn-primary btn-sm" disabled title="Opens 10 minutes before the session">Join session</button>
              <button class="btn btn-danger btn-sm" data-action="cancel">Cancel</button>
            </div>
          </li>
          <li>
            <div><strong>Omar Fathy</strong> <span class="status status-pending">Pending</span>
              <div class="meta"><span data-day-offset="3"></span>, 2:00 PM · CV review</div></div>
            <div class="row-actions"><button class="btn btn-danger btn-sm" data-action="cancel">Cancel</button></div>
          </li>
        </ul>
        <p class="muted small">Join session opens 10 minutes before the start. You can cancel up to 24 hours before.</p>
      </div>
      <div class="tab-panel" id="past" hidden>
        <ul class="rows">
          <li style="display:block">
            <div><strong>Dr. Nour Hassan</strong> <span class="status status-completed">Completed</span>
              <div class="meta"><span data-day-offset="-8"></span>, 6:00 PM · First career consultation</div></div>
            <p class="small" style="margin:10px 0 0"><strong>Recommendations:</strong> Build two small data projects this term and apply to summer internship programs that open in February. Focus on Python and SQL first.</p>
            <form data-demo-message="Thanks, your review was posted." data-demo-replace="You reviewed this session." style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;align-items:end">
              <div class="field" style="margin:0"><label for="rating">Rating</label>
                <select id="rating"><option>5 stars</option><option>4 stars</option><option>3 stars</option><option>2 stars</option><option>1 star</option></select></div>
              <div class="field" style="margin:0;flex:1;min-width:200px"><label for="comment">Review</label><input id="comment" placeholder="What helped most?"></div>
              <button class="btn btn-outline btn-sm">Post review</button>
            </form>
          </li>
          <li>
            <div><strong>Salma Mostafa</strong> <span class="status status-declined">Declined</span>
              <div class="meta"><span data-day-offset="-15"></span>, 3:00 PM · Portfolio review</div></div>
          </li>
        </ul>
      </div>
    </section>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
