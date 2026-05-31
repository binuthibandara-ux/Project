<?php
$conn = new mysqli("localhost", "root", "", "legal_system");

if ($conn->connect_error) {
    die("Connection failed");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM lawyer WHERE lawyer_id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}
?>