<?php
/*
 * By:     Youssef Wael
 * Covers: FR-27, FR-28, FR-29, FR-31, FR-33, FR-37 (UR-09, UR-10, UR-11, UR-13)
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';
require_once __DIR__ . '/includes/messages.php';
$user = require_role('student');
$upcoming = bookings_for_user($user, 'upcoming');
$past = bookings_for_user($user, 'past');


$pageTitle = 'My bookings';
require __DIR__ . '/includes/header.php';
?>
<div class="wrap"><div class="page-head"><h1>My bookings</h1><a href="counselors.php" class="btn btn-primary">Book a session</a></div>
<section class="panel" data-tabs><div class="tabs"><button class="active" data-tab="upcoming">Upcoming (<?= count($upcoming) ?>)</button><button data-tab="past">Past (<?= count($past) ?>)</button></div>
<div class="tab-panel" id="upcoming"><?php if (!$upcoming): ?><p class="muted">You have no upcoming bookings yet. <a href="counselors.php">Find a counselor</a>.</p><?php else: ?><ul class="rows"><?php foreach ($upcoming as $b): ?>
<li><div><strong><?= e($b['other_name']) ?></strong> <span class="status status-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span><div class="meta"><?= e(format_datetime($b['start_time'])) ?> · <?= e($b['topic']) ?></div><?php if ($b['status']==='confirmed'): ?><div class="meta"><?php if (!empty($b['meeting_link'])): ?>Meeting link ready (<?= e(meeting_link_host($b['meeting_link'])) ?>)<?php else: ?>Waiting for the counselor to add the meeting link<?php endif; ?></div><?php endif; ?></div><div class="row-actions">
<?php if ($b['status']==='confirmed'): ?><?php if (empty($b['meeting_link'])): ?><button class="btn btn-primary btn-sm" disabled title="Your counselor has not added the meeting link yet">Join session</button><?php elseif (can_join($b)): ?><a class="btn btn-primary btn-sm" href="join.php?id=<?= (int)$b['id'] ?>">Join session</a><?php else: ?><button class="btn btn-primary btn-sm" disabled title="Opens 10 minutes before the session">Join session</button><?php endif; ?><?php endif; ?>
<?php if (can_cancel($b)): ?><form method="post" action="booking-cancel.php" onsubmit="return confirm('Cancel this booking?')"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><button class="btn btn-danger btn-sm">Cancel</button></form><?php endif; ?>
</div></li><?php endforeach; ?></ul><?php endif; ?><p class="muted small">Join session opens 10 minutes before the start. You can cancel up to 24 hours before.</p></div>
<div class="tab-panel" id="past" hidden><?php if (!$past): ?><p class="muted">No past bookings yet.</p><?php else: ?><ul class="rows"><?php foreach ($past as $b): ?><li style="display:block"><div><strong><?= e($b['other_name']) ?></strong> <span class="status status-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span><div class="meta"><?= e(format_datetime($b['start_time'])) ?> · <?= e($b['topic']) ?></div></div>
<?php if ($b['status']==='completed'): ?>
<?php if (!empty($b['recommendations'])): ?><p class="small"><strong>Recommendations:</strong> <?= nl2br(e($b['recommendations'])) ?></p><?php endif; ?>
<?php if (empty($b['review_id'])): ?><form method="post" action="review.php" class="form-inline" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;align-items:end"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><div class="field" style="margin:0"><label for="rating-<?= (int)$b['id'] ?>">Rating</label><select id="rating-<?= (int)$b['id'] ?>" name="rating" required><option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option></select></div><div class="field" style="margin:0;flex:1;min-width:200px"><label for="comment-<?= (int)$b['id'] ?>">Review</label><input id="comment-<?= (int)$b['id'] ?>" name="comment" maxlength="1000" placeholder="What helped most?"></div><button class="btn btn-outline btn-sm">Post review</button></form><?php else: ?><p class="small muted">You reviewed this session.</p><?php endif; ?>
<?php endif; ?></li><?php endforeach; ?></ul><?php endif; ?></div></section></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
