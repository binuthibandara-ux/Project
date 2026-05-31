<?php
$conn = new mysqli("localhost", "root", "", "legal_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name     = trim($_POST['full_name']);
    $email         = trim($_POST['email']);
    $username      = trim($_POST['username']);
    $phone         = trim($_POST['phone']);
    $address       = trim($_POST['address']);
    $qualification = trim($_POST['qualification']);
    $experience    = (int) $_POST['experience'];
    $fee           = (float) $_POST['fee'];
    $practice_area_id = (int) $_POST['practice_area']; // service_id
    $court_id      = (int) $_POST['court'];         // court_id


   
    if (
    empty($full_name) || empty($email) || empty($username) || empty($phone) ||
    empty($address) || empty($qualification) ||
    $experience <= 0 || $fee <= 0 ||
    $practice_area_id <= 0 || $court_id <= 0
)
    {
        die("All fields are required");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    //  Check email uniqueness
    $check = $conn->prepare("SELECT user_id FROM user WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("Email already exists");
    }

    //  Generate password
    $temp_password = rand(100000, 999999);
    $hashed_password = password_hash($temp_password, PASSWORD_DEFAULT);

    //  Insert into user table
    $user_stmt = $conn->prepare("
        INSERT INTO user (user_name, email, password_hash, role)
        VALUES (?, ?, ?, 'lawyer')
    ");
    $user_stmt->bind_param("sss", $username, $email, $hashed_password);
    $user_stmt->execute();

    $user_id = $user_stmt->insert_id;

    //  Upload photo
    $photo_name = "default.png";

    if (!empty($_FILES['profile_photo']['name'])) {
        $upload_dir = "../uploads/";

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $photo_name = time() . "_" . basename($_FILES["profile_photo"]["name"]);
        $target_file = $upload_dir . $photo_name;

        move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file);
    }

    //  Insert into lawyer table
$stmt = $conn->prepare("
INSERT INTO lawyer 
(user_id, full_name, address, phone_no, qualification, experience_years, consultation_fee)
VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("issssid",
    $user_id,
    $full_name,
    $address,
    $phone_no,        
    $qualification,
    $experience,   
    $fee
);

    if ($stmt->execute()) {

        $lawyer_id = $stmt->insert_id;

        //  Insert court (FOREIGN KEY)
        $court_stmt = $conn->prepare("
            INSERT INTO lawyer_court (lawyer_id, court_id)
            VALUES (?, ?)
        ");
        $court_stmt->bind_param("ii", $lawyer_id, $court_id);
        $court_stmt->execute();

        //  Insert service (FOREIGN KEY)
        $service_stmt = $conn->prepare("
            INSERT INTO lawyer_service (lawyer_id, service_id)
            VALUES (?, ?)
        ");
        $service_stmt->bind_param("ii", $lawyer_id, $practice_area_id);
        $service_stmt->execute();

        //  Send email
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'infojusticehub@gmail.com';
            $mail->Password = 'hydugdtoplilkcme'; //  replace safely
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('infojusticehub@gmail.com', 'Justice Hub');
            $mail->addAddress($email, $full_name);

            $mail->isHTML(true);
            $mail->Subject = "Lawyer Account Created";
            $mail->Body = "
                Hello <b>$full_name</b><br><br>
                Your account has been created.<br><br>
                <b>Username:</b> $username <br>
                <b>Password:</b> $temp_password <br><br>
                Please change your password after login.
            ";

            $mail->send();

        } catch (Exception $e) {
            echo "Email Error: " . $mail->ErrorInfo;
        }

        //  Redirect after success
        header("Location: ../html/ManageLawyers.html?success=1");
        exit();

    } else {
        echo "Error: " . $stmt->error;
    }
}
?>