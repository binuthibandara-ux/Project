
<?php
session_start();
require_once "db.php";

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$case_id = (int)($_POST['case_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];
$documentType = $_POST['document_type'] ?? '';

if ($case_id <= 0 || $documentType === '') {
    echo json_encode(["success" => false, "message" => "Please select a case and document type"]);
    exit;
}

if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(["success" => false, "message" => "Please select a valid file"]);
    exit;
}

$uploadDir = __DIR__ . "/../uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$originalName = basename($_FILES['document']['name']);
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

$allowedExtensions = ['pdf', 'doc', 'docx'];

if (!in_array($extension, $allowedExtensions)) {
    echo json_encode(["success" => false, "message" => "Only PDF, DOC and DOCX files are allowed"]);
    exit;
}

if ($_FILES['document']['size'] > 10 * 1024 * 1024) {
    echo json_encode(["success" => false, "message" => "File size must not exceed 10MB"]);
    exit;
}

$fileName = bin2hex(random_bytes(16)) . "." . $extension;
$filePath = $uploadDir . $fileName;

if (!move_uploaded_file($_FILES['document']['tmp_name'], $filePath)) {
    echo json_encode(["success" => false, "message" => "Unable to save uploaded file"]);
    exit;
}

$fileSize = filesize($filePath);
$fileHash = hash_file('sha256', $filePath);

$stmt = $conn->prepare("
    INSERT INTO document
    (
        case_id, user_id, document_type,
        original_name, file_name, file_size, file_hash
    )
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    unlink($filePath);
    echo json_encode(["success" => false, "message" => "Database preparation failed"]);
    exit;
}

$stmt->bind_param(
    "iisssis",
    $case_id,
    $user_id,
    $documentType,
    $originalName,
    $fileName,
    $fileSize,
    $fileHash
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Document uploaded successfully"
    ]);
} else {
    unlink($filePath);
    echo json_encode([
        "success" => false,
        "message" => "Database insert failed"
    ]);
}

$stmt->close();
?>
