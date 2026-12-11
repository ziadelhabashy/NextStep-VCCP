<!--
  By:     Marwan Farag
  Covers: FR-44 to FR-49 (UR-21 to UR-24)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin dashboard | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="admin-dashboard.php" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
              <a href="admin-dashboard.php" class="active">Dashboard</a>
              <a href="admin-dashboard.php#users">Users</a>
              <a href="logout.php">Log out</a>
                </nav>
  </div>
</header>
<main class="page">
  <div class="wrap">
    <div class="page-head"><h1>Admin dashboard</h1></div>
    <div class="grid-3" style="margin-bottom:24px">
      <div class="panel stat"><strong>248</strong>Students</div>
      <div class="panel stat mustard"><strong>17</strong>Counselors (2 pending)</div>
      <div class="panel stat ink"><strong>96</strong>Bookings this month · avg rating 4.7</div>
    </div>
    <section class="panel">
      <h2>Counselors waiting for approval</h2>
      <ul class="rows">
        <li>
          <div><strong>Hana Samir</strong> <span class="status status-pending">Pending</span><div class="meta">hana@nextstep.test · Recruitment specialist · 5 years · Applied <span data-day-offset="-2"></span></div></div>
          <div class="row-actions"><button class="btn btn-primary btn-sm" data-action="approve">Approve</button><button class="btn btn-danger btn-sm" data-action="reject">Reject</button></div>
        </li>
        <li>
          <div><strong>Tarek Ibrahim</strong> <span class="status status-pending">Pending</span><div class="meta">tarek@nextstep.test · Software architect · 14 years · Applied <span data-day-offset="-1"></span></div></div>
          <div class="row-actions"><button class="btn btn-primary btn-sm" data-action="approve">Approve</button><button class="btn btn-danger btn-sm" data-action="reject">Reject</button></div>
        </li>
      </ul>
    </section>
    <section class="panel" id="users" data-tabs>
      <div class="tabs">
        <button class="active" data-tab="tab-users">Users</button>
        <button data-tab="tab-questions">Assessment questions</button>
        <button data-tab="tab-resources">Resources</button>
        <button data-tab="tab-reviews">Reviews</button>
      </div>
      <div class="tab-panel" id="tab-users">
        <div class="table-wrap"><table>
          <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
          <tbody>
                          <tr><td>Yassin Elnaggar</td><td>yassin@nextstep.test</td><td>Student</td><td><span class="status status-confirmed">Active</span></td><td><button class="btn btn-danger btn-sm" data-action="deactivate">Deactivate</button></td></tr>
                          <tr><td>Khaled Mohamed</td><td>khaled@nextstep.test</td><td>Student</td><td><span class="status status-confirmed">Active</span></td><td><button class="btn btn-danger btn-sm" data-action="deactivate">Deactivate</button></td></tr>
                          <tr><td>Dr. Nour Hassan</td><td>nour@nextstep.test</td><td>Counselor</td><td><span class="status status-confirmed">Active</span></td><td><button class="btn btn-danger btn-sm" data-action="deactivate">Deactivate</button></td></tr>
                          <tr><td>Omar Fathy</td><td>omar@nextstep.test</td><td>Counselor</td><td><span class="status status-confirmed">Active</span></td><td><button class="btn btn-danger btn-sm" data-action="deactivate">Deactivate</button></td></tr>
                          <tr><td>Salma Mostafa</td><td>salma@nextstep.test</td><td>Counselor</td><td><span class="status status-confirmed">Active</span></td><td><button class="btn btn-danger btn-sm" data-action="deactivate">Deactivate</button></td></tr>
                      </tbody>
        </table></div>
      </div>
      <div class="tab-panel" id="tab-questions" hidden>
        <form id="question-form" style="display:grid;grid-template-columns:1fr 180px auto;gap:12px;align-items:end;margin-bottom:16px">
          <div class="field" style="margin:0"><label for="qtext">New question</label><input id="qtext" required></div>
          <div class="field" style="margin:0"><label for="qcat">Category</label><select id="qcat"><option>Realistic</option><option>Investigative</option><option>Artistic</option><option>Social</option><option>Enterprising</option><option>Conventional</option></select></div>
          <button class="btn btn-outline">Add question</button>
        </form>
        <div class="table-wrap"><table>
          <thead><tr><th>Question</th><th>Category</th><th>Status</th><th></th></tr></thead>
          <tbody id="question-rows">
                          <tr><td>I enjoy fixing or assembling things with my hands.</td><td>Realistic</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I like working with tools, machines or equipment.</td><td>Realistic</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I would rather work outdoors than in an office.</td><td>Realistic</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I enjoy building physical models or prototypes.</td><td>Realistic</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I like tasks with clear, practical results I can see.</td><td>Realistic</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I enjoy solving complex problems or puzzles.</td><td>Investigative</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I like understanding how and why things work.</td><td>Investigative</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I enjoy reading about science or technology.</td><td>Investigative</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I like analysing data to find patterns.</td><td>Investigative</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                          <tr><td>I enjoy doing research before making a decision.</td><td>Investigative</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td></tr>
                      </tbody>
        </table></div>
      </div>
      <div class="tab-panel" id="tab-resources" hidden>
        <form data-demo-message="Resource published." data-demo-reset style="margin-bottom:16px">
          <div class="grid-2" style="grid-template-columns:2fr 1fr;gap:12px">
            <div class="field"><label for="rtitle">Title</label><input id="rtitle" required></div>
            <div class="field"><label for="rcat">Category</label><select id="rcat"><option>Guide</option><option>Interview tips</option><option>Article</option></select></div>
          </div>
          <div class="field"><label for="rcontent">Content</label><textarea id="rcontent" rows="3" required></textarea></div>
          <button class="btn btn-outline btn-sm">Publish resource</button>
        </form>
        <ul class="rows">
                      <li><div><strong>How to write your first CV</strong><div class="meta">Guide</div></div><button class="btn btn-danger btn-sm" data-remove>Delete</button></li>
                      <li><div><strong>Building a portfolio as a student</strong><div class="meta">Guide</div></div><button class="btn btn-danger btn-sm" data-remove>Delete</button></li>
                      <li><div><strong>10 questions to expect in a tech interview</strong><div class="meta">Interview tips</div></div><button class="btn btn-danger btn-sm" data-remove>Delete</button></li>
                      <li><div><strong>Answering &quot;Tell me about yourself&quot;</strong><div class="meta">Interview tips</div></div><button class="btn btn-danger btn-sm" data-remove>Delete</button></li>
                      <li><div><strong>What does a data analyst do all day?</strong><div class="meta">Article</div></div><button class="btn btn-danger btn-sm" data-remove>Delete</button></li>
                  </ul>
      </div>
      <div class="tab-panel" id="tab-reviews" hidden>
        <ul class="rows">
                      <li><div><span class="stars">★★★★★</span> for <strong>Dr. Nour Hassan</strong> by Ahmed K.<p class="small" style="margin:4px 0 0">She looked at my assessment before the call and went straight to the useful questions.</p></div><button class="btn btn-danger btn-sm" data-remove>Remove</button></li>
                      <li><div><span class="stars">★★★★★</span> for <strong>Dr. Nour Hassan</strong> by Laila S.<p class="small" style="margin:4px 0 0">Clear plan for my internship applications. The written notes after the session helped a lot.</p></div><button class="btn btn-danger btn-sm" data-remove>Remove</button></li>
                  </ul>
      </div>
    </section>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
