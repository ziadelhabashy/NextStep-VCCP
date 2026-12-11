<!--
  By:     Khaled Mohamed
  Covers: FR-22, FR-24, FR-25 (UR-08, UR-09)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dr. Nour Hassan | NextStep</title>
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
              <a href="counselors.php" class="active">Counselors</a>
              <a href="bookings.php">My bookings</a>
              <a href="messages.php">Messages<span class="badge-count">1</span></a>
              <a href="resources.php">Resources</a>
              <a href="logout.php">Log out</a>
                </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <p><a href="counselors.php">Back to counselors</a></p>
    <div class="grid-2">
      <div>
        <section class="panel" style="display:flex;gap:20px;align-items:center;flex-wrap:wrap">
          <div class="avatar lg">NH</div>
          <div>
            <h1 style="font-size:2rem;margin:0">Dr. Nour Hassan</h1>
            <p class="muted" style="margin:4px 0">Career counselor · 9 years of experience</p>
            <div><span class="stars">★★★★★</span> 4.9 (42 reviews)</div>
            <div class="chips"><span class="chip">Software</span><span class="chip">Data science</span><span class="chip">Graduate studies</span></div>
          </div>
        </section>
        <section class="panel">
          <h2>About</h2>
          <p>I help computer science and engineering students choose a direction, plan internships and prepare for graduate applications. I worked as a data analyst before moving into career counseling.</p>
          <p class="muted small">PhD in Educational Psychology · Certified Career Development Facilitator</p>
        </section>
        <section class="panel">
          <h2>Reviews</h2>
          <ul class="rows">
                          <li><div><span class="stars">★★★★★</span> <strong>Ahmed K.</strong><p class="small" style="margin:4px 0 0">She looked at my assessment before the call and went straight to the useful questions.</p></div></li>
                          <li><div><span class="stars">★★★★★</span> <strong>Laila S.</strong><p class="small" style="margin:4px 0 0">Clear plan for my internship applications. The written notes after the session helped a lot.</p></div></li>
                      </ul>
        </section>
      </div>
      <aside>
        <form class="panel" id="booking-form" style="position:sticky;top:88px">
          <h2>Book a session</h2>
          <div class="alert alert-success" id="booking-success" hidden>Request sent. You'll see it in <a href="bookings.php">My bookings</a> once the counselor confirms.</div>
          <div id="slot-picker">
                          <div class="slot-day"><h3 data-day-offset="2"></h3><div class="slots">
                                  <button type="button" class="slot" data-day-offset="2" disabled title="Already booked">4:00 PM</button>
                                  <button type="button" class="slot" data-day-offset="2">6:00 PM</button>
                                  <button type="button" class="slot" data-day-offset="2">7:00 PM</button>
                              </div></div>
                          <div class="slot-day"><h3 data-day-offset="4"></h3><div class="slots">
                                  <button type="button" class="slot" data-day-offset="4">5:00 PM</button>
                                  <button type="button" class="slot" data-day-offset="4" disabled title="Already booked">6:00 PM</button>
                              </div></div>
                          <div class="slot-day"><h3 data-day-offset="6"></h3><div class="slots">
                                  <button type="button" class="slot" data-day-offset="6">11:00 AM</button>
                                  <button type="button" class="slot" data-day-offset="6">1:00 PM</button>
                              </div></div>
                      </div>
          <div class="field">
            <label for="topic">What would you like to discuss?</label>
            <textarea id="topic" rows="3" placeholder="e.g. Choosing between data science and software engineering"></textarea>
          </div>
          <p class="small">Selected time: <strong id="chosen-slot">None</strong></p>
          <button type="submit" class="btn btn-primary btn-block" id="book-btn" disabled>Request booking</button>
          <p class="muted small" style="margin-top:10px">Sessions are 45 minutes, held online. You can cancel up to 24 hours before.</p>
        </form>
      </aside>
    </div>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
