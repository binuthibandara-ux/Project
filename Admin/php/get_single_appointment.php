<?php
include "db.php";
header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "Missing identification parameter ID"]);
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT 
            a.appointment_id,
            CONCAT(c.first_name, ' ', c.last_name) AS client_name,
            l.full_name AS lawyer_name,
            DATE(a.appointment_datetime) AS appointment_date,
            a.status
        FROM appointment a
        LEFT JOIN client c ON a.client_id = c.client_id
        LEFT JOIN lawyer l ON a.lawyer_id = l.lawyer_id
        WHERE a.appointment_id = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["error" => "SQL Preparation Failed: " . $conn->error]);
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo json_encode(["error" => "No record found matching this appointment ID."]);
} else {
    $data['status'] = !empty($data['status']) ? $data['status'] : 'Pending';
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
?>