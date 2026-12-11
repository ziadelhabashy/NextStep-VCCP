<!--
  By:     Yassin Elnaggar
  Covers: FR-09, FR-10, FR-29, FR-33 (UR-05, UR-11)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | NextStep</title>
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
              <a href="student-dashboard.php" class="active">Dashboard</a>
              <a href="assessment.php">Assessment</a>
              <a href="counselors.php">Counselors</a>
              <a href="bookings.php">My bookings</a>
              <a href="messages.php">Messages<span class="badge-count">1</span></a>
              <a href="resources.php">Resources</a>
              <a href="logout.php">Log out</a>
                </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <div class="page-head">
      <div><p class="muted" style="margin:0">Student</p><h1 data-user-name data-role="student">Yassin Elnaggar</h1></div>
      <a href="counselors.php" class="btn btn-primary">Book a session</a>
    </div>
    <div class="grid-3" style="margin-bottom:24px">
      <div class="panel stat"><strong>2</strong>Upcoming sessions</div>
      <div class="panel stat mustard"><strong data-holland-code>IEA</strong>Your interest code</div>
      <div class="panel stat ink"><strong>1</strong>Unread message</div>
    </div>
    <div class="grid-2">
      <div>
        <section class="panel">
          <div class="panel-head"><h2>Upcoming sessions</h2><a href="bookings.php">View all</a></div>
          <ul class="rows">
            <li><div><strong>Dr. Nour Hassan</strong><div class="meta"><span data-day-offset="2"></span>, 6:00 PM · Choosing between data science and software</div></div><span class="status status-confirmed">Confirmed</span></li>
            <li><div><strong>Omar Fathy</strong><div class="meta"><span data-day-offset="3"></span>, 2:00 PM · CV review</div></div><span class="status status-pending">Pending</span></li>
          </ul>
        </section>
        <section class="panel">
          <h2>Recommendations from your counselor</h2>
          <p><strong>Dr. Nour Hassan</strong> <span class="muted small"><span data-day-offset="-8"></span></span></p>
          <p>Build two small data projects this term and apply to summer internship programs that open in February. Focus on Python and SQL first.</p>
        </section>
      </div>
      <aside>
        <section class="panel">
          <h2>Latest assessment</h2>
          <p class="muted small">Taken on <span data-day-offset="-9"></span></p>
          <p>Your strongest areas are <strong>Investigative</strong>, <strong>Enterprising</strong> and <strong>Artistic</strong>.</p>
          <a href="results.php" class="btn btn-outline btn-sm">See full results</a>
          <a href="assessment.php" class="btn btn-ghost btn-sm">Retake</a>
        </section>
        <section class="panel">
          <h2>Your profile</h2>
          <p class="muted small">Counselors see this before your session.</p>
          <form data-demo-message="Profile saved.">
            <div class="field"><label for="field">Field of study</label><input id="field" value="Computer Science"></div>
            <div class="field"><label for="level">Education level</label><select id="level"><option>Undergraduate</option><option>Graduate</option><option>Postgraduate</option><option>Job seeker</option></select></div>
            <div class="field"><label for="skills">Skills</label><input id="skills" value="Python, SQL, public speaking"></div>
            <div class="field"><label for="cv">CV (PDF, max 5 MB)</label><input type="file" id="cv" accept="application/pdf"></div>
            <button class="btn btn-primary btn-sm">Save profile</button>
          </form>
        </section>
      </aside>
    </div>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
