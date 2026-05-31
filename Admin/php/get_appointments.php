<?php
include "db.php";

header('Content-Type: application/json; charset=utf-8');

if (!$conn) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}


if (isset($_GET['count'])) {

    $result = $conn->query("SELECT COUNT(*) AS total FROM appointment");

    if (!$result) {
        echo json_encode(["error" => $conn->error]);
        exit;
    }

    $row = $result->fetch_assoc();

    echo json_encode([
        "total" => (int)$row["total"]
    ]);

    exit;
}


$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$sql = "SELECT 
            a.appointment_id,
            CONCAT(c.first_name, ' ', c.last_name) AS client_name,
            l.full_name AS lawyer_name,
            DATE(a.appointment_datetime) AS appointment_date,
            a.status
        FROM appointment a
        INNER JOIN client c ON a.client_id = c.client_id
        INNER JOIN lawyer l ON a.lawyer_id = l.lawyer_id
        WHERE 1=1";

$params = [];
$types = "";

/* SEARCH FILTER */
if (!empty($search)) {
    $sql .= " AND (
        c.first_name LIKE ? OR 
        c.last_name LIKE ? OR 
        l.full_name LIKE ?
    )";

    $searchParam = "%" . $search . "%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}


if (!empty($status)) {
    $sql .= " AND a.status = ?";
    $params[] = $status;
    $types .= "s";
}


$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["error" => $conn->error]);
    exit;
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $row['status'] = $row['status'] ?? 'Pending';
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>