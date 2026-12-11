<!--
  By:     Marwan Farag
  Covers: FR-40, FR-41 (UR-14)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Career resources | NextStep</title>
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
              <a href="bookings.php">My bookings</a>
              <a href="messages.php">Messages<span class="badge-count">1</span></a>
              <a href="resources.php" class="active">Resources</a>
              <a href="logout.php">Log out</a>
                </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <div class="page-head"><h1>Career resources</h1></div>
    <div class="filters" style="grid-template-columns:2fr 1fr">
      <div class="field"><label for="resource-search">Search</label><input id="resource-search" type="search" placeholder="e.g. CV, interview"></div>
      <div class="field"><label for="resource-category">Category</label>
        <select id="resource-category"><option value="">All categories</option>
          <option>Guide</option><option>Interview tips</option><option>Article</option>        </select></div>
    </div>
          <section class="panel resource-group" data-category="Guide">
        <h2>Guide</h2>
                  <details class="resource">
            <summary><strong>How to write your first CV</strong></summary>
            <p>Keep it to one page, lead with projects, and tailor it to each role you apply for.</p>
          </details>
                  <details class="resource">
            <summary><strong>Building a portfolio as a student</strong></summary>
            <p>Pick three projects you can explain end to end. For each, show the problem, what you did, and the result.</p>
          </details>
              </section>
          <section class="panel resource-group" data-category="Interview tips">
        <h2>Interview tips</h2>
                  <details class="resource">
            <summary><strong>10 questions to expect in a tech interview</strong></summary>
            <p>Prepare a short story for each project on your CV, and practise explaining one technical decision you would make differently.</p>
          </details>
                  <details class="resource">
            <summary><strong>Answering &quot;Tell me about yourself&quot;</strong></summary>
            <p>Use present, past, future: what you do now, what led you here, and why this role is the next step.</p>
          </details>
              </section>
          <section class="panel resource-group" data-category="Article">
        <h2>Article</h2>
                  <details class="resource">
            <summary><strong>What does a data analyst do all day?</strong></summary>
            <p>Most of the work is cleaning data, building reports and explaining findings to people who are not analysts.</p>
          </details>
              </section>
        <p id="no-resources" class="muted" hidden>No resources match your search.</p>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
