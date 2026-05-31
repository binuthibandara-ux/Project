<?php
session_start();
header("Content-Type: application/json");
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["error" => "Invalid JSON"]);
    exit();
}

$user_id = $_SESSION['user_id'];

/* update client table */
$stmt1 = $conn->prepare("
    UPDATE client 
    SET first_name=?, last_name=?, mobile_no=?, address=? 
    WHERE user_id=?
");

$nameParts = explode(" ", trim($data['name']));
$first_name = $nameParts[0];
$last_name = $nameParts[1] ?? "";

$stmt1->bind_param(
    "ssssi",
    $first_name,
    $last_name,
    $data['phone'],
    $data['address'],
    $user_id
);

$stmt1->execute();

/* update email in user table */
$stmt2 = $conn->prepare("
    UPDATE user SET email=? WHERE user_id=?
");

$stmt2->bind_param("si", $data['email'], $user_id);
$stmt2->execute();

echo json_encode(["success" => true]);
?>