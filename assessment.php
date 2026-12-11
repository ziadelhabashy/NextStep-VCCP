<!--
  By:     Yassin Elnaggar
  Covers: FR-13, FR-14, FR-15 (UR-06)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Career assessment | NextStep</title>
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
  <div class="wrap" style="max-width:820px">
    <div class="page-head">
      <div>
        <h1>Career interest assessment</h1>
        <p class="muted" style="margin:6px 0 0">30 questions, about 10 minutes. There are no right answers; choose what fits you best.</p>
      </div>
    </div>
    <form id="assessment-form" class="panel" action="results.php" novalidate>
      <div style="position:sticky;top:64px;background:var(--surface);padding-top:8px;z-index:5">
        <span id="answered-count" class="muted small"></span>
        <div class="progress"><div></div></div>
      </div>
              <fieldset class="question" data-cat="R" style="border:0">
          <legend class="sr-only">Question 1</legend>
          <p>1. I enjoy fixing or assembling things with my hands.</p>
          <div class="likert">
                          <label><input type="radio" name="q0" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q0" value="2">Disagree</label>
                          <label><input type="radio" name="q0" value="3">Not sure</label>
                          <label><input type="radio" name="q0" value="4">Agree</label>
                          <label><input type="radio" name="q0" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="R" style="border:0">
          <legend class="sr-only">Question 2</legend>
          <p>2. I like working with tools, machines or equipment.</p>
          <div class="likert">
                          <label><input type="radio" name="q1" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q1" value="2">Disagree</label>
                          <label><input type="radio" name="q1" value="3">Not sure</label>
                          <label><input type="radio" name="q1" value="4">Agree</label>
                          <label><input type="radio" name="q1" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="R" style="border:0">
          <legend class="sr-only">Question 3</legend>
          <p>3. I would rather work outdoors than in an office.</p>
          <div class="likert">
                          <label><input type="radio" name="q2" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q2" value="2">Disagree</label>
                          <label><input type="radio" name="q2" value="3">Not sure</label>
                          <label><input type="radio" name="q2" value="4">Agree</label>
                          <label><input type="radio" name="q2" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="R" style="border:0">
          <legend class="sr-only">Question 4</legend>
          <p>4. I enjoy building physical models or prototypes.</p>
          <div class="likert">
                          <label><input type="radio" name="q3" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q3" value="2">Disagree</label>
                          <label><input type="radio" name="q3" value="3">Not sure</label>
                          <label><input type="radio" name="q3" value="4">Agree</label>
                          <label><input type="radio" name="q3" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="R" style="border:0">
          <legend class="sr-only">Question 5</legend>
          <p>5. I like tasks with clear, practical results I can see.</p>
          <div class="likert">
                          <label><input type="radio" name="q4" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q4" value="2">Disagree</label>
                          <label><input type="radio" name="q4" value="3">Not sure</label>
                          <label><input type="radio" name="q4" value="4">Agree</label>
                          <label><input type="radio" name="q4" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="I" style="border:0">
          <legend class="sr-only">Question 6</legend>
          <p>6. I enjoy solving complex problems or puzzles.</p>
          <div class="likert">
                          <label><input type="radio" name="q5" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q5" value="2">Disagree</label>
                          <label><input type="radio" name="q5" value="3">Not sure</label>
                          <label><input type="radio" name="q5" value="4">Agree</label>
                          <label><input type="radio" name="q5" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="I" style="border:0">
          <legend class="sr-only">Question 7</legend>
          <p>7. I like understanding how and why things work.</p>
          <div class="likert">
                          <label><input type="radio" name="q6" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q6" value="2">Disagree</label>
                          <label><input type="radio" name="q6" value="3">Not sure</label>
                          <label><input type="radio" name="q6" value="4">Agree</label>
                          <label><input type="radio" name="q6" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="I" style="border:0">
          <legend class="sr-only">Question 8</legend>
          <p>8. I enjoy reading about science or technology.</p>
          <div class="likert">
                          <label><input type="radio" name="q7" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q7" value="2">Disagree</label>
                          <label><input type="radio" name="q7" value="3">Not sure</label>
                          <label><input type="radio" name="q7" value="4">Agree</label>
                          <label><input type="radio" name="q7" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="I" style="border:0">
          <legend class="sr-only">Question 9</legend>
          <p>9. I like analysing data to find patterns.</p>
          <div class="likert">
                          <label><input type="radio" name="q8" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q8" value="2">Disagree</label>
                          <label><input type="radio" name="q8" value="3">Not sure</label>
                          <label><input type="radio" name="q8" value="4">Agree</label>
                          <label><input type="radio" name="q8" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="I" style="border:0">
          <legend class="sr-only">Question 10</legend>
          <p>10. I enjoy doing research before making a decision.</p>
          <div class="likert">
                          <label><input type="radio" name="q9" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q9" value="2">Disagree</label>
                          <label><input type="radio" name="q9" value="3">Not sure</label>
                          <label><input type="radio" name="q9" value="4">Agree</label>
                          <label><input type="radio" name="q9" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="A" style="border:0">
          <legend class="sr-only">Question 11</legend>
          <p>11. I enjoy drawing, designing or creating visual work.</p>
          <div class="likert">
                          <label><input type="radio" name="q10" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q10" value="2">Disagree</label>
                          <label><input type="radio" name="q10" value="3">Not sure</label>
                          <label><input type="radio" name="q10" value="4">Agree</label>
                          <label><input type="radio" name="q10" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="A" style="border:0">
          <legend class="sr-only">Question 12</legend>
          <p>12. I like expressing ideas through writing, music or video.</p>
          <div class="likert">
                          <label><input type="radio" name="q11" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q11" value="2">Disagree</label>
                          <label><input type="radio" name="q11" value="3">Not sure</label>
                          <label><input type="radio" name="q11" value="4">Agree</label>
                          <label><input type="radio" name="q11" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="A" style="border:0">
          <legend class="sr-only">Question 13</legend>
          <p>13. I prefer tasks where I can be original.</p>
          <div class="likert">
                          <label><input type="radio" name="q12" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q12" value="2">Disagree</label>
                          <label><input type="radio" name="q12" value="3">Not sure</label>
                          <label><input type="radio" name="q12" value="4">Agree</label>
                          <label><input type="radio" name="q12" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="A" style="border:0">
          <legend class="sr-only">Question 14</legend>
          <p>14. I notice design details that others miss.</p>
          <div class="likert">
                          <label><input type="radio" name="q13" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q13" value="2">Disagree</label>
                          <label><input type="radio" name="q13" value="3">Not sure</label>
                          <label><input type="radio" name="q13" value="4">Agree</label>
                          <label><input type="radio" name="q13" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="A" style="border:0">
          <legend class="sr-only">Question 15</legend>
          <p>15. I would enjoy a job without strict routines.</p>
          <div class="likert">
                          <label><input type="radio" name="q14" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q14" value="2">Disagree</label>
                          <label><input type="radio" name="q14" value="3">Not sure</label>
                          <label><input type="radio" name="q14" value="4">Agree</label>
                          <label><input type="radio" name="q14" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="S" style="border:0">
          <legend class="sr-only">Question 16</legend>
          <p>16. I enjoy helping people with their problems.</p>
          <div class="likert">
                          <label><input type="radio" name="q15" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q15" value="2">Disagree</label>
                          <label><input type="radio" name="q15" value="3">Not sure</label>
                          <label><input type="radio" name="q15" value="4">Agree</label>
                          <label><input type="radio" name="q15" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="S" style="border:0">
          <legend class="sr-only">Question 17</legend>
          <p>17. I like teaching or explaining things to others.</p>
          <div class="likert">
                          <label><input type="radio" name="q16" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q16" value="2">Disagree</label>
                          <label><input type="radio" name="q16" value="3">Not sure</label>
                          <label><input type="radio" name="q16" value="4">Agree</label>
                          <label><input type="radio" name="q16" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="S" style="border:0">
          <legend class="sr-only">Question 18</legend>
          <p>18. I work best as part of a team.</p>
          <div class="likert">
                          <label><input type="radio" name="q17" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q17" value="2">Disagree</label>
                          <label><input type="radio" name="q17" value="3">Not sure</label>
                          <label><input type="radio" name="q17" value="4">Agree</label>
                          <label><input type="radio" name="q17" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="S" style="border:0">
          <legend class="sr-only">Question 19</legend>
          <p>19. People often come to me for advice.</p>
          <div class="likert">
                          <label><input type="radio" name="q18" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q18" value="2">Disagree</label>
                          <label><input type="radio" name="q18" value="3">Not sure</label>
                          <label><input type="radio" name="q18" value="4">Agree</label>
                          <label><input type="radio" name="q18" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="S" style="border:0">
          <legend class="sr-only">Question 20</legend>
          <p>20. I would enjoy volunteering in my community.</p>
          <div class="likert">
                          <label><input type="radio" name="q19" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q19" value="2">Disagree</label>
                          <label><input type="radio" name="q19" value="3">Not sure</label>
                          <label><input type="radio" name="q19" value="4">Agree</label>
                          <label><input type="radio" name="q19" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="E" style="border:0">
          <legend class="sr-only">Question 21</legend>
          <p>21. I like leading groups and making decisions.</p>
          <div class="likert">
                          <label><input type="radio" name="q20" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q20" value="2">Disagree</label>
                          <label><input type="radio" name="q20" value="3">Not sure</label>
                          <label><input type="radio" name="q20" value="4">Agree</label>
                          <label><input type="radio" name="q20" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="E" style="border:0">
          <legend class="sr-only">Question 22</legend>
          <p>22. I enjoy convincing people to support an idea.</p>
          <div class="likert">
                          <label><input type="radio" name="q21" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q21" value="2">Disagree</label>
                          <label><input type="radio" name="q21" value="3">Not sure</label>
                          <label><input type="radio" name="q21" value="4">Agree</label>
                          <label><input type="radio" name="q21" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="E" style="border:0">
          <legend class="sr-only">Question 23</legend>
          <p>23. I would like to start my own business one day.</p>
          <div class="likert">
                          <label><input type="radio" name="q22" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q22" value="2">Disagree</label>
                          <label><input type="radio" name="q22" value="3">Not sure</label>
                          <label><input type="radio" name="q22" value="4">Agree</label>
                          <label><input type="radio" name="q22" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="E" style="border:0">
          <legend class="sr-only">Question 24</legend>
          <p>24. I am comfortable taking calculated risks.</p>
          <div class="likert">
                          <label><input type="radio" name="q23" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q23" value="2">Disagree</label>
                          <label><input type="radio" name="q23" value="3">Not sure</label>
                          <label><input type="radio" name="q23" value="4">Agree</label>
                          <label><input type="radio" name="q23" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="E" style="border:0">
          <legend class="sr-only">Question 25</legend>
          <p>25. I enjoy negotiating and closing deals.</p>
          <div class="likert">
                          <label><input type="radio" name="q24" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q24" value="2">Disagree</label>
                          <label><input type="radio" name="q24" value="3">Not sure</label>
                          <label><input type="radio" name="q24" value="4">Agree</label>
                          <label><input type="radio" name="q24" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="C" style="border:0">
          <legend class="sr-only">Question 26</legend>
          <p>26. I like keeping things organised and in order.</p>
          <div class="likert">
                          <label><input type="radio" name="q25" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q25" value="2">Disagree</label>
                          <label><input type="radio" name="q25" value="3">Not sure</label>
                          <label><input type="radio" name="q25" value="4">Agree</label>
                          <label><input type="radio" name="q25" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="C" style="border:0">
          <legend class="sr-only">Question 27</legend>
          <p>27. I enjoy working with numbers and records.</p>
          <div class="likert">
                          <label><input type="radio" name="q26" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q26" value="2">Disagree</label>
                          <label><input type="radio" name="q26" value="3">Not sure</label>
                          <label><input type="radio" name="q26" value="4">Agree</label>
                          <label><input type="radio" name="q26" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="C" style="border:0">
          <legend class="sr-only">Question 28</legend>
          <p>28. I prefer clear instructions and procedures.</p>
          <div class="likert">
                          <label><input type="radio" name="q27" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q27" value="2">Disagree</label>
                          <label><input type="radio" name="q27" value="3">Not sure</label>
                          <label><input type="radio" name="q27" value="4">Agree</label>
                          <label><input type="radio" name="q27" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="C" style="border:0">
          <legend class="sr-only">Question 29</legend>
          <p>29. I pay close attention to accuracy and detail.</p>
          <div class="likert">
                          <label><input type="radio" name="q28" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q28" value="2">Disagree</label>
                          <label><input type="radio" name="q28" value="3">Not sure</label>
                          <label><input type="radio" name="q28" value="4">Agree</label>
                          <label><input type="radio" name="q28" value="5">Strongly agree</label>
                      </div>
        </fieldset>
              <fieldset class="question" data-cat="C" style="border:0">
          <legend class="sr-only">Question 30</legend>
          <p>30. I enjoy planning schedules and budgets.</p>
          <div class="likert">
                          <label><input type="radio" name="q29" value="1">Strongly disagree</label>
                          <label><input type="radio" name="q29" value="2">Disagree</label>
                          <label><input type="radio" name="q29" value="3">Not sure</label>
                          <label><input type="radio" name="q29" value="4">Agree</label>
                          <label><input type="radio" name="q29" value="5">Strongly agree</label>
                      </div>
        </fieldset>
            <button type="submit" class="btn btn-primary" style="margin-top:20px">See my results</button>
    </form>
  </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
