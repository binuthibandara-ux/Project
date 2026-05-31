<?php
error_reporting(0);
ini_set('display_errors', 0);

header("Content-Type: application/json");
session_start();

require $_SERVER['DOCUMENT_ROOT'] . "/Project/php/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode(["success" => false, "error" => "Invalid JSON"]);
    exit;
}

$currentPassword = $data['currentPassword'] ?? '';
$newPassword = $data['newPassword'] ?? '';

$userId = $_SESSION['client_id'] ?? null;

if (!$userId) {
    echo json_encode(["success" => false, "error" => "Not logged in"]);
    exit;
}

$stmt = $conn->prepare("SELECT client_password FROM client WHERE client_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "error" => "User not found"]);
    exit;
}

$row = $result->fetch_assoc();

if (!password_verify($currentPassword, $row['client_password'])) {
    echo json_encode(["success" => false, "error" => "Wrong password"]);
    exit;
}

$newHash = password_hash($newPassword, PASSWORD_DEFAULT);

$update = $conn->prepare("UPDATE client SET client_password=? WHERE client_id=?");
$update->bind_param("si", $newHash, $userId);

if ($update->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => "Update failed"]);
}
?>