<?php

$conn = new mysqli("localhost", "root", "", "legal_system");

header('Content-Type: application/json');

$id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM lawyer WHERE lawyer_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

echo json_encode($result->fetch_assoc());

$stmt->close();
$conn->close();

?>