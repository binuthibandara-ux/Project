<?php
include "db.php";

$token = $_GET['token'];

$stmt = $conn->prepare("SELECT * FROM caes_documents WHERE token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

$doc = $result->fetch_assoc();

if (!$doc) {
    die("Invalid link");
}

if (strtotime($doc['expiry_date']) < time()) {
    die("Link expired");
}

$file = "../uploads/" . $doc['file_name'];

if (file_exists($file)) {
    header("Content-Disposition: attachment; filename=" . basename($file));
    readfile($file);
} else {
    echo "File not found";
}
?>