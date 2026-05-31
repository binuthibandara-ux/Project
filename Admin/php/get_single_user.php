<?php
$conn = new mysqli("localhost", "root", "", "legal_system");

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM user WHERE user_id=$id");

echo json_encode($result->fetch_assoc());
?>