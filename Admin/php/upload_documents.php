


<?php
session_start();
include "db.php";

require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;


// ======================================
// 1. GET SELECTED CLIENT AND CASE
// ======================================

$client_id = filter_input(INPUT_POST, "client_id", FILTER_VALIDATE_INT);
$case_id = filter_input(INPUT_POST, "case_id", FILTER_VALIDATE_INT);

if (!$client_id || !$case_id) {
    die("Please select a valid client and case.");
}


// ======================================
// 2. GET VERIFIED CASE DETAILS
// ======================================

$sql = "
    SELECT
        CONCAT(c.first_name, ' ', c.last_name) AS client_name,
        u.email,
        COALESCE(l.full_name, 'Not Assigned') AS lawyer_name,
        COALESCE(s.service_name, 'Not Specified') AS practice_area

    FROM lawyer_cases lc

    INNER JOIN appointment a
        ON lc.appointment_id = a.appointment_id

    INNER JOIN client c
        ON a.client_id = c.client_id

    INNER JOIN user u
        ON c.user_id = u.user_id

    LEFT JOIN lawyer l
        ON lc.user_id = l.user_id

    LEFT JOIN service s
        ON a.service_id = s.service_id

    WHERE lc.id = ?
    AND c.client_id = ?
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database query error: " . $conn->error);
}

$stmt->bind_param("ii", $case_id, $client_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid case selected for this client.");
}

$caseDetails = $result->fetch_assoc();
$stmt->close();

$email = $caseDetails["email"];
$lawyer_name = $caseDetails["lawyer_name"];
$practice_area = $caseDetails["practice_area"];

$description = trim($_POST["description"] ?? "");




// ======================================
// 3. UPLOAD DOCUMENT
// ======================================

if (!isset($_FILES['document']) ||
    $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
    die("Please select a valid document.");
}

$file = $_FILES['document'];

$allowedExtensions = ['pdf', 'doc', 'docx'];

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions, true)) {
    die("Only PDF, DOC and DOCX files are allowed.");
}

if ($file['size'] > 10 * 1024 * 1024) {
    die("File size must not exceed 10 MB.");
}

$uploadDirectory = "../uploads/";

if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

$fileName = bin2hex(random_bytes(16)) . "." . $extension;
$path = $uploadDirectory . $fileName;

if (!move_uploaded_file($file['tmp_name'], $path)) {
    die("File upload failed.");
}


// ======================================
// 4. GENERATE TOKEN AND EXPIRY
// ======================================

$token = bin2hex(random_bytes(16));

$expiry = date("Y-m-d H:i:s", strtotime("+30 days"));


// ======================================
// 5. SAVE DOCUMENT DETAILS
// ======================================

$stmt = $conn->prepare("
    INSERT INTO case_documents
    (case_id, lawyer_name, practice_area, file_name,
     email, description, token, expiry_date)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isssssss",
    $case_id,
    $lawyer_name,
    $practice_area,
    $fileName,
    $email,
    $description,
    $token,
    $expiry
);

if (!$stmt->execute()) {
    unlink($path);
    die("Unable to save document details.");
}

$stmt->close();


// ======================================
// 6. EXISTING QR CODE SYSTEM
// ======================================

$lawyerLink = "http://localhost/Justice-Hub/Lawyer/php/view_case.php?token=$token";

$downloadLink = "http://localhost/Justice-Hub/Client/php/download.php?token=$token";

$qr = "https://quickchart.io/qr?text=" . urlencode($lawyerLink) . "&size=200";


// ======================================
// 7. SEND EMAIL USING PHPMAILER
// ======================================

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
    $mail->Subject = "Case Document Uploaded";

    $mail->Body = "
        <h3>New Case Document</h3>
        <p>Client: " . htmlspecialchars($caseDetails['client_name']) . "</p>
        <p>Lawyer: " . htmlspecialchars($lawyer_name) . "</p>
        <p>Practice Area: " . htmlspecialchars($practice_area) . "</p>
        <p><a href='$downloadLink'>Download Document</a></p>
        <p>QR Code:</p>
        <img src='$qr' alt='QR Code'>
        <p>Valid for 30 days</p>
    ";

    $mail->send();

    header("Location: ../html/adminstyle.html?success=1");
    exit();

} catch (Exception $e) {

    echo "Document saved, but email could not be sent.";
    echo $mail->ErrorInfo;
}

?>
