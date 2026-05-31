<?php
include "db.php";

header('Content-Type: application/json; charset=utf-8');

if (!isset($conn) || !$conn) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

if (isset($_GET['count']) && $_GET['count'] == 1) {
    // Check if case_file table has entries
    $check = $conn->query("SELECT COUNT(*) AS total FROM case_file");
    $row = $check->fetch_assoc();
    
    if ((int)$row["total"] > 0) {
        echo json_encode(["total" => (int)$row["total"]]);
    } else {
        // Fallback calculation: use active approved appointments
        $fallback = $conn->query("SELECT COUNT(*) AS total FROM appointment WHERE status IN ('Approved', 'Completed')");
        $fallbackRow = $fallback->fetch_assoc();
        echo json_encode(["total" => (int)$fallbackRow["total"]]);
    }
    exit;
}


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
            ORDER BY cf.case_id DESC";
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
            WHERE a.status IN ('Approved', 'Completed')
            ORDER BY a.appointment_id DESC";
}

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["error" => $conn->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
exit;
?>