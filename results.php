<!--
  By:     Yassin Elnaggar
  Covers: FR-15, FR-16 (UR-07)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Assessment results | NextStep</title>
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
              <a href="assessment.php" class="active">Assessment</a>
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
      <div>
        <p class="muted" style="margin:0">Your interest code</p>
        <h1 id="holland-code" style="font-size:3.5rem;letter-spacing:.06em">IEA</h1>
      </div>
      <a href="counselors.php" class="btn btn-primary">Discuss with a counselor</a>
    </div>
    <section class="panel">
      <h2>Your top three areas</h2>
      <p class="muted small">Each area is scored out of 25. The three highest scores make your interest code.</p>
      <ul class="career-list" id="top-categories"></ul>
    </section>
  </div>
</main>
<script>
  window.RESULT_TYPES = {
    R: { name: "Realistic", fields: ["Mechanical engineering", "Civil engineering", "Network technician", "Architecture technologist"] },
    I: { name: "Investigative", fields: ["Software engineering", "Data science", "Medical research", "Cybersecurity analysis"] },
    A: { name: "Artistic", fields: ["UI/UX design", "Graphic design", "Content creation", "Interior design"] },
    S: { name: "Social", fields: ["Teaching", "Human resources", "Psychology and counseling", "Nursing"] },
    E: { name: "Enterprising", fields: ["Marketing", "Sales management", "Entrepreneurship", "Product management"] },
    C: { name: "Conventional", fields: ["Accounting", "Financial analysis", "Data administration", "Quality assurance"] }
  };
</script>
<script src="assets/js/main.js"></script>
</body>
</html>
