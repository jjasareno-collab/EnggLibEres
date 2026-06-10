<?php
header('Content-Type: application/json');

require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

$fullname    = trim($_POST['fullname']    ?? '');
$affiliation = trim($_POST['affiliation'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$email       = trim($_POST['email']       ?? '');
$contactno   = trim($_POST['contactno']   ?? '');

$errors = [];
if ($fullname    === '') $errors[] = 'Full name is required.';
if ($affiliation === '') $errors[] = 'Affiliation/Company Name is required.';
if ($designation === '') $errors[] = 'Designation/Position is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid company email address is required.';
if ($contactno   === '') $errors[] = 'Contact number is required.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(' ', $errors)]);
    exit;
}

$db   = getDB();
$stmt = $db->prepare(
    "INSERT INTO registrations (fullname, affiliation, designation, email, contactno)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param('sssss', $fullname, $affiliation, $designation, $email, $contactno);

if ($stmt->execute()) {
    $insert_id = $stmt->insert_id;
    $reg_ref   = 'ERD-2026-' . str_pad($insert_id, 4, '0', STR_PAD_LEFT);
    echo json_encode(['success' => true, 'ref' => $reg_ref]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error. Please try again later.']);
}

$stmt->close();
$db->close();
