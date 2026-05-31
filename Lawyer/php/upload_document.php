<?php
// php/upload_document.php
header('Content-Type: application/json');
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $case_id = $_POST['case_id'] ?? null;
    $doc_type = $_POST['document_type'] ?? 'Other';
    $user_id = $_SESSION['user_id'];

    if (!$case_id || !isset($_FILES['document'])) {
        throw new Exception("Missing required fields or file");
    }

    $file = $_FILES['document'];
    $original_name = $file['name'];
    $file_size = $file['size'];
    $file_type = $file['type'];
    $tmp_path = $file['tmp_name'];

    // Validations
    $allowed_ext = ['pdf', 'docx', 'doc'];
    $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_ext)) {
        throw new Exception("Only PDF and DOCX files are allowed");
    }

    if ($file_size > 10 * 1024 * 1024) {
        throw new Exception("File size exceeds 10MB limit");
    }

    // Generate unique filename
    $unique_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $original_name);
    $upload_dir = "../uploads/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $target_path = $upload_dir . $unique_name;

    if (move_uploaded_file($tmp_path, $target_path)) {
        // Calculate SHA-256 hash
        $file_hash = hash_file('sha256', $target_path);

        $query = "INSERT INTO document (user_id, case_id, file_name, original_name, document_type, file_size, file_type, file_hash)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("iisssiss", $user_id, $case_id, $unique_name, $original_name, $doc_type, $file_size, $file_type, $file_hash);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Document uploaded successfully']);
        } else {
            // Delete file if DB insert fails
            unlink($target_path);
            throw new Exception("Database error: " . $conn->error);
        }
        $stmt->close();
    } else {
        throw new Exception("Failed to move uploaded file");
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
