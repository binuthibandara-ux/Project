<?php
include "db.php";

header('Content-Type: application/json; charset=utf-8');

if (!isset($conn) || !$conn) {
    echo json_encode(["error" => "Database link failure"]);
    exit;
}

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "Missing parameter key ID"]);
    exit;
}

$id = intval($_GET['id']);


$tableCheck = $conn->query("SELECT COUNT(*) AS total FROM case_file");
$hasData = $tableCheck ? ($tableCheck->fetch_assoc()["total"] > 0) : false;

if ($hasData) {
    $sql = "SELECT 
                cf.case_id,
                CONCAT(c.first_name, ' ', c.last_name) AS client_name,
                l.full_name AS lawyer_name,
                s.service_name AS case_type,
                cf.status
            FROM case_file cf
            INNER JOIN appointment a ON cf.appointment_id = a.appointment_id
            INNER JOIN client c ON a.client_id = c.client_id
            INNER JOIN lawyer l ON a.lawyer_id = l.lawyer_id
            LEFT JOIN service s ON a.service_id = s.service_id
            WHERE cf.case_id = ?
            LIMIT 1";
} else {

    $sql = "SELECT 
                a.appointment_id AS case_id,
                CONCAT(c.first_name, ' ', c.last_name) AS client_name,
                l.full_name AS lawyer_name,
                s.service_name AS case_type,
                a.status
            FROM appointment a
            INNER JOIN client c ON a.client_id = c.client_id
            INNER JOIN lawyer l ON a.lawyer_id = l.lawyer_id
            LEFT JOIN service s ON a.service_id = s.service_id
            WHERE a.appointment_id = ?
            LIMIT 1";
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["error" => $conn->error]);
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo json_encode(["error" => "Target case file record could not be found"]);
} else {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
exit;
?>