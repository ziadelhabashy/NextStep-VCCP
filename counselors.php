<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/counselors.php';
$user = require_role('student');
$q = trim((string)($_GET['q'] ?? ''));
$specialty = trim((string)($_GET['specialty'] ?? ''));
$minRating = isset($_GET['min_rating']) ? (float)$_GET['min_rating'] : 0;
$counselors = find_counselors($q, $specialty, $minRating);
$specialties = counselor_specialties();

?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Counselors | NextStep</title><link rel="icon" href="assets/img/favicon.svg"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header"><div class="wrap">
<a href="student-dashboard.php" class="brand"><img src="assets/img/logo-icon.svg" alt="" width="40" height="40"><span>NextStep</span></a>
<button class="nav-toggle">Menu</button><nav class="nav" id="main-nav">
<a href="student-dashboard.php">Dashboard</a><a href="assessment.php">Assessment</a><a href="counselors.php">Counselors</a><a href="bookings.php">My bookings</a><a href="messages.php">Messages<?php $unread = function_exists('unread_count') ? unread_count((int)$user['id']) : 0; if ($unread): ?><span class="badge-count"><?= e($unread) ?></span><?php endif; ?></a><a href="resources.php">Resources</a><a href="logout.php">Log out</a>
</nav></div></header>
<main class="page"><div class="wrap">
<div class="page-head"><h1>Find a counselor</h1></div>
<form class="panel filters" method="get" action="counselors.php">
<div class="field"><label for="q">Search</label><input id="q" name="q" value="<?= e($q) ?>" placeholder="Name, specialty or keyword"></div>
<div class="field"><label for="specialty">Specialty</label><select id="specialty" name="specialty"><option value="">All specialties</option><?php foreach ($specialties as $item): ?><option value="<?= e($item) ?>" <?= $specialty === $item ? 'selected' : '' ?>><?= e($item) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="min_rating">Minimum rating</label><select id="min_rating" name="min_rating"><?php foreach ([0,4,4.5,5] as $rating): ?><option value="<?= e($rating) ?>" <?= $minRating == $rating ? 'selected' : '' ?>><?= $rating == 0 ? 'Any rating' : e(number_format($rating,1)) . '+' ?></option><?php endforeach; ?></select></div>
<button class="btn btn-primary" type="submit">Search</button><a class="btn btn-outline" href="counselors.php">Clear</a>
</form>
<section class="rows" style="margin-top:20px">
<?php foreach ($counselors as $c): $specs = array_filter(array_map('trim', explode(',', (string)$c['specialties']))); ?>
<article class="counselor" data-specialty="<?= e(implode('|',$specs)) ?>" data-rating="<?= e($c['avg_rating']) ?>">
<div class="avatar"><?= e(initials($c['full_name'])) ?></div><div>
<h3 style="margin:0"><?= e($c['full_name']) ?></h3><div class="muted small"><?= e($c['title'] ?: 'Career counselor') ?> · <?= e($c['experience_years']) ?> years</div>
<div class="small"><span class="stars"><?= e(stars((float)$c['avg_rating'])) ?></span> <?= e(number_format((float)$c['avg_rating'],1)) ?> (<?= e($c['review_count']) ?> reviews)</div>
<div class="chips"><?php foreach ($specs as $sp): ?><span class="chip"><?= e($sp) ?></span><?php endforeach; ?></div>
</div><a href="counselor.php?id=<?= (int)$c['id'] ?>" class="btn btn-outline btn-sm">View and book</a></article>
<?php endforeach; ?>
<?php if (!$counselors): ?><p class="muted">No counselors match these filters. Try a different search.</p><?php endif; ?>
</section></div></main><script src="assets/js/main.js"></script></body></html>
