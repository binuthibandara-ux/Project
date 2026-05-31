<?php

$conn = new mysqli("localhost", "root", "", "legal_system");

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE lawyer SET status=? WHERE lawyer_id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $id);

$stmt->execute();

echo "success";

$stmt->close();
$conn->close();

?>