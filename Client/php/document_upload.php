<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "User not logged in";
    exit;
}

$conn = new mysqli("localhost", "root", "", "legal_system");

if ($conn->connect_error) {
    die("Connection failed");
}

if (!isset($_POST['case_id']) || empty($_POST['case_id'])) {
    echo "Case ID missing";
    exit;
}

$case_id = intval($_POST['case_id']);

$check = $conn->prepare("\n    SELECT lc.id\n    FROM lawyer_cases lc\n    JOIN appointment a ON lc.appointment_id = a.appointment_id\n    WHERE lc.id = ? AND a.client_id = ?\n");
$check->bind_param("ii", $case_id, $_SESSION['client_id']);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    echo "Invalid case ID or unauthorized";
    exit;
}

if (!isset($_FILES['document']) || $_FILES['document']['error'] !== 0) {
    echo "No file received or upload error";
    exit;
}

$file_name = $_FILES['document']['name'];
$tmp = $_FILES['document']['tmp_name'];
$file_size = $_FILES['document']['size'];
$mime_type = $_FILES['document']['type'];
$document_type = trim($_POST['document_type'] ?? '');

if ($document_type === '') {
    echo "Document type missing";
    exit;
}

$folder = "../private_uploads/";
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$stored_filename = time() . "_" . basename($file_name);
$file_path = $folder . $stored_filename;

if (!move_uploaded_file($tmp, $file_path)) {
    echo "Upload failed";
    exit;
}

$hash = hash_file("sha256", $file_path);

$documentTypeColumnReady = false;
$columnCheck = $conn->query("SHOW COLUMNS FROM document LIKE 'document_type'");
if ($columnCheck && $columnCheck->num_rows > 0) {
    $documentTypeColumnReady = true;
}

if ($documentTypeColumnReady) {
    $stmt = $conn->prepare("\n        INSERT INTO document (user_id, case_id, file_name, original_name, file_size, file_type, document_type, file_hash)\n        VALUES (?, ?, ?, ?, ?, ?, ?, ?)\n    ");
    $stmt->bind_param("iississs", $_SESSION['user_id'], $case_id, $stored_filename, $file_name, $file_size, $mime_type, $document_type, $hash);
} else {
    $stmt = $conn->prepare("\n        INSERT INTO document (user_id, case_id, file_name, original_name, file_size, file_type, file_hash)\n        VALUES (?, ?, ?, ?, ?, ?, ?)\n    ");
    $stmt->bind_param("iississ", $_SESSION['user_id'], $case_id, $stored_filename, $file_name, $file_size, $document_type, $hash);
}

if ($stmt->execute()) {
    echo "success";
} else {
    echo "DB error";
}
