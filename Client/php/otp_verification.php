<?php
session_start();
include "db.php";
header("Content-Type: application/json");


$data = json_decode(file_get_contents("php://input"), true);
$otp_input = trim($data['otp'] ?? '');

if (!$otp_input) {
    echo json_encode(["status"=>"error","message"=>"OTP is required"]);
    exit();
}

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode(["status"=>"error","message"=>"User not logged in"]);
    exit();
}

// fetch client_id
$stmt = $conn->prepare("SELECT client_id FROM client WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$client = $res->fetch_assoc();

if (!$client) {
    echo json_encode(["status"=>"error","message"=>"Client not found"]);
    exit();
}

$client_id = $client['client_id'];

// check OTP
$stmt2 = $conn->prepare("SELECT otp_id, expiry_time FROM otp_verification WHERE client_id=? AND otp_code=? AND is_used=0");
$stmt2->bind_param("is", $client_id, $otp_input);
$stmt2->execute();
$res2 = $stmt2->get_result();
$otp = $res2->fetch_assoc();

if (!$otp) {
    echo json_encode(["status"=>"error","message"=>"Invalid OTP"]);
    exit();
}

// check expiry
if (strtotime($otp['expiry_time']) < time()) {
    echo json_encode(["status"=>"error","message"=>"OTP expired"]);
    exit();
}

// mark OTP used
$stmt3 = $conn->prepare("UPDATE otp_verification SET is_used=1 WHERE otp_id=?");
$stmt3->bind_param("i", $otp['otp_id']);
$stmt3->execute();
$_SESSION['client_id'] = $client_id;

$_SESSION['login_time'] = date("Y-m-d h:i A");
// success
echo json_encode(["status"=>"success","message"=>"OTP verified, login complete"]);
?>