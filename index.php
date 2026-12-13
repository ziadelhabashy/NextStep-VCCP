<?php
/*
 * File:    index.php
 * Owner:   Marwan Farag
 * Covers:  FR-06 (home page for visitors), UR-01
 *
 * - Open to everyone, no login needed.
 * - Shows the three best-rated active counselors from the database.
 * - A logged-in user sees "Go to your dashboard" instead of the sign-up buttons.
 */
require_once __DIR__ . '/includes/functions.php';

$viewer = current_user();

$stmt = $pdo->prepare(
    "SELECT u.id, u.full_name, cp.title, cp.experience_years, cp.specialties,
            cp.avg_rating, cp.review_count
       FROM users u
       JOIN counselor_profiles cp ON cp.user_id = u.id
      WHERE u.role = 'counselor' AND u.status = 'active'
      ORDER BY cp.avg_rating DESC, cp.review_count DESC, u.id ASC
      LIMIT 3"
);
$stmt->execute();
$topCounselors = $stmt->fetchAll();

$pageTitle = 'Find your career direction';
$mainClass = '';
require __DIR__ . '/includes/header.php';
?>
  <section class="hero">
    <div class="wrap">
      <div>
        <h1>Find the career that fits how you think</h1>
        <p class="lead">Take a 10-minute interest assessment, see which career fields match you, then talk it through with a verified career counselor online.</p>
        <div class="hero-actions">
          <?php if ($viewer === null): ?>
            <a href="free-test.php" class="btn btn-primary">Take a free test</a>
            <a href="register.php" class="btn btn-outline">Create a free account</a>
          <?php else: ?>
            <a href="<?= e(dashboard_for($viewer['role'])) ?>" class="btn btn-primary">Go to your dashboard</a>
          <?php endif; ?>
          <a href="#how" class="btn btn-ghost">See how it works</a>
        </div>
        <?php if ($viewer === null): ?>
          <p class="muted small" style="margin:14px 0 0">No account needed to start. Create one at the end to see your score.</p>
        <?php endif; ?>
      </div>
      <div class="hero-picture">
        <img src="assets/img/hero-illustration.svg" alt="A student and a counselor on a video call, with steps leading up to a career goal" width="560" height="440">
      </div>
    </div>
  </section>

  <section class="steps" id="how">
    <div class="wrap">
      <h2>How it works</h2>
      <ol class="step-list">
        <li><h3>Create your account</h3><p class="muted">Sign up as a student or apply as a counselor.</p></li>
        <li><h3>Take the assessment</h3><p class="muted">Answer 30 short questions about what you enjoy.</p></li>
        <li><h3>Book a counselor</h3><p class="muted">Pick a counselor and a time that suits you.</p></li>
        <li><h3>Meet online</h3><p class="muted">Join your session from the browser and get written recommendations.</p></li>
      </ol>
    </div>
  </section>

  <section class="preview">
    <div class="wrap">
      <h2>Meet some of our counselors</h2>
      <p class="muted">Every counselor is verified before they appear in search.</p>
      <div class="panel">
        <?php if (!$topCounselors): ?>
          <p class="muted">Our counselors will appear here soon.</p>
        <?php endif; ?>
        <?php foreach ($topCounselors as $c): ?>
          <?php $chips = array_filter(array_map('trim', explode(',', (string) $c['specialties']))); ?>
          <article class="counselor" data-specialty="<?= e(implode('|', $chips)) ?>" data-rating="<?= e($c['avg_rating']) ?>">
            <div class="avatar"><?= e(initials($c['full_name'])) ?></div>
            <div>
              <h3 style="margin:0"><?= e($c['full_name']) ?></h3>
              <div class="muted small"><?= e($c['title'] ?: 'Career counselor') ?> · <?= e((int) $c['experience_years']) ?> years</div>
              <div class="small"><span class="stars"><?= e(stars((float) $c['avg_rating'])) ?></span> <?= e(number_format((float) $c['avg_rating'], 1)) ?> (<?= e((int) $c['review_count']) ?> reviews)</div>
              <div class="chips"><?php foreach ($chips as $chip): ?><span class="chip"><?= e($chip) ?></span><?php endforeach; ?></div>
            </div>
            <?php if ($viewer === null): ?>
              <a href="register.php" class="btn btn-outline btn-sm">Sign up to book</a>
            <?php else: ?>
              <a href="counselor.php?id=<?= e((int) $c['id']) ?>" class="btn btn-outline btn-sm">View profile</a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
      <a href="explore-counselors.php" class="btn btn-primary">Explore counselors</a>
    </div>
  </section>

  <section class="split">
    <div class="wrap">
      <div>
        <h2>For students and graduates</h2>
        <p>Not sure whether software, design or business suits you? Your assessment results go straight to your counselor, so your first session starts with real answers, not guesses.</p>
        <?php if ($viewer === null): ?>
          <a href="register.php" class="btn btn-primary">Start as a student</a>
        <?php endif; ?>
      </div>
      <div>
        <h2>For career counselors</h2>
        <p>Set your own availability, accept bookings that match your specialty, and keep session notes in one place. Every counselor is verified before going live.</p>
        <?php if ($viewer === null): ?>
          <a href="register.php?role=counselor" class="btn btn-outline">Apply as a counselor</a>
        <?php else: ?>
          <a href="<?= e(dashboard_for($viewer['role'])) ?>" class="btn btn-outline">Go to your dashboard</a>
        <?php endif; ?>
      </div>
    </div>
  </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
