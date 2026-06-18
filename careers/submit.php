<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/mailer.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'error'=>'Invalid request']); exit;
}

// ── Validate inputs ──────────────────────────────
$positionId    = (int)($_POST['position_id'] ?? 0);
$positionTitle = sanitize($_POST['position_title'] ?? '');
$fullName      = sanitize($_POST['full_name'] ?? '');
$email         = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone         = sanitize($_POST['phone'] ?? '');
$yearOfStudy   = sanitize($_POST['year_of_study'] ?? '');
$university    = sanitize($_POST['university'] ?? '');
$gpa           = sanitize($_POST['gpa'] ?? '');
$githubUrl     = filter_var(trim($_POST['github_url'] ?? ''), FILTER_SANITIZE_URL);
$portfolioUrl  = filter_var(trim($_POST['portfolio_url'] ?? ''), FILTER_SANITIZE_URL);
$linkedinUrl   = filter_var(trim($_POST['linkedin_url'] ?? ''), FILTER_SANITIZE_URL);
$coverLetter   = sanitize($_POST['cover_letter'] ?? '');
$quizScore     = (int)($_POST['quiz_score'] ?? 0);
$quizTotal     = (int)($_POST['quiz_total'] ?? 0);
$quizAnswers   = $_POST['quiz_answers'] ?? '{}';

// Required field check
if (!$positionId || !$fullName || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$university || strlen($coverLetter) < 20) {
    echo json_encode(['success'=>false,'error'=>'Missing required fields.']); exit;
}

// ── Handle CV upload ─────────────────────────────
$cvFilename = '';
if (!empty($_FILES['cv_file']['name'])) {
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $ext       = strtolower(pathinfo($_FILES['cv_file']['name'], PATHINFO_EXTENSION));
    $allowed   = ['pdf','doc','docx'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success'=>false,'error'=>'CV must be PDF, DOC or DOCX.']); exit;
    }
    if ($_FILES['cv_file']['size'] > MAX_FILE_SIZE) {
        echo json_encode(['success'=>false,'error'=>'CV file too large (max 5MB).']); exit;
    }

    $cvFilename = 'cv_' . time() . '_' . preg_replace('/[^a-z0-9]/', '', strtolower($fullName)) . '.' . $ext;
    move_uploaded_file($_FILES['cv_file']['tmp_name'], $uploadDir . $cvFilename);
}

// ── Save to database ─────────────────────────────
try {
    $db = getDB();

    // Check for duplicate application (same email + same position)
    $dup = $db->prepare("SELECT id FROM applications WHERE email=? AND position_id=?");
    $dup->execute([$email, $positionId]);
    if ($dup->fetch()) {
        echo json_encode(['success'=>false,'error'=>'You have already applied for this position with this email address.']); exit;
    }

    $stmt = $db->prepare("
        INSERT INTO applications
            (position_id, position_title, full_name, email, phone, university, gpa,
             year_of_study, portfolio_url, github_url, linkedin_url, cover_letter,
             cv_filename, quiz_answers, quiz_score, quiz_total)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    $stmt->execute([
        $positionId, $positionTitle, $fullName, $email, $phone, $university, $gpa,
        $yearOfStudy, $portfolioUrl, $githubUrl, $linkedinUrl, $coverLetter,
        $cvFilename, $quizAnswers, $quizScore, $quizTotal
    ]);

} catch (PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
    echo json_encode(['success'=>false,'error'=>'Database error. Please try again.']); exit;
}

// ── Send emails ───────────────────────────────────
$mailData = [
    'position_title' => $positionTitle,
    'full_name'      => $fullName,
    'email'          => $email,
    'phone'          => $phone,
    'university'     => $university,
    'year_of_study'  => $yearOfStudy,
    'gpa'            => $gpa,
    'github_url'     => $githubUrl,
    'portfolio_url'  => $portfolioUrl,
    'linkedin_url'   => $linkedinUrl,
    'cover_letter'   => $coverLetter,
    'cv_filename'    => $cvFilename,
    'quiz_score'     => $quizScore,
    'quiz_total'     => $quizTotal,
];

// Notify team
sendApplicationNotification($mailData);

// Confirm to applicant
sendApplicantConfirmation($fullName, $email, $positionTitle);

echo json_encode(['success'=>true]);
