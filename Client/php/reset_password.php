<?php
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$otp = $data['otp'] ?? '';
$newPass = $data['newPass'] ?? '';

if(!$otp || !$newPass){
    echo json_encode(['status'=>'error','message'=>'OTP and new password are required']);
    exit;
}


$stmt = $conn->prepare("SELECT client_id, is_used, expiry_time FROM otp_verification WHERE otp_code=?");
$stmt->bind_param("s", $otp);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo json_encode(['status'=>'error','message'=>'Invalid OTP']);
    exit;
}

$record = $result->fetch_assoc();
if($record['is_used']){
    echo json_encode(['status'=>'error','message'=>'OTP already used']);
    exit;
}
if(strtotime($record['expiry_time']) < time()){
    echo json_encode(['status'=>'error','message'=>'OTP expired']);
    exit;
}

// Hash new password
$hashedPass = password_hash($newPass, PASSWORD_DEFAULT);

// Update password in user table
$stmt = $conn->prepare("UPDATE user u JOIN client c ON u.user_id=c.user_id SET u.password_hash=? WHERE c.client_id=?");
$stmt->bind_param("si", $hashedPass, $record['client_id']);
$stmt->execute();

// Mark OTP as used
$stmt = $conn->prepare("UPDATE otp_verification SET is_used=1 WHERE client_id=?");
$stmt->bind_param("i", $record['client_id']);
$stmt->execute();

echo json_encode(['status'=>'success','message'=>'Password reset successfully!']);
?>