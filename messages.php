<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/messages.php';
$user = require_role('student');
$base = 'messages.php';
$contacts = message_contacts($user);
$with = filter_input(INPUT_GET, 'with', FILTER_VALIDATE_INT) ?: 0;
$contact = null;
foreach ($contacts as $item) { if ((int)$item['id'] === $with) { $contact = $item; break; } }
if (!$contact && $contacts) { $contact = $contacts[0]; $with = (int)$contact['id']; }
if ($with && !$contact) error_page(403, 'Access denied', 'You can only message someone linked to one of your bookings.', $base, 'Back to messages');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $receiver = filter_input(INPUT_POST, 'receiver_id', FILTER_VALIDATE_INT);
    $body = trim((string)($_POST['body'] ?? ''));
    if (!$receiver || !is_message_contact((int)$user['id'], (int)$receiver)) error_page(403, 'Access denied', 'You can only message someone linked to one of your bookings.', $base, 'Back to messages');
    if ($body === '' || mb_strlen($body, 'UTF-8') > 2000) {
        flash('error', 'Message must contain between 1 and 2000 characters.');
        redirect($base . '?with=' . (int)$receiver);
    }
    $stmt = db()->prepare('INSERT INTO messages (sender_id, receiver_id, body) VALUES (?, ?, ?)');
    $stmt->execute([(int)$user['id'], (int)$receiver, $body]);
    flash('success', 'Message sent');
    redirect($base . '?with=' . (int)$receiver);
}
$thread = [];
if ($contact) {
    $stmt = db()->prepare('SELECT id, sender_id, receiver_id, body, is_read, sent_at FROM messages WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) ORDER BY sent_at ASC, id ASC');
    $stmt->execute([(int)$user['id'], $with, $with, (int)$user['id']]);
    $thread = $stmt->fetchAll();
    db()->prepare('UPDATE messages SET is_read=1 WHERE sender_id=? AND receiver_id=? AND is_read=0')->execute([$with,(int)$user['id']]);
}

?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Messages | NextStep</title><link rel="icon" href="assets/img/favicon.svg"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header"><div class="wrap">
<a href="student-dashboard.php" class="brand"><img src="assets/img/logo-icon.svg" alt="" width="40" height="40"><span>NextStep</span></a>
<button class="nav-toggle">Menu</button><nav class="nav" id="main-nav">
<a href="student-dashboard.php">Dashboard</a><a href="assessment.php">Assessment</a><a href="counselors.php">Counselors</a><a href="bookings.php">My bookings</a><a href="messages.php">Messages<?php $unread = function_exists('unread_count') ? unread_count((int)$user['id']) : 0; if ($unread): ?><span class="badge-count"><?= e($unread) ?></span><?php endif; ?></a><a href="resources.php">Resources</a><a href="logout.php">Log out</a>
</nav></div></header>
<main class="page"><div class="wrap"><div class="page-head"><h1>Messages</h1></div><div class="chat">
<nav class="panel chat-list">
<?php foreach($contacts as $person): ?><a href="<?= e($base) ?>?with=<?= (int)$person['id'] ?>" class="chat-contact <?= (int)$person['id']===$with?'active':'' ?>"><span class="avatar"><?= e(initials($person['full_name'])) ?></span><span><strong><?= e($person['full_name']) ?></strong><span class="muted small" style="display:block"><?= $person['last_message'] ? e(format_datetime($person['last_message'])) : 'No messages yet' ?><?php if((int)$person['unread']>0): ?> · <?= (int)$person['unread'] ?> unread<?php endif; ?></span></span></a><?php endforeach; ?>
<?php if(!$contacts): ?><p class="muted">You can message people connected to one of your bookings.</p><?php endif; ?>
</nav>
<section class="panel chat-thread">
<?php if($contact): ?><h2 style="margin-bottom:16px"><?= e($contact['full_name']) ?></h2>
<div class="bubbles" id="bubbles"><?php foreach($thread as $message): ?><div class="bubble <?= (int)$message['sender_id']===(int)$user['id']?'mine':'' ?>"><?= nl2br(e($message['body'])) ?><span class="bubble-time"><?= e(format_datetime($message['sent_at'])) ?></span></div><?php endforeach; ?><?php if(!$thread): ?><p class="muted">No messages yet. Start the conversation.</p><?php endif; ?></div>
<form class="chat-form" method="post" action="<?= e($base) ?>?with=<?= (int)$with ?>"><input type="hidden" name="receiver_id" value="<?= (int)$with ?>"><?= csrf_field() ?><label for="body" class="sr-only">Message</label><textarea id="body" name="body" rows="2" maxlength="2000" required placeholder="Write a message"></textarea><button class="btn btn-primary">Send</button></form>
<?php else: ?><p class="muted">No conversations available yet.</p><?php endif; ?>
</section></div></div></main><script src="assets/js/main.js"></script></body></html>
