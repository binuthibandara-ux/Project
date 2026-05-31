<?php
include "db.php";

$service_id = $_GET['service_id'] ?? null;

if (!$service_id) {
    echo json_encode([]);
    exit;
}

$sql = "
SELECT 
    l.lawyer_id,
    l.consultation_fee,
    COALESCE(l.full_name, u.user_name) AS name
FROM lawyer l
JOIN user u ON u.user_id = l.user_id
JOIN lawyer_service ls ON ls.lawyer_id = l.lawyer_id
WHERE ls.service_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $service_id);
$stmt->execute();

$result = $stmt->get_result();

$lawyers = [];

while ($row = $result->fetch_assoc()) {
    $lawyers[] = $row;
}

echo json_encode($lawyers);
?>