<?php
header('Content-Type: application/json');
include 'db.php';

$res = $conn->query("SELECT province_id, province_name FROM province ORDER BY province_name");
$out = [];
while ($row = $res->fetch_assoc()) $out[] = $row;
echo json_encode($out);
?>
