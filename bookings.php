<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';
require_once __DIR__ . '/includes/messages.php';
$user = require_role('student');
$upcoming = bookings_for_user($user, 'upcoming');
$past = bookings_for_user($user, 'past');

?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My bookings | NextStep</title><link rel="icon" href="assets/img/favicon.svg"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header"><div class="wrap">
<a href="student-dashboard.php" class="brand"><img src="assets/img/logo-icon.svg" alt="" width="40" height="40"><span>NextStep</span></a>
<button class="nav-toggle">Menu</button><nav class="nav" id="main-nav">
<a href="student-dashboard.php">Dashboard</a><a href="assessment.php">Assessment</a><a href="counselors.php">Counselors</a><a href="bookings.php">My bookings</a><a href="messages.php">Messages<?php $unread = function_exists('unread_count') ? unread_count((int)$user['id']) : 0; if ($unread): ?><span class="badge-count"><?= e($unread) ?></span><?php endif; ?></a><a href="resources.php">Resources</a><a href="logout.php">Log out</a>
</nav></div></header>
<main class="page"><div class="wrap"><div class="page-head"><h1>My bookings</h1><a href="counselors.php" class="btn btn-primary">Book a session</a></div>
<section class="panel" data-tabs><div class="tabs"><button class="active" data-tab="upcoming">Upcoming (<?= count($upcoming) ?>)</button><button data-tab="past">Past (<?= count($past) ?>)</button></div>
<div class="tab-panel" id="upcoming"><?php if (!$upcoming): ?><p class="muted">You have no upcoming bookings yet. <a href="counselors.php">Find a counselor</a>.</p><?php else: ?><ul class="rows"><?php foreach ($upcoming as $b): ?>
<li><div><strong><?= e($b['other_name']) ?></strong> <span class="status status-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span><div class="meta"><?= e(format_datetime($b['start_time'])) ?> · <?= e($b['topic']) ?></div></div><div class="row-actions">
<?php if ($b['status']==='confirmed'): ?><?php if (can_join($b)): ?><a class="btn btn-primary btn-sm" href="join.php?id=<?= (int)$b['id'] ?>">Join session</a><?php else: ?><button class="btn btn-primary btn-sm" disabled title="Opens 10 minutes before the session">Join session</button><?php endif; ?><?php endif; ?>
<?php if (can_cancel($b)): ?><form method="post" action="booking-cancel.php" onsubmit="return confirm('Cancel this booking?')"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><button class="btn btn-danger btn-sm">Cancel</button></form><?php endif; ?>
</div></li><?php endforeach; ?></ul><?php endif; ?><p class="muted small">Join session opens 10 minutes before the start. You can cancel up to 24 hours before.</p></div>
<div class="tab-panel" id="past" hidden><?php if (!$past): ?><p class="muted">No past bookings yet.</p><?php else: ?><ul class="rows"><?php foreach ($past as $b): ?><li style="display:block"><div><strong><?= e($b['other_name']) ?></strong> <span class="status status-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span><div class="meta"><?= e(format_datetime($b['start_time'])) ?> · <?= e($b['topic']) ?></div></div>
<?php if ($b['status']==='completed'): ?>
<?php if (!empty($b['recommendations'])): ?><p class="small"><strong>Recommendations:</strong> <?= nl2br(e($b['recommendations'])) ?></p><?php endif; ?>
<?php if (empty($b['review_id'])): ?><form method="post" action="review.php" class="form-inline" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;align-items:end"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><div class="field" style="margin:0"><label for="rating-<?= (int)$b['id'] ?>">Rating</label><select id="rating-<?= (int)$b['id'] ?>" name="rating" required><option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option></select></div><div class="field" style="margin:0;flex:1;min-width:200px"><label for="comment-<?= (int)$b['id'] ?>">Review</label><input id="comment-<?= (int)$b['id'] ?>" name="comment" maxlength="1000" placeholder="What helped most?"></div><button class="btn btn-outline btn-sm">Post review</button></form><?php else: ?><p class="small muted">You reviewed this session.</p><?php endif; ?>
<?php endif; ?></li><?php endforeach; ?></ul><?php endif; ?></div></section></div></main><script src="assets/js/main.js"></script></body></html>
