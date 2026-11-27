<?php
session_start();

$conn = new mysqli("localhost", "root", "", "legal_system");

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "error" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['document_id'] ?? null;

if (!$id) {
    echo json_encode(["success" => false, "error" => "Missing document ID"]);
    exit;
}

/* get file info and verify the logged-in client uploaded it */
// $stmt = $conn->prepare("SELECT document_id, file_name, user_id, uploaded_by FROM document WHERE document_id = ?");
$stmt = $conn->prepare("
    SELECT document_id, file_name, user_id
    FROM document
    WHERE document_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    $current_user_id = intval($_SESSION['user_id']);
    // $uploader_id = isset($row['user_id']) && $row['user_id'] !== null ? intval($row['user_id']) : intval($row['uploaded_by'] ?? 0);
$uploader_id = intval($row['user_id']);
    if ($uploader_id !== $current_user_id) {
        echo json_encode(["success" => false, "error" => "You can only delete documents you uploaded"]);
        exit;
    }

    $possible_files = [
        __DIR__ . '/../private_uploads/' . $row['file_name'],
        __DIR__ . '/../../Client/private_uploads/' . $row['file_name'],
        __DIR__ . '/../../private_uploads/' . $row['file_name'],
    ];

    foreach ($possible_files as $file) {
        if (file_exists($file)) {
            unlink($file);
            break;
        }
    }

    $del = $conn->prepare("DELETE FROM document WHERE document_id = ?");
    $del->bind_param("i", $id);
    $del->execute();

    echo json_encode(["success" => true]);

} else {
    echo json_encode(["success" => false, "error" => "Document not found"]);
}

