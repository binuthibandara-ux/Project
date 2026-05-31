<?php
session_start();
include "db.php";

require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

$case_id = $_POST['case_id'];
$email = $_POST['email'];
$practice_area = $_POST['practice_area'];

$file = $_FILES['document'];
$fileName = time() . "_" . $file['name'];
$path = "../uploads/" . $fileName;

if (!move_uploaded_file($file['tmp_name'], $path)) {
    die("File upload failed");
}

$token = bin2hex(random_bytes(16));

$expiry = date("Y-m-d H:i:s", strtotime("+30 days"));

$stmt = $conn->prepare("INSERT INTO case_documents (case_id, file_name, token, expiry_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $case_id, $fileName, $token, $expiry);
$stmt->execute();


$lawyerLink = "http://localhost/Justice-Hub/Lawyer/php/view_case.php?token=$token";

$downloadLink = "http://localhost/Justice-Hub/Client/php/download.php?token=$token";


$qr = "https://quickchart.io/qr?text=" . urlencode($lawyerLink) . "&size=200";
$mail = new PHPMailer(true);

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
$mail->Subject = "Case Document Uploaded";
$mail->Body = "
<h3>New Case Document</h3>
<p>Practice Area: $practice_area</p>
<p><a href='$downloadLink'>Download Document</a></p>
<p>QR Code:</p>
<img src='$qr'>
<p>Valid for 30 days</p>
";

$mail->send();


header("Location: ../html/adminstyle.html?success=1");
exit();
?>