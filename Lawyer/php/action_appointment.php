
<?php
header('Content-Type: application/json');
session_start();

date_default_timezone_set('Asia/Colombo');

require_once __DIR__ . "/db.php";

require_once __DIR__ . "/../../PHPMailer/src/Exception.php";
require_once __DIR__ . "/../../PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/../../PHPMailer/src/SMTP.php";




$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data) || !isset($data['id'], $data['action'])) {

    error_log("Appointment request error: " . $rawInput);

    echo json_encode([
        'success' => false,
        'message' => 'Missing data.'
    ]);

    exit;
}

$appointmentId = (int)$data['id'];

if ($appointmentId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid appointment ID.'
    ]);
    exit;
}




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

    if ($stmt->affected_rows === 0) {
        $stmt->close();

        $checkAppointment = $conn->prepare("
            SELECT appointment_id
            FROM appointment
            WHERE appointment_id = ?
        ");

        $checkAppointment->bind_param("i", $appointmentId);
        $checkAppointment->execute();

        $appointmentExists = $checkAppointment->get_result()->num_rows > 0;

        $checkAppointment->close();

        if (!$appointmentExists) {
            throw new Exception("Appointment not found.");
        }
    }

    $stmt->close();


    
    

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


   

    if ($data['action'] === 'approve') {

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

        if ($existingCase->num_rows === 0) {

            $lawyerQuery = $conn->prepare("
                SELECT l.user_id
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

            if (!$lawyerData) {
                $checkCase->close();
                throw new Exception("Lawyer not found for appointment.");
            }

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
                $checkCase->close();
                throw new Exception($conn->error);
            }

            $insertCase->bind_param(
                "iis",
                $lawyerUserId,
                $appointmentId,
                $caseTitle
            );

            if (!$insertCase->execute()) {
                $error = $insertCase->error;
                $insertCase->close();
                $checkCase->close();

                throw new Exception("Case creation failed: " . $error);
            }

            $insertCase->close();
        }

        $checkCase->close();
    }


    // ======================================
    // 6. SEND APPROVAL / CANCELLATION EMAIL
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
                JOIN client c
                    ON a.client_id = c.client_id
                JOIN user u
                    ON c.user_id = u.user_id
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


            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);


            // SMTP Configuration

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;


            // Gmail SMTP Configuration

           $mail->Username = 'infojusticehub@gmail.com';
           $mail->Password = 'hydugdtoplilkcme';
            
            $mail->SMTPSecure =
                \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port = 587;


            // Sender and receiver

            $mail->setFrom(
                $mail->Username,
                'Justice Hub'
            );

            $mail->addAddress($clientEmail, $clientName);


            

            if ($data['action'] === 'approve') {

                $mail->Subject =
                    'Your Appointment Has Been Approved - Justice Hub';

                $heading = 'Appointment Approved!';

                $message =
                    'We are pleased to inform you that your appointment has been approved by your lawyer.';

                $status = 'Approved';

                $statusColor = 'green';

                $closingMessage =
                    'Please be prepared for your appointment. If you have questions, contact your lawyer.';

            } else {

                $mail->Subject =
                    'Your Appointment Has Been Cancelled - Justice Hub';

                $heading = 'Appointment Cancelled';

                $message =
                    'We regret to inform you that your appointment has been cancelled by your lawyer.';

                $status = 'Cancelled';

                $statusColor = '#dc3545';

                $closingMessage =
                    'If you need another appointment, please contact your lawyer to arrange a new date.';
            }


           

            $safeName = htmlspecialchars(
                $clientName,
                ENT_QUOTES,
                'UTF-8'
            );

            $safeDate = htmlspecialchars(
                $appointmentDate,
                ENT_QUOTES,
                'UTF-8'
            );

            $mail->isHTML(true);

            $mail->Body = "

                <div style='font-family:Arial, sans-serif;
                            background:#f4f4f4;
                            padding:30px;'>

                    <div style='max-width:600px;
                                margin:auto;
                                background:#ffffff;
                                border-radius:10px;
                                overflow:hidden;'>

                        <div style='background:#111111;
                                    padding:25px;
                                    text-align:center;'>

                            <h1 style='color:#C9A24D; margin:0;'>
                                JUSTICE HUB
                            </h1>

                            <p style='color:#ffffff;'>
                                Legal Case Management System
                            </p>

                        </div>

                        <div style='padding:30px; color:#333333;'>

                            <h2 style='color:#B08A3C;'>
                                $heading
                            </h2>

                            <p>Dear $safeName,</p>

                            <p>$message</p>

                            <div style='background:#f8f8f8;
                                        padding:20px;
                                        border-left:4px solid #C9A24D;
                                        border-radius:5px;'>

                                <h3>Appointment Details</h3>

                                <p>
                                    <strong>Appointment ID:</strong>
                                    #$appointmentId
                                </p>

                                <p>
                                    <strong>Date and Time:</strong>
                                    $safeDate
                                </p>

                                <p>
                                    <strong>Status:</strong>

                                    <span style='color:$statusColor;
                                                 font-weight:bold;'>
                                        $status
                                    </span>
                                </p>

                            </div>

                            <p>$closingMessage</p>

                            <p>
                                Thank you for choosing Justice Hub.
                            </p>

                            <p>
                                Best regards,<br>
                                <strong>Justice Hub Team</strong>
                            </p>

                        </div>

                        <div style='background:#111111;
                                    padding:15px;
                                    text-align:center;
                                    color:#cccccc;'>

                            <small>
                                © " . date('Y') . "
                                Justice Hub. All rights reserved.
                            </small>

                        </div>

                    </div>

                </div>

            ";


            // Plain text email

            $mail->AltBody =
                "Dear $clientName,\n\n" .
                "$message\n\n" .
                "Appointment ID: #$appointmentId\n" .
                "Date and Time: $appointmentDate\n" .
                "Status: $status\n\n" .
                "$closingMessage\n\n" .
                "Best regards,\n" .
                "Justice Hub Team";


           

            $mail->send();

            $emailSent = true;

        } catch (\Throwable $e) {

            // Keep appointment update even if email fails.

            $emailError = $e->getMessage();

            error_log("Justice Hub email error: " . $emailError);
        }
    }


   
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


} catch (\Throwable $e) {

    error_log("Appointment action error: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

?>
