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

// Checks a video link typed by the admin. Returns the cleaned link, '' when
// the field was left empty, or null when it is not a YouTube link. Only
// https links on youtube.com or youtu.be are accepted, so a resource can
// never point to another site or to a javascript: link.
// Example: youtube_url('https://youtu.be/abc') returns 'https://youtu.be/abc'
function youtube_url(string $url): ?string
{
    $url = trim($url);
    if ($url === '') {
        return '';
    }
    if (strlen($url) > 255 || !filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }
    $parts = parse_url($url);
    $host  = strtolower($parts['host'] ?? '');
    $ok    = ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'];
    if (strtolower($parts['scheme'] ?? '') !== 'https' || !in_array($host, $ok, true)
        || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
        return null;
    }
    return $url;
}

// (Named find_resources because get_resources is already a built-in PHP
// function.) Returns the resources that match the search text (in the title or the
// content) and the category, ordered by category, then newest first.
// Empty $q or $category means "no filter". % and _ typed by the user are
// searched as normal characters, not as wildcards.
// Example: find_resources('cv', 'Guide')
function find_resources(string $q = '', string $category = ''): array
{
    global $pdo;

    $sql = 'SELECT id, title, category, content, video_url, published_at FROM resources WHERE 1 = 1';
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
            <?php if (!empty($r['video_url'])): ?>
              <p><a class="btn btn-outline btn-sm" href="<?= e($r['video_url']) ?>" target="_blank" rel="noopener noreferrer">&#9654; <?= str_contains($r['video_url'], '/results?') ? 'Find videos on YouTube' : 'Watch on YouTube' ?></a></p>
            <?php endif; ?>
          </details>
        <?php endforeach; ?>
      </section>
    <?php endforeach; ?>
    <p id="no-resources" class="muted"<?= $groups ? ' hidden' : '' ?>>No resources found</p>
  </div>
    <?php
}
