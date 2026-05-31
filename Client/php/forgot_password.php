<?php
include 'db.php'; // database connection

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Get email from POST (FormData)
$email = $_POST['email'] ?? '';

if (!$email) {
    echo json_encode(['status' => 'error', 'message' => 'Email is required']);
    exit;
}

// Find user by email
$stmt = $conn->prepare("SELECT u.user_id, c.client_id FROM user u JOIN client c ON u.user_id=c.user_id WHERE u.email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email not found']);
    exit;
}

$user = $result->fetch_assoc();

// Generate 6-digit OTP
$otp = random_int(100000, 999999);
$expiry = date("Y-m-d H:i:s", strtotime('+10 minutes'));

// Save OTP in DB
$stmt = $conn->prepare("INSERT INTO otp_verification (client_id, otp_code, expiry_time) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE otp_code=?, expiry_time=?, is_used=0");
$stmt->bind_param("issss", $user['client_id'], $otp, $expiry, $otp, $expiry);
$stmt->execute();

// Send OTP via email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'infojusticehub@gmail.com';      
    $mail->Password = 'hydugdtoplilkcme';       
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('infojusticehub@gmail.com', 'Justice Hub');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Your Password Reset OTP';
    $mail->Body = "Hello,<br><br>
                   Your OTP to reset the password is: <b>$otp</b><br>
                   It expires in 10 minutes.<br><br>
                   Justice Hub";

    $mail->send();

    echo json_encode(['status'=>'success','message'=>'OTP sent to your email']);
} catch (Exception $e) {
    echo json_encode(['status'=>'error','message'=>'Failed to send OTP: '.$mail->ErrorInfo]);
}
?>