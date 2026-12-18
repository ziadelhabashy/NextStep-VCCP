<?php
// cv.php - download a student's CV (Yassin)

require_once __DIR__ . '/includes/functions.php';

// who wants to download, and whose CV
$user = require_role('student', 'counselor', 'admin');
$targetStudentId = (int) ($_GET['student'] ?? 0);

// check the student id
if ($targetStudentId <= 0) {
    error_page(400, 'Invalid request', 'Missing student identifier.', dashboard_for($user['role']), 'Back to dashboard');
}

$allowed = false;
$currentId = (int) $user['id'];
$role = (string) $user['role'];

// admin: always allowed. student: only their own CV. counselor: only students who booked with them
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

// not allowed: show 403
if (!$allowed) {
    error_page(
        403,
        'Access denied',
        'You do not have permission to download this CV.',
        dashboard_for($role),
        'Go to your dashboard'
    );
}

// find the CV file name
$pStmt = $pdo->prepare('SELECT cv_path FROM student_profiles WHERE user_id = ? LIMIT 1');
$pStmt->execute([$targetStudentId]);
$profile = $pStmt->fetch();

$cvFile = basename((string) ($profile['cv_path'] ?? ''));
// the file name must look like one we made (32 hex characters + .pdf)
if ($cvFile === '' || !preg_match('/^[a-f0-9]{32}\.pdf$/i', $cvFile)) {
    error_page(404, 'CV not found', 'No CV file is available for this student.', dashboard_for($role), 'Go to your dashboard');
}

$fullPath = __DIR__ . '/uploads/cvs/' . $cvFile;
if (!is_file($fullPath) || !is_readable($fullPath)) {
    error_page(404, 'CV not found', 'The uploaded CV file could not be found.', dashboard_for($role), 'Go to your dashboard');
}

// send the PDF as a download
if (!headers_sent()) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="cv-' . $targetStudentId . '.pdf"');
    header('Content-Length: ' . (string) filesize($fullPath));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate');
}

readfile($fullPath);
exit;