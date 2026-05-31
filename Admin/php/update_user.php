<?php
$conn = new mysqli("localhost", "root", "", "legal_system");

$id = $_POST['user_id'];
$name = $_POST['user_name'];
$email = $_POST['email'];
$role = $_POST['role'];

$sql = "UPDATE user SET user_name=?, email=?, role=? WHERE user_id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $name, $email, $role, $id);

$stmt->execute();

header("Location: ../html/ManageUsers.html?updated=1");
?>