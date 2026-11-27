<!-- <?php
header('Content-Type: application/json');

session_start();
require_once "db.php";



$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!isset($data['id'], $data['action'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing data.'
    ]);
    exit;
}

// Map actions to appointment statuses
$actionMap = [
    'approve'  => 'Approved',
    'cancel'   => 'Cancelled',
    'complete' => 'Completed'
];

$newStatus = $actionMap[$data['action']] ?? null;

if (!$newStatus) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid action type.'
    ]);
    exit;
}

try {

    // Update appointment status
    $stmt = $conn->prepare("
        UPDATE appointment
        SET status = ?
        WHERE appointment_id = ?
    ");

    $stmt->bind_param("si", $newStatus, $data['id']);

    if (!$stmt->execute()) {
        throw new Exception($stmt->error);
    }
    // Update existing case when appointment is completed/cancelled
if ($data['action'] === 'complete') {

    $updateCase = $conn->prepare("
        UPDATE lawyer_cases
        SET status = 'Case Closed'
        WHERE appointment_id = ?
    ");

    $updateCase->bind_param("i", $data['id']);
    $updateCase->execute();
}

if ($data['action'] === 'cancel') {

    $updateCase = $conn->prepare("
        UPDATE lawyer_cases
        SET status = 'Case Closed'
        WHERE appointment_id = ?
    ");

    $updateCase->bind_param("i", $data['id']);
    $updateCase->execute();
}

    // If approved, create a case automatically
    if ($data['action'] === 'approve') {

        // Check if case already exists
        $checkCase = $conn->prepare("
            SELECT id
            FROM lawyer_cases
            WHERE appointment_id = ?
        ");

        $checkCase->bind_param("i", $data['id']);
        $checkCase->execute();

        $existingCase = $checkCase->get_result();

        if ($existingCase->num_rows == 0) {

            // Get lawyer user_id
            $lawyerQuery = $conn->prepare("
                SELECT l.user_id,
                       l.full_name
                FROM appointment a
                JOIN lawyer l
                    ON a.lawyer_id = l.lawyer_id
                WHERE a.appointment_id = ?
            ");

            $lawyerQuery->bind_param("i", $data['id']);
            $lawyerQuery->execute();

            $lawyerData = $lawyerQuery->get_result()->fetch_assoc();

            if ($lawyerData) {

                $lawyerUserId = $lawyerData['user_id'];

                $caseTitle = "Case for Appointment #" . $data['id'];

                $insertCase = $conn->prepare("
                    INSERT INTO lawyer_cases
                    (
                        user_id,
                        appointment_id,
                        case_title,
                        status
                    )
                    VALUES
                    (
                        ?,
                        ?,
                        ?,
                        'Case Filed'
                    )
                ");

                $insertCase->bind_param(
                    "iis",
                    $lawyerUserId,
                    $data['id'],
                    $caseTitle
                );

                if (!$insertCase->execute()) {
                    throw new Exception(
                        "Case creation failed: " . $insertCase->error
                    );
                }
                
            } else {
                throw new Exception(
                    "Lawyer not found for appointment."
                );
            }
        }
    }

    echo json_encode([
        'success' => true,
        'message' => 'Appointment updated successfully.'
    ]);

} catch (Exception $e) {

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> -->


<?php
header('Content-Type: application/json');
session_start();

date_default_timezone_set('Asia/Colombo');
require_once "db.php";

require_once "../../PHPMailer/src/Exception.php";
require_once "../../PHPMailer/src/PHPMailer.php";
require_once "../../PHPMailer/src/SMTP.php";



$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!isset($data['id'], $data['action'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing data.'
    ]);
    exit;
}

$appointmentId = (int)$data['id'];

// Map actions to appointment statuses
$actionMap = [
    'approve'  => 'Approved',
    'cancel'   => 'Cancelled',
    'complete' => 'Completed'
];

$newStatus = $actionMap[$data['action']] ?? null;

if (!$newStatus) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid action type.'
    ]);
    exit;
}

try {

    // 1. Update appointment status
    $stmt = $conn->prepare("
        UPDATE appointment
        SET status = ?
        WHERE appointment_id = ?
    ");

    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("si", $newStatus, $appointmentId);

    if (!$stmt->execute()) {
        throw new Exception($stmt->error);
    }

    $stmt->close();


    // 2. Close the legal case and save completion date
    if ($data['action'] === 'complete') {

        $updateCase = $conn->prepare("
            UPDATE lawyer_cases
            SET
                status = 'Case Closed',
                closed_at = NOW()
            WHERE appointment_id = ?
        ");

        if (!$updateCase) {
            throw new Exception($conn->error);
        }

        $updateCase->bind_param("i", $appointmentId);

        if (!$updateCase->execute()) {
            throw new Exception($updateCase->error);
        }

        $updateCase->close();
    }


    // 3. If approved, create a case automatically
    if ($data['action'] === 'approve') {

        // Check if case already exists
        $checkCase = $conn->prepare("
            SELECT id
            FROM lawyer_cases
            WHERE appointment_id = ?
        ");

        if (!$checkCase) {
            throw new Exception($conn->error);
        }

        $checkCase->bind_param("i", $appointmentId);
        $checkCase->execute();

        $existingCase = $checkCase->get_result();

        if ($existingCase->num_rows == 0) {

            // Get lawyer user_id
            $lawyerQuery = $conn->prepare("
                SELECT l.user_id, l.full_name
                FROM appointment a
                JOIN lawyer l
                    ON a.lawyer_id = l.lawyer_id
                WHERE a.appointment_id = ?
            ");

            if (!$lawyerQuery) {
                throw new Exception($conn->error);
            }

            $lawyerQuery->bind_param("i", $appointmentId);
            $lawyerQuery->execute();

            $lawyerData = $lawyerQuery->get_result()->fetch_assoc();
            $lawyerQuery->close();

            if ($lawyerData) {

                $lawyerUserId = $lawyerData['user_id'];

                $caseTitle = "Case for Appointment #" . $appointmentId;

                $insertCase = $conn->prepare("
                    INSERT INTO lawyer_cases
                    (
                        user_id,
                        appointment_id,
                        case_title,
                        status
                    )
                    VALUES (?, ?, ?, 'Case Filed')
                ");

                if (!$insertCase) {
                    throw new Exception($conn->error);
                }

                $insertCase->bind_param(
                    "iis",
                    $lawyerUserId,
                    $appointmentId,
                    $caseTitle
                );

                if (!$insertCase->execute()) {
                    throw new Exception(
                        "Case creation failed: " . $insertCase->error
                    );
                }

                $insertCase->close();

            } else {
                throw new Exception("Lawyer not found for appointment.");
            }
        }

        $checkCase->close();
    }

     
// ======================================
// 4. SEND APPROVAL / CANCELLATION EMAIL
// ======================================

$emailSent = false;
$emailError = null;

if (in_array($data['action'], ['approve', 'cancel'], true)) {

    try {

        // Get client details
        $clientQuery = $conn->prepare("
            SELECT
                c.first_name,
                c.last_name,
                u.email,
                a.appointment_datetime
            FROM appointment a
            JOIN client c ON a.client_id = c.client_id
            JOIN user u ON c.user_id = u.user_id
            WHERE a.appointment_id = ?
        ");

        if (!$clientQuery) {
            throw new Exception($conn->error);
        }

        $clientQuery->bind_param("i", $appointmentId);
        $clientQuery->execute();

        $client = $clientQuery->get_result()->fetch_assoc();
        $clientQuery->close();

        if (!$client || empty($client['email'])) {
            throw new Exception("Client email address not found.");
        }

        $clientName = $client['first_name'] . " " . $client['last_name'];
        $clientEmail = $client['email'];

        $appointmentDate = date(
            "d M Y, h:i A",
            strtotime($client['appointment_datetime'])
        );

        // Configure email
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
   // Configure email
$mail = new \PHPMailer\PHPMailer\PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = getenv('JUSTICEHUB_EMAIL');
$mail->Password = getenv('JUSTICEHUB_EMAIL_PASSWORD');

if (empty($mail->Username) || empty($mail->Password)) {
    throw new \Exception("Email SMTP credentials are not configured.");
}

$mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

$mail->setFrom($mail->Username, 'Justice Hub');
$mail->addAddress($clientEmail, $clientName);

$mail->isHTML(true);

        // Select email content based on the action
        if ($data['action'] === 'approve') {

            $mail->Subject = 'Your Appointment Has Been Approved - Justice Hub';

            $heading = 'Appointment Approved!';
            $message = 'Good news! Your appointment has been approved by your lawyer.';
            $status = 'Approved';
            $statusColor = 'green';
            $closingMessage = 'Please be prepared for your appointment. If you have questions, contact your lawyer.';

        } else {

            $mail->Subject = 'Your Appointment Has Been Cancelled - Justice Hub';

            $heading = 'Appointment Cancelled';
            $message = 'We regret to inform you that your appointment has been cancelled by your lawyer.';
            $status = 'Cancelled';
            $statusColor = '#dc3545';
            $closingMessage = 'If you need another appointment, please contact your lawyer to arrange a new date.';
        }

        // Email HTML
        $safeName = htmlspecialchars($clientName, ENT_QUOTES, 'UTF-8');
        $safeDate = htmlspecialchars($appointmentDate, ENT_QUOTES, 'UTF-8');

        $mail->Body = "
            <div style='font-family:Arial; background:#f4f4f4; padding:30px;'>
                <div style='max-width:600px; margin:auto; background:white;
                            border-radius:10px; overflow:hidden;'>

                    <div style='background:#111; padding:25px; text-align:center;'>
                        <h1 style='color:#C9A24D;'>JUSTICE HUB</h1>
                        <p style='color:white;'>Legal Case Management System</p>
                    </div>

                    <div style='padding:30px; color:#333;'>

                        <h2 style='color:#B08A3C;'>$heading</h2>

                        <p>Dear $safeName,</p>

                        <p>$message</p>

                        <div style='background:#f8f8f8; padding:20px;'>
                            <h3>Appointment Details</h3>

                            <p><strong>Appointment ID:</strong> #$appointmentId</p>

                            <p><strong>Date and Time:</strong> $safeDate</p>

                            <p>
                                <strong>Status:</strong>
                                <span style='color:$statusColor;'>$status</span>
                            </p>
                        </div>

                        <p>$closingMessage</p>

                        <p>Thank you for using Justice Hub.</p>

                        <p>
                            Best regards,<br>
                            <strong>Justice Hub Team</strong>
                        </p>

                    </div>
                </div>
            </div>
        ";

        $mail->AltBody =
            "Dear $clientName,\n\n" .
            "$message\n\n" .
            "Appointment ID: #$appointmentId\n" .
            "Date and Time: $appointmentDate\n" .
            "Status: $status\n\n" .
            "$closingMessage\n\n" .
            "Justice Hub Team";

        $mail->send();
        $emailSent = true;

    } catch (\Throwable $e) {

        // Appointment status is already updated.
        // Keep the email error separate from the appointment update.
        $emailError = $e->getMessage();
    }
}

// ======================================
// 5. SEND JSON RESPONSE
// ======================================

$emailMessage = 'No email was required.';

if ($data['action'] === 'approve') {
    $emailMessage = $emailSent
        ? 'Approval email sent successfully.'
        : ($emailError ?? 'Approval email could not be sent.');
}

if ($data['action'] === 'cancel') {
    $emailMessage = $emailSent
        ? 'Cancellation email sent successfully.'
        : ($emailError ?? 'Cancellation email could not be sent.');
}

echo json_encode([
    'success' => true,
    'message' => 'Appointment updated successfully.',
    'email_sent' => $emailSent,
    'email_message' => $emailMessage
]);


  

} catch (Exception $e) {

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
