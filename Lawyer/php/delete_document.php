
<?php
session_start();
require_once "db.php";

header("Content-Type: application/json");

// Check login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized. Please log in."
    ]);
    exit;
}

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}

// Get document ID
$id = filter_input(INPUT_POST, 'document_id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid document ID"
    ]);
    exit;
}

// Find document
$stmt = $conn->prepare("
    SELECT file_name
    FROM document
    WHERE document_id = ?
");

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Database query failed"
    ]);
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();

$doc = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$doc) {
    echo json_encode([
        "success" => false,
        "message" => "Document not found"
    ]);
    exit;
}

// Build absolute upload path
$uploadDir = realpath(__DIR__ . "/../uploads");

if ($uploadDir === false) {
    echo json_encode([
        "success" => false,
        "message" => "Uploads folder not found"
    ]);
    exit;
}

$fileName = basename($doc['file_name']);
$filePath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

// Delete database record
$delete = $conn->prepare("
    DELETE FROM document
    WHERE document_id = ?
");

$delete->bind_param("i", $id);

if (!$delete->execute()) {
    echo json_encode([
        "success" => false,
        "message" => "Database deletion failed"
    ]);
    exit;
}

$delete->close();

// Delete physical file
if (is_file($filePath) && !unlink($filePath)) {
    echo json_encode([
        "success" => true,
        "message" => "Database record deleted, but physical file could not be removed."
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Document deleted successfully"
]);
?>
