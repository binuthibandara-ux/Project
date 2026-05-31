<?php

$conn = new mysqli("localhost", "root", "", "legal_system");

header('Content-Type: application/json; charset=utf-8');


if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

if (isset($_GET['count'])) {

    $result = $conn->query("SELECT COUNT(*) AS total FROM lawyer");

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


$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT 
            lawyer_id, 
            full_name, 
            phone_no, 
            qualification, 
            experience_years, 
            consultation_fee, 
            status
        FROM lawyer
        WHERE full_name LIKE ?";

$params = ["%" . $search . "%"];
$types = "s";


if (!empty($status)) {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}


$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["error" => $conn->error]);
    exit;
}


$stmt->bind_param($types, ...$params);


$stmt->execute();
$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {

    if (!$row['status']) {
        $row['status'] = 'Pending';
    }

    $data[] = $row;
}


echo json_encode($data, JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();

?>