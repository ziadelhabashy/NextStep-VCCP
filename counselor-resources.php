<?php
// counselor-resources.php - career resources for counselors (Marwan)

require_once __DIR__ . '/includes/resources.php';

require_role('counselor');

$q        = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100, 'UTF-8');
$category = (string) ($_GET['category'] ?? '');

$pageTitle = 'Career resources';
require __DIR__ . '/includes/header.php';
show_resources('counselor-resources.php', $q, $category);
require __DIR__ . '/includes/footer.php';
