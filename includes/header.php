<?php
/*
 * File:    includes/header.php
 * Owner:   Marwan Farag
 * Covers:  NFR-11 (one header for every page), FR-27 (flash messages)
 *
 * The top of every page: <head> (title, favicons, style.css), the logo, the
 * menu for the visitor's role and the flash messages. Use it like this:
 *
 *   $pageTitle = 'My bookings';            // shown as "My bookings | NextStep"
 *   require __DIR__ . '/includes/header.php';
 *   ... the page content ...
 *   require __DIR__ . '/includes/footer.php';
 *
 * Optional settings before the require:
 *   $mainClass   = 'auth';   // class of <main>, default 'page'
 *   $showFlashes = false;    // the page prints the flash messages itself
 */
require_once __DIR__ . '/functions.php';

$pageTitle   = $pageTitle ?? 'NextStep';
$mainClass   = $mainClass ?? 'page';
$showFlashes = $showFlashes ?? true;

// current_user() also runs the 30-minute timeout check, so every page has it.
$headerUser = current_user();
$headerRole = $headerUser['role'] ?? 'guest';

// Unread messages for the badge. Uses Youssef's unread_count() when it exists.
$headerUnread = 0;
if ($headerUser !== null && $headerRole !== 'admin') {
    if (function_exists('unread_count')) {
        $headerUnread = (int) unread_count((int) $headerUser['id']);
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0');
        $stmt->execute([(int) $headerUser['id']]);
        $headerUnread = (int) $stmt->fetchColumn();
    }
}

// The menu of each role: [link, text, show the unread badge].
$headerMenus = [
    'guest' => [
        ['index.php#how', 'How it works', false],
        ['explore-counselors.php', 'Explore counselors', false],
        ['login.php', 'Log in', false],
    ],
    'student' => [
        ['student-dashboard.php', 'Dashboard', false],
        ['assessment.php', 'Assessment', false],
        ['counselors.php', 'Counselors', false],
        ['bookings.php', 'My bookings', false],
        ['messages.php', 'Messages', true],
        ['resources.php', 'Resources', false],
        ['change-password.php', 'Password', false],
        ['logout.php', 'Log out', false],
    ],
    'counselor' => [
        ['counselor-dashboard.php', 'Dashboard', false],
        ['counselor-messages.php', 'Messages', true],
        ['counselor-resources.php', 'Resources', false],
        ['change-password.php', 'Password', false],
        ['logout.php', 'Log out', false],
    ],
    'admin' => [
        ['admin-dashboard.php', 'Dashboard', false],
        ['admin-dashboard.php#users', 'Users', false],
        ['change-password.php', 'Password', false],
        ['logout.php', 'Log out', false],
    ],
];
$headerMenu = $headerMenus[$headerRole] ?? $headerMenus['guest'];

// The current page gets class="active". Pages that are not in the menu
// light up the menu item they belong to.
$headerPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$headerPage = [
    'forgot-password.php' => 'login.php',
    'reset-password.php'  => 'login.php',
    'results.php'         => 'assessment.php',
    'counselor.php'       => $headerRole === 'student' ? 'counselors.php' : 'explore-counselors.php',
][$headerPage] ?? $headerPage;

$headerHome = $headerUser !== null ? dashboard_for($headerRole) : 'index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | NextStep</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a href="<?= e($headerHome) ?>" class="brand">
      <img src="assets/img/logo-icon.svg" alt="" width="40" height="40">
      <span>NextStep</span>
    </a>
    <button class="nav-toggle">Menu</button>
    <nav class="nav" id="main-nav">
      <?php foreach ($headerMenu as [$href, $text, $badge]): ?>
        <a href="<?= e($href) ?>"<?= $href === $headerPage ? ' class="active"' : '' ?>><?= e($text) ?><?php if ($badge && $headerUnread > 0): ?><span class="badge-count"><?= e($headerUnread) ?></span><?php endif; ?></a>
      <?php endforeach; ?>
      <?php if ($headerUser === null): ?>
        <a href="register.php" class="btn btn-primary btn-sm<?= $headerPage === 'register.php' ? ' active' : '' ?>" style="color:#fff;margin-left:8px">Get started</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="<?= e($mainClass) ?>">
<?php if ($showFlashes): ?>
  <?php foreach (take_flashes() as $headerFlash): ?>
    <div class="wrap" style="padding-top:20px">
      <div class="alert alert-<?= e($headerFlash['type']) ?>"><?= e($headerFlash['message']) ?></div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
