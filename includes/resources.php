<?php
/*
 * File:    includes/resources.php
 * Owner:   Marwan Farag
 * Covers:  FR-26 (career resources)
 *
 * Shared code of resources.php (students) and counselor-resources.php
 * (counselors). Both pages call find_resources() and print the list with
 * show_resources().
 */
require_once __DIR__ . '/functions.php';

const RESOURCE_CATEGORIES = ['Guide', 'Interview tips', 'Article'];

// (Named find_resources because get_resources is already a built-in PHP
// function.) Returns the resources that match the search text (in the title or the
// content) and the category, ordered by category, then newest first.
// Empty $q or $category means "no filter". % and _ typed by the user are
// searched as normal characters, not as wildcards.
// Example: find_resources('cv', 'Guide')
function find_resources(string $q = '', string $category = ''): array
{
    global $pdo;

    $sql = 'SELECT id, title, category, content, published_at FROM resources WHERE 1 = 1';
    $params = [];

    $q = trim($q);
    if ($q !== '') {
        $like = '%' . addcslashes($q, '\\%_') . '%';
        $sql .= ' AND (title LIKE ? OR content LIKE ?)';
        $params[] = $like;
        $params[] = $like;
    }
    if (in_array($category, RESOURCE_CATEGORIES, true)) {
        $sql .= ' AND category = ?';
        $params[] = $category;
    }
    $sql .= " ORDER BY FIELD(category, 'Guide', 'Interview tips', 'Article'), published_at DESC, id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Prints the search form and the resources grouped under one heading per
// category, each in a <details> element. $action is the page the search
// form sends to. Example: show_resources('resources.php', $q, $category);
function show_resources(string $action, string $q, string $category): void
{
    $resources = find_resources($q, $category);
    $groups = [];
    foreach ($resources as $r) {
        $groups[$r['category']][] = $r;
    }
    ?>
  <div class="wrap">
    <div class="page-head"><h1>Career resources</h1></div>
    <form method="get" action="<?= e($action) ?>" class="filters" style="grid-template-columns:2fr 1fr auto;align-items:end">
      <div class="field"><label for="resource-search">Search</label><input id="resource-search" name="q" type="search" value="<?= e($q) ?>" placeholder="e.g. CV, interview" maxlength="100"></div>
      <div class="field"><label for="resource-category">Category</label>
        <select id="resource-category" name="category"><option value="">All categories</option>
          <?php foreach (RESOURCE_CATEGORIES as $c): ?>
            <option value="<?= e($c) ?>"<?= $c === $category ? ' selected' : '' ?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="field"><button type="submit" class="btn btn-primary">Search</button></div>
    </form>
    <?php foreach ($groups as $cat => $items): ?>
      <section class="panel resource-group" data-category="<?= e($cat) ?>">
        <h2><?= e($cat) ?></h2>
        <?php foreach ($items as $r): ?>
          <details class="resource">
            <summary><strong><?= e($r['title']) ?></strong></summary>
            <p><?= nl2br(e($r['content'])) ?></p>
          </details>
        <?php endforeach; ?>
      </section>
    <?php endforeach; ?>
    <p id="no-resources" class="muted"<?= $groups ? ' hidden' : '' ?>>No resources found</p>
  </div>
    <?php
}
