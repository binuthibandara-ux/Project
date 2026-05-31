<?php
include "db.php";

header('Content-Type: application/json; charset=utf-8');

/* CONNECTION GUARD */
if (!$conn) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit;
}

/* METHOD PROTECTION */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
    exit;
}

/* PARAMETER VALIDATION GUARD */
if (!isset($_POST['appointment_id']) || !isset($_POST['appointment_date']) || !isset($_POST['status'])) {
    echo json_encode(["success" => false, "error" => "Required data parameters are missing"]);
    exit;
}

$id = intval($_POST['appointment_id']);
$date = $_POST['appointment_date'];
$status = trim($_POST['status']);


$formatted_date = str_replace("T", " ", $date) . ":00";


$sql = "UPDATE appointment 
        SET appointment_datetime = ?, status = ? 
        WHERE appointment_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["success" => false, "error" => $conn->error]);
    exit;
}


$stmt->bind_param("ssi", $formatted_date, $status, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>