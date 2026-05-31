<?php
header('Content-Type: application/json');
include 'db.php';

$province_id = isset($_GET['province_id']) ? (int)$_GET['province_id'] : 0;
if (!$province_id) {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("SELECT district_id, district_name FROM district WHERE province_id = ? ORDER BY district_name");
$stmt->bind_param("i", $province_id);
$stmt->execute();
$res = $stmt->get_result();
$out = [];
while ($row = $res->fetch_assoc()) $out[] = $row;
echo json_encode($out);
?>
