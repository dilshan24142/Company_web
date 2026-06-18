<?php
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'error'=>'Invalid request']); exit;
}

$name    = sanitize($_POST['full_name'] ?? '');
$email   = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$company = sanitize($_POST['company'] ?? '');
$message = sanitize($_POST['message'] ?? '');

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$message) {
    echo json_encode(['success'=>false,'error'=>'Please fill in all required fields.']); exit;
}

$db = getDB();
$stmt = $db->prepare("INSERT INTO contact_messages (full_name,email,company,message) VALUES (?,?,?,?)");
$stmt->execute([$name,$email,$company,$message]);

echo json_encode(['success'=>true]);
