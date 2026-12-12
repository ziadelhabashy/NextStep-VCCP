<!--
  By:     Khaled Mohamed
  Covers: FR-11, FR-18, FR-23, FR-26, FR-32, FR-34 (UR-15 to UR-19)
-->

<?php
$pageTitle = 'Counselor dashboard';
require __DIR__ . '/includes/header.php';
?>
  <div class="wrap">
    <div class="page-head"><div><p class="muted" style="margin:0">Counselor</p><h1 data-user-name data-role="counselor">Dr. Nour Hassan</h1></div></div>
    <div class="grid-3" style="margin-bottom:24px">
      <div class="panel stat mustard"><strong>2</strong>Requests waiting</div>
      <div class="panel stat"><strong>3</strong>Sessions in the next 7 days</div>
      <div class="panel stat ink"><strong>4.9</strong>Average rating</div>
    </div>
    <div class="grid-2">
      <div>
        <section class="panel">
          <h2>Booking requests</h2>
          <ul class="rows">
            <li>
              <div><strong>Khaled Mohamed</strong> <span class="status status-pending">Pending</span>
                <div class="meta"><span data-day-offset="4"></span>, 5:00 PM · Interest code ISE · "Is a master's degree worth it?"</div></div>
              <div class="row-actions"><button class="btn btn-primary btn-sm" data-action="accept">Accept</button><button class="btn btn-danger btn-sm" data-action="decline">Decline</button></div>
            </li>
            <li>
              <div><strong>Youssef Wael</strong> <span class="status status-pending">Pending</span>
                <div class="meta"><span data-day-offset="6"></span>, 11:00 AM · Interest code EAS · "Marketing or product?"</div></div>
              <div class="row-actions"><button class="btn btn-primary btn-sm" data-action="accept">Accept</button><button class="btn btn-danger btn-sm" data-action="decline">Decline</button></div>
            </li>
          </ul>
        </section>
        <section class="panel">
          <h2>Upcoming sessions</h2>
          <ul class="rows">
            <li>
              <div><strong>Yassin Elnaggar</strong><div class="meta"><span data-day-offset="2"></span>, 6:00 PM · Choosing between data science and software</div></div>
              <div class="row-actions"><a href="#" class="btn btn-ghost btn-sm" onclick="toast('Interest code IEA: Investigative, Enterprising, Artistic'); return false;">Assessment</a><button class="btn btn-primary btn-sm" disabled title="Opens 10 minutes before">Join</button></div>
            </li>
          </ul>
        </section>
        <section class="panel">
          <h2>Write session notes</h2>
          <form data-demo-message="Notes saved. The session is marked completed and the student can see your recommendations." data-demo-reset>
            <div class="field"><label for="session">Session</label><select id="session"><option>Marwan Farag · yesterday, 4:00 PM</option></select></div>
            <div class="field"><label for="notes">Private notes</label><textarea id="notes" rows="3"></textarea></div>
            <div class="field"><label for="recs">Recommendations for the student</label><textarea id="recs" rows="3" required></textarea></div>
            <button class="btn btn-primary btn-sm">Save notes and complete session</button>
          </form>
        </section>
      </div>
      <aside>
        <section class="panel" id="availability">
          <h2>Your availability</h2>
          <form id="slot-form">
            <div class="field"><label for="slot-date">Date</label><input type="date" id="slot-date" data-min-today required></div>
            <div class="field"><label for="slot-time">Start time</label><input type="time" id="slot-time" required></div>
            <button class="btn btn-outline btn-sm">Add slot</button>
          </form>
          <ul class="rows" id="slot-list" style="margin-top:12px">
            <li><span><span data-day-offset="2"></span>, 6:00 PM</span><span class="status status-confirmed">Booked</span></li>
            <li><span><span data-day-offset="2"></span>, 7:00 PM</span><button class="btn btn-ghost btn-sm" data-remove>Remove</button></li>
            <li><span><span data-day-offset="6"></span>, 1:00 PM</span><button class="btn btn-ghost btn-sm" data-remove>Remove</button></li>
          </ul>
        </section>
        <section class="panel">
          <h2>Your profile</h2>
          <form data-demo-message="Profile saved.">
            <div class="field"><label for="title">Title</label><input id="title" value="Career counselor"></div>
            <div class="field"><label for="spec">Specialties (comma separated)</label><input id="spec" value="Software, Data science, Graduate studies"></div>
            <div class="field"><label for="years">Years of experience</label><input type="number" id="years" value="9"></div>
            <div class="field"><label for="quals">Qualifications</label><input id="quals" value="PhD in Educational Psychology"></div>
            <div class="field"><label for="bio">Bio</label><textarea id="bio" rows="4">I help computer science and engineering students choose a direction, plan internships and prepare for graduate applications. I worked as a data analyst before moving into career counseling.</textarea></div>
            <button class="btn btn-primary btn-sm">Save profile</button>
          </form>
        </section>
      </aside>
    </div>
  </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
