<?php
include "db.php";

if (!isset($_GET['token'])) {
    die("Invalid token");
}

$token = $_GET['token'];

$query = "SELECT * FROM case_documents WHERE token = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $token);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("File not found");
}

$row = $result->fetch_assoc();

$file = "../../Admin/uploads/" . $row['file_name'];

if (!file_exists($file)) {
    die("File missing");
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
readfile($file);
exit;
?>