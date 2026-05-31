<?php
session_start();
header("Content-Type: application/json");
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT client_id FROM client WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$client = $result->fetch_assoc();

if (!$client) {
    echo json_encode(["error" => "Client not found"]);
    exit();
}

$client_id = $client['client_id'];

$conn->begin_transaction();

try {

    /* delete client */
    $stmt1 = $conn->prepare("DELETE FROM client WHERE client_id = ?");
    $stmt1->bind_param("i", $client_id);
    $stmt1->execute();

    /* delete user */
    $stmt2 = $conn->prepare("DELETE FROM user WHERE user_id = ?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();

    session_destroy();

    $conn->commit();

    echo json_encode(["success" => true]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["error" => "Delete failed"]);
}
?>