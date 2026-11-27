<?php
session_start();
// require_once __DIR__ . '/../../Lawyer/includes/file_encryption.php';
$conn = new mysqli("localhost", "root", "", "legal_system");

if (!isset($_GET['id'])) {
    die("No document ID provided");
}

$id = intval($_GET['id']);

// Ensure client is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['client_id'])) {
    http_response_code(401);
    die("Unauthorized");
}

$client_user_id = $_SESSION['user_id'];
$client_id = $_SESSION['client_id'];

// Fetch document row with fields that may be present
$stmt = $conn->prepare("SELECT d.*, d.encrypted_filename, d.encryption_key, d.original_name, d.is_encrypted, d.user_id AS uploader_id, d.case_id FROM document d WHERE d.document_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$doc = $result->fetch_assoc();

if (!$doc) {
    http_response_code(404);
    die("Document not found");
}

// Authorization: allow if uploader is current user OR the document belongs to a case owned by this client
$allowed = false;
if (!empty($doc['uploader_id']) && intval($doc['uploader_id']) === intval($client_user_id)) {
    $allowed = true;
} elseif (!empty($doc['case_id'])) {
    $case_check = $conn->prepare("SELECT ap.client_id FROM lawyer_cases lc JOIN appointment ap ON ap.appointment_id = lc.appointment_id WHERE lc.id = ? LIMIT 1");
    $case_check->bind_param("i", $doc['case_id']);
    $case_check->execute();
    $cres = $case_check->get_result()->fetch_assoc();
    if ($cres && intval($cres['client_id']) === intval($client_id)) {
        $allowed = true;
    }
}

if (!$allowed) {
    http_response_code(403);
    die("Forbidden");
}

// If encrypted (lawyer-uploaded), decrypt from lawyer uploads location
$is_encrypted = !empty($doc['is_encrypted']) && $doc['is_encrypted'];
if ($is_encrypted && !empty($doc['encrypted_filename']) && !empty($doc['encryption_key'])) {
    $lawyer_uploads = realpath(__DIR__ . '/../../Lawyer/uploads/') ?: (__DIR__ . '/../../Lawyer/uploads/');
    $enc_path = rtrim($lawyer_uploads, '/') . '/' . $doc['encrypted_filename'];
    if (!file_exists($enc_path)) {
        http_response_code(404);
        die("Encrypted file not found");
    }

    if (FileEncryption::decryptFileToDownload($enc_path, $doc['encryption_key'], $doc['original_name'])) {
        exit;
    } else {
        http_response_code(500);
        die("Failed to decrypt document");
    }
}

// Non-encrypted: check common locations (Client private, project private, Client uploads, Lawyer uploads)
$possible_paths = [];
if (!empty($doc['file_name'])) {
    $possible_paths[] = realpath(__DIR__ . '/../private_uploads/') ?: (__DIR__ . '/../private_uploads/');
    $possible_paths[] = realpath(__DIR__ . '/../../private_uploads/') ?: (__DIR__ . '/../../private_uploads/');
    $possible_paths[] = realpath(__DIR__ . '/../../Client/private_uploads/') ?: (__DIR__ . '/../../Client/private_uploads/');
    $possible_paths[] = realpath(__DIR__ . '/../../Client/uploads/') ?: (__DIR__ . '/../../Client/uploads/');
    $possible_paths[] = realpath(__DIR__ . '/../../Lawyer/uploads/') ?: (__DIR__ . '/../../Lawyer/uploads/');

    foreach ($possible_paths as $base) {
        $path = rtrim($base, '/') . '/' . $doc['file_name'];
        if (file_exists($path)) {
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . rawurlencode($doc['original_name'] ?? basename($path)) . '"');
            header('Content-Length: ' . filesize($path));
            header('Cache-Control: max-age=0');
            readfile($path);
            exit;
        }
    }
}

http_response_code(404);
die("File not found");
?>