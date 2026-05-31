<?php
session_start();
include("../includes/db.php");

$client_id = $_SESSION['client_id'];

$sql = "SELECT full_name, email, phone, nic, address FROM client WHERE client_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data);
?>