<?php
header('Content-Type: application/json');
include 'db.php';

$lawyer_id = isset($_GET['lawyer_id']) ? (int)$_GET['lawyer_id'] : 0;

if (!$lawyer_id) {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("SELECT available_date FROM lawyer_availability WHERE lawyer_id = ? AND is_available = 1 AND available_date >= CURDATE() ORDER BY available_date ASC");
$stmt->bind_param("i", $lawyer_id);
$stmt->execute();
$result = $stmt->get_result();

$dates = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = $row;
}

echo json_encode($dates);
?>
