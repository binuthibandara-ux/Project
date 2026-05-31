<?php
session_start();
include "db.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON",
        "raw" => $raw
    ]);
    exit;
}

//  Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

//  Get client from session
$client_id = $_SESSION['client_id'] ?? null;

if (!$client_id) {
    echo json_encode([
        "status" => "error",
        "message" => "You must be logged in"
    ]);
    exit;
}

//  Get data safely
$lawyer_id = $data['lawyer_id'] ?? null;
$service_id = $data['service_id'] ?? null;
$court_id = $data['court_id'] ?? null;
$datetime = $data['appointment_datetime'] ?? null;

if (empty($lawyer_id) || empty($service_id) || empty($court_id) || empty($datetime)) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields",
        "debug" => $data
    ]);
    exit;
}

//  Extract date
$appointment_date = $datetime;

// =====================================================
//  CHECK LAWYER AVAILABILITY
// =====================================================
$availability_query = "SELECT * FROM lawyer_availability 
WHERE lawyer_id = ? 
AND available_date = ? 
AND is_available = 1";

$stmt = $conn->prepare($availability_query);
$stmt->bind_param("is", $lawyer_id, $appointment_date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Lawyer is not available on this date"
    ]);
    exit;
}

$availability = $result->fetch_assoc();


// =====================================================
//  INSERT BOOKING
// =====================================================
$insert = "INSERT INTO appointment 
(client_id, lawyer_id, service_id, court_id, appointment_datetime, status) 
VALUES (?, ?, ?, ?, ?, 'Pending')";

$stmt3 = $conn->prepare($insert);
$stmt3->bind_param("iiiis", $client_id, $lawyer_id, $service_id, $court_id, $datetime);

if ($stmt3->execute()) {
    // Get the newly inserted appointment ID
    $appointment_id = $conn->insert_id;

    // Notify assigned lawyer when a client books a new appointment.
    $lawyer_user_id = null;
    $client_name = 'A client';
    $service_name = 'Legal Service';

    $lawyer_user_query = "SELECT user_id FROM lawyer WHERE lawyer_id = ? LIMIT 1";
    $lawyer_user_stmt = $conn->prepare($lawyer_user_query);
    if ($lawyer_user_stmt) {
        $lawyer_user_stmt->bind_param("i", $lawyer_id);
        $lawyer_user_stmt->execute();
        $lawyer_user_result = $lawyer_user_stmt->get_result();
        $lawyer_user_row = $lawyer_user_result ? $lawyer_user_result->fetch_assoc() : null;
        if (!empty($lawyer_user_row['user_id'])) {
            $lawyer_user_id = (int) $lawyer_user_row['user_id'];
        }
        $lawyer_user_stmt->close();
    }

    $client_name_query = "SELECT COALESCE(CONCAT(c.first_name, ' ', c.last_name), u.user_name, 'A client') AS client_name
                          FROM client c
                          LEFT JOIN user u ON u.user_id = c.user_id
                          WHERE c.client_id = ?
                          LIMIT 1";
    $client_name_stmt = $conn->prepare($client_name_query);
    if ($client_name_stmt) {
        $client_name_stmt->bind_param("i", $client_id);
        $client_name_stmt->execute();
        $client_name_result = $client_name_stmt->get_result();
        $client_name_row = $client_name_result ? $client_name_result->fetch_assoc() : null;
        if (!empty($client_name_row['client_name'])) {
            $client_name = trim($client_name_row['client_name']);
        }
        $client_name_stmt->close();
    }

    $service_name_query = "SELECT COALESCE(service_name, 'Legal Service') AS service_name FROM service WHERE service_id = ? LIMIT 1";
    $service_name_stmt = $conn->prepare($service_name_query);
    if ($service_name_stmt) {
        $service_name_stmt->bind_param("i", $service_id);
        $service_name_stmt->execute();
        $service_name_result = $service_name_stmt->get_result();
        $service_name_row = $service_name_result ? $service_name_result->fetch_assoc() : null;
        if (!empty($service_name_row['service_name'])) {
            $service_name = trim($service_name_row['service_name']);
        }
        $service_name_stmt->close();
    }

    if ($lawyer_user_id) {
        $notification_message = $client_name . ' booked appointment #' . $appointment_id . ' for ' . $service_name . ' on ' . date('d M Y', strtotime($appointment_date)) . '.';
        $notification_type = 'appointment';

        $notify_query = "INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)";
        $notify_stmt = $conn->prepare($notify_query);
        if ($notify_stmt) {
            $notify_stmt->bind_param("iss", $lawyer_user_id, $notification_message, $notification_type);
            $notify_stmt->execute();
            $notify_stmt->close();
        }
    }

    echo json_encode([
        "status" => "success",
        "message" => "Appointment booked successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error"
    ]);
}

$stmt->close();
$stmt3->close();
$conn->close();
?>