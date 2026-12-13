<?php
/*
  By:     Yassin Elnaggar
  Covers: FR-07, NFR-04, NFR-05
*/

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$user = require_role('student', 'counselor', 'admin');
$targetStudentId = (int) ($_GET['student'] ?? 0);

if ($targetStudentId <= 0) {
    error_page(400, 'Invalid request', 'Missing student identifier.', dashboard_for($user['role']), 'Back to dashboard');
}

$allowed = false;
$currentId = (int) $user['id'];
$role = (string) $user['role'];

if ($role === 'admin') {
    $allowed = true;
} elseif ($role === 'student' && $currentId === $targetStudentId) {
    $allowed = true;
} elseif ($role === 'counselor') {
    $checkStmt = $pdo->prepare(
        "SELECT 1 FROM bookings WHERE counselor_id = ? AND student_id = ? AND status IN ('pending', 'confirmed', 'completed') LIMIT 1"
    );
    $checkStmt->execute([$currentId, $targetStudentId]);
    $allowed = (bool) $checkStmt->fetchColumn();
}

if (!$allowed) {
    error_page(
        403,
        'Access denied',
        'You do not have permission to download this CV.',
        dashboard_for($role),
        'Go to your dashboard'
    );
}

$pStmt = $pdo->prepare('SELECT cv_path FROM student_profiles WHERE user_id = ? LIMIT 1');
$pStmt->execute([$targetStudentId]);
$profile = $pStmt->fetch();

$cvFile = basename((string) ($profile['cv_path'] ?? ''));
if ($cvFile === '' || !preg_match('/^[a-f0-9]{32}\.pdf$/i', $cvFile)) {
    error_page(404, 'CV not found', 'No CV file is available for this student.', dashboard_for($role), 'Go to your dashboard');
}

$fullPath = __DIR__ . '/uploads/cvs/' . $cvFile;
if (!is_file($fullPath) || !is_readable($fullPath)) {
    error_page(404, 'CV not found', 'The uploaded CV file could not be found.', dashboard_for($role), 'Go to your dashboard');
}

if (!headers_sent()) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="cv-' . $targetStudentId . '.pdf"');
    header('Content-Length: ' . (string) filesize($fullPath));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate');
}

readfile($fullPath);
exit;