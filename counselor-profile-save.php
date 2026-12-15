<?php
/*
  File:   counselor-profile-save.php
  Owner:  Khaled Mohamed
  Covers: FR-08, NFR-02 (Task K1)
*/
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$counselor = require_role('counselor');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('counselor-dashboard.php?tab=profile#manage');
}
verify_csrf();

$counselorId    = (int) $counselor['id'];
$title          = trim((string) ($_POST['title'] ?? ''));
$bio            = trim((string) ($_POST['bio'] ?? ''));
$rawSpecialties = (string) ($_POST['specialties'] ?? '');
$yearsRaw       = trim((string) ($_POST['experience_years'] ?? '0'));
$qualifications = trim((string) ($_POST['qualifications'] ?? ''));
$backUrl        = 'counselor-dashboard.php?tab=profile#manage';

if (mb_strlen($title, 'UTF-8') > 120) {
    flash('error', 'Title must be 120 characters or fewer.');
    redirect($backUrl);
}

if (mb_strlen($bio, 'UTF-8') > 1500) {
    flash('error', 'Bio must be 1500 characters or fewer.');
    redirect($backUrl);
}

if (mb_strlen($qualifications, 'UTF-8') > 255) {
    flash('error', 'Qualifications must be 255 characters or fewer.');
    redirect($backUrl);
}

if (!preg_match('/^\d+$/', $yearsRaw) || (int) $yearsRaw < 0 || (int) $yearsRaw > 60) {
    flash('error', 'Years of experience must be a whole number between 0 and 60.');
    redirect($backUrl);
}
$experienceYears = (int) $yearsRaw;

// Clean specialties: trim, deduplicate (case-insensitive), max 6 items, max 30 chars each
$cleanSpecs = [];
$seenLower  = [];
foreach (explode(',', $rawSpecialties) as $part) {
    $item = trim($part);
    if ($item === '') {
        continue;
    }
    if (mb_strlen($item, 'UTF-8') > 30) {
        flash('error', 'Each specialty must be 30 characters or fewer.');
        redirect($backUrl);
    }
    $lower = mb_strtolower($item, 'UTF-8');
    if (!isset($seenLower[$lower])) {
        $seenLower[$lower] = true;
        $cleanSpecs[] = $item;
    }
}

if (count($cleanSpecs) > 6) {
    flash('error', 'You can add at most 6 specialties.');
    redirect($backUrl);
}

$specialtiesStr = implode(',', $cleanSpecs);
if (mb_strlen($specialtiesStr, 'UTF-8') > 255) {
    flash('error', 'Specialties list is too long.');
    redirect($backUrl);
}

$stmt = $pdo->prepare(
    'INSERT INTO counselor_profiles (user_id, title, bio, specialties, experience_years, qualifications)
     VALUES (?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
       title = VALUES(title),
       bio = VALUES(bio),
       specialties = VALUES(specialties),
       experience_years = VALUES(experience_years),
       qualifications = VALUES(qualifications)'
);
$stmt->execute([
    $counselorId,
    $title !== '' ? $title : null,
    $bio !== '' ? $bio : null,
    $specialtiesStr !== '' ? $specialtiesStr : null,
    $experienceYears,
    $qualifications !== '' ? $qualifications : null,
]);

flash('success', 'Profile saved');
redirect($backUrl);