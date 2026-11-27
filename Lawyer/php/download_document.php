
<?php
require_once "db.php";

if (!isset($_GET['id'])) {
    die("No document ID provided");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT file_name, original_name
    FROM document
    WHERE document_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$doc = $stmt->get_result()->fetch_assoc();

if (!$doc) {
    die("Document not found in database");
}

$file = __DIR__ . "/../uploads/" . basename($doc['file_name']);

if (!is_file($file)) {
    error_log("Missing document: " . $file);
    die("File missing. Check the uploads folder.");
}

$downloadName = basename($doc['original_name']);

header("Content-Type: application/octet-stream");
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header("Content-Length: " . filesize($file));

readfile($file);
exit;
?>
