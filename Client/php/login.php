<?php
session_start();
include "db.php";
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header("Content-Type: application/json");

// read JSON input
$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(["status"=>"error","message"=>"Username and password required"]);
    exit();
}

// check user
$stmt = $conn->prepare("SELECT user_id, user_name, email, password_hash, role FROM user WHERE user_name=? AND status='Active'");

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password_hash'])) {
    echo json_encode(["status"=>"error","message"=>"Invalid username or password"]);
    exit();
}

// store user_id & role in session
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_name'] = $user['user_name'];
$_SESSION['role'] = $user['role'];
$_SESSION['login_time'] = time();

// ================= SAVE LOGIN NOTIFICATION =================
$login_time = date("Y-m-d H:i:s");
$message = "You logged in at $login_time";

$stmtNotify = $conn->prepare("
    INSERT INTO notifications (user_id, message, type) 
    VALUES (?, ?, 'system')
");

$stmtNotify->bind_param("is", $user['user_id'], $message);
$stmtNotify->execute();


// only for Clients: send OTP
if($user['role'] === 'Client') {

    // fetch client_id
    $stmt2 = $conn->prepare("SELECT client_id FROM client WHERE user_id=?");
    $stmt2->bind_param("i", $user['user_id']);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    $client = $res2->fetch_assoc();

    if (!$client) {
        echo json_encode(["status"=>"error","message"=>"Client not found"]);
        exit();
    }

    $client_id = $client['client_id'];

    // delete old OTPs
    $conn->query("DELETE FROM otp_verification WHERE client_id=$client_id AND is_used=0");

    // generate OTP
    $otp_code = rand(100000, 999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    // insert OTP into db
    $stmt3 = $conn->prepare("INSERT INTO otp_verification (client_id, otp_code, expiry_time) VALUES (?, ?, ?)");
    $stmt3->bind_param("iss", $client_id, $otp_code, $expiry);
    $stmt3->execute();

    // fetch email
   $userEmail = $user['email'];
    // send OTP email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'infojusticehub@gmail.com'; // Gmail
        $mail->Password   = 'hydugdtoplilkcme'; // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('infojusticehub@gmail.com', 'Justice Hub');
        $mail->addAddress($userEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code for Justice Hub';
        $mail->Body    = "Your OTP code is: <b>$otp_code</b>. It is valid for 10 minutes.";

        $mail->send();

        echo json_encode([
            "status" => "success",
            "role" => "Client",
            "message" => "OTP sent to your email",
            "next" => "/Project/Client/html/otp.html"
        ]);

    } catch (Exception $e) {
        echo json_encode(["status"=>"error","message"=>"Failed to send OTP email: ".$mail->ErrorInfo]);
    }

} else {
        // Lawyers/Admin go directly to their dashboard
        $nextPage = "/Project/Client/html/otp.html";

        if ($user['role'] === 'Lawyer') {
            $loginTimeText = date('M d, Y h:i A', $_SESSION['login_time']);
            $notificationMessage = "You logged in successfully at " . $loginTimeText;

            $notifyStmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'system')");
            $notifyStmt->bind_param("is", $user['user_id'], $notificationMessage);
            $notifyStmt->execute();

            $nextPage = "/Project/Lawyer/html/dashboard.html";
        } elseif ($user['role'] === 'Admin') {
            $nextPage = "/Project/Admin/html/adminstyle.html";
        }

        echo json_encode([
            "status" => "success",
            "role" => $user['role'],
            "next" => $nextPage
        ]);
}
?>