<!--
  By:     Youssef Wael
  Covers: FR-19, FR-20, FR-21 (UR-08)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Find a counselor | NextStep</title>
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
    <div class="page-head"><h1>Find a counselor</h1></div>
    <div class="filters">
      <div class="field"><label for="search">Search</label><input id="search" type="search" placeholder="Name or topic, e.g. CV review"></div>
      <div class="field"><label for="specialty">Specialty</label>
        <select id="specialty"><option value="">All specialties</option>
          <option>Business</option><option>CV review</option><option>Career anxiety</option><option>Career change</option><option>Choosing a major</option><option>Data science</option><option>Engineering</option><option>Freelancing</option><option>Graduate studies</option><option>Interview prep</option><option>Leadership</option><option>Portfolio review</option><option>Psychology</option><option>Software</option><option>UI/UX</option>        </select></div>
      <div class="field"><label for="rating">Minimum rating</label>
        <select id="rating">
          <option value="0">Any rating</option>
          <option value="1">1 star and up</option>
          <option value="2">2 stars and up</option>
          <option value="3">3 stars and up</option>
          <option value="4">4 stars and up</option>
          <option value="4.5">4.5 stars and up</option>
          <option value="5">5 stars</option>
        </select></div>
    </div>
    <section class="panel" id="counselor-list">
              <article class="counselor" data-specialty="Software|Data science|Graduate studies" data-rating="4.9">
          <div class="avatar">NH</div>
          <div>
            <h3 style="margin:0">Dr. Nour Hassan</h3>
            <div class="muted small">Career counselor · 9 years</div>
            <div class="small"><span class="stars">★★★★★</span> 4.9 (42 reviews)</div>
            <div class="chips"><span class="chip">Software</span><span class="chip">Data science</span><span class="chip">Graduate studies</span></div>
          </div>
          <a href="counselor.php?id=3" class="btn btn-outline btn-sm">View and book</a>
        </article>
              <article class="counselor" data-specialty="CV review|Interview prep|Business" data-rating="4.6">
          <div class="avatar">OF</div>
          <div>
            <h3 style="margin:0">Omar Fathy</h3>
            <div class="muted small">HR manager and CV coach · 7 years</div>
            <div class="small"><span class="stars">★★★★★</span> 4.6 (31 reviews)</div>
            <div class="chips"><span class="chip">CV review</span><span class="chip">Interview prep</span><span class="chip">Business</span></div>
          </div>
          <a href="counselor.php?id=4" class="btn btn-outline btn-sm">View and book</a>
        </article>
              <article class="counselor" data-specialty="UI/UX|Portfolio review|Freelancing" data-rating="4.8">
          <div class="avatar">SM</div>
          <div>
            <h3 style="margin:0">Salma Mostafa</h3>
            <div class="muted small">Design lead · 6 years</div>
            <div class="small"><span class="stars">★★★★★</span> 4.8 (19 reviews)</div>
            <div class="chips"><span class="chip">UI/UX</span><span class="chip">Portfolio review</span><span class="chip">Freelancing</span></div>
          </div>
          <a href="counselor.php?id=5" class="btn btn-outline btn-sm">View and book</a>
        </article>
              <article class="counselor" data-specialty="Engineering|Career change|Leadership" data-rating="4.3">
          <div class="avatar">KA</div>
          <div>
            <h3 style="margin:0">Karim Adel</h3>
            <div class="muted small">Engineering manager · 12 years</div>
            <div class="small"><span class="stars">★★★★☆</span> 4.3 (27 reviews)</div>
            <div class="chips"><span class="chip">Engineering</span><span class="chip">Career change</span><span class="chip">Leadership</span></div>
          </div>
          <a href="counselor.php?id=6" class="btn btn-outline btn-sm">View and book</a>
        </article>
              <article class="counselor" data-specialty="Choosing a major|Career anxiety|Psychology" data-rating="4.7">
          <div class="avatar">MR</div>
          <div>
            <h3 style="margin:0">Mariam Refaat</h3>
            <div class="muted small">Psychologist and career coach · 8 years</div>
            <div class="small"><span class="stars">★★★★★</span> 4.7 (36 reviews)</div>
            <div class="chips"><span class="chip">Choosing a major</span><span class="chip">Career anxiety</span><span class="chip">Psychology</span></div>
          </div>
          <a href="counselor.php?id=7" class="btn btn-outline btn-sm">View and book</a>
        </article>
            <p id="no-results" class="muted" hidden>No counselors match these filters. Try a different specialty or a lower rating.</p>
    </section>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
