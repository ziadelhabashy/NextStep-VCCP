<?php
/*
 * File:    resources.php
 * Owner:   Marwan Farag
 * Covers:  FR-26 (career resources), UR-14
 *
 * Students (and the admin, read only): read the career resources published by the admin.
 * Search by title or content and filter by category (GET, so the search can
 * be bookmarked). The list is built by show_resources() in
 * includes/resources.php.
 */
require_once __DIR__ . '/includes/resources.php';

require_role('student', 'admin');

$q        = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100, 'UTF-8');
$category = (string) ($_GET['category'] ?? '');

$pageTitle = 'Career resources';
require __DIR__ . '/includes/header.php';
show_resources('resources.php', $q, $category);
require __DIR__ . '/includes/footer.php';
