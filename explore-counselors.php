<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/counselors.php';
$user = current_user();
if ($user) redirect('counselors.php');
$q = trim((string)($_GET['q'] ?? ''));
$specialty = trim((string)($_GET['specialty'] ?? ''));
$minRating = isset($_GET['min_rating']) ? (float)$_GET['min_rating'] : 0;
$counselors = find_counselors($q, $specialty, $minRating);
$specialties = counselor_specialties();

?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Explore counselors | NextStep</title><link rel="icon" href="assets/img/favicon.svg"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header"><div class="wrap"><a href="index.php" class="brand"><img src="assets/img/logo-icon.svg" alt="" width="40" height="40"><span>NextStep</span></a><button class="nav-toggle">Menu</button><nav class="nav" id="main-nav"><a href="index.php">Home</a><a href="explore-counselors.php" class="active">Explore counselors</a><a href="login.php">Log in</a><a href="register.php" class="btn btn-primary btn-sm">Sign up</a></nav></div></header>
<main class="page"><div class="wrap"><div class="page-head"><h1>Explore counselors</h1></div>
<form class="panel filters" method="get"><div class="field"><label for="q">Search</label><input id="q" name="q" value="<?= e($q) ?>" placeholder="Name, specialty or keyword"></div>
<div class="field"><label for="specialty">Specialty</label><select id="specialty" name="specialty"><option value="">All specialties</option><?php foreach ($specialties as $item): ?><option value="<?= e($item) ?>" <?= $specialty === $item ? 'selected' : '' ?>><?= e($item) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="min_rating">Minimum rating</label><select id="min_rating" name="min_rating"><?php foreach ([0,4,4.5,5] as $rating): ?><option value="<?= e($rating) ?>" <?= $minRating == $rating ? 'selected' : '' ?>><?= $rating == 0 ? 'Any rating' : e(number_format($rating,1)) . '+' ?></option><?php endforeach; ?></select></div>
<button class="btn btn-primary">Search</button><a class="btn btn-outline" href="explore-counselors.php">Clear</a></form>
<section class="rows" style="margin-top:20px"><?php foreach ($counselors as $c): $specs=array_filter(array_map('trim',explode(',',(string)$c['specialties']))); ?>
<article class="counselor" data-specialty="<?= e(implode('|',$specs)) ?>" data-rating="<?= e($c['avg_rating']) ?>"><div class="avatar"><?= e(initials($c['full_name'])) ?></div><div><h3 style="margin:0"><?= e($c['full_name']) ?></h3><div class="muted small"><?= e($c['title'] ?: 'Career counselor') ?> · <?= e($c['experience_years']) ?> years</div><div class="small"><span class="stars"><?= e(stars((float)$c['avg_rating'])) ?></span> <?= e(number_format((float)$c['avg_rating'],1)) ?> (<?= e($c['review_count']) ?> reviews)</div><div class="chips"><?php foreach($specs as $sp): ?><span class="chip"><?= e($sp) ?></span><?php endforeach; ?></div></div><a href="register.php" class="btn btn-outline btn-sm">Sign up to book</a></article>
<?php endforeach; ?><?php if(!$counselors): ?><p class="muted">No counselors match these filters. Try a different search.</p><?php endif; ?></section>
<section class="panel gate"><h2>Not sure who to pick?</h2><p>Take the free test first. Your counselor can then see your results before your session.</p><div class="gate-actions"><a href="free-test.php" class="btn btn-primary">Take a free test</a><a href="register.php" class="btn btn-outline">Create a free account</a></div></section>
</div></main><script src="assets/js/main.js"></script></body></html>
