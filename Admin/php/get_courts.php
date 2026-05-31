<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once 'db.php';

if (!isset($conn)) {
    echo json_encode(["error" => "Database connection not found"]);
    exit();
}

$sql = "SELECT court_id, court_name FROM court ORDER BY court_name";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["error" => $conn->error]);
    exit();
}

$courts = [];

while ($row = $result->fetch_assoc()) {
    $courts[] = $row;
}

echo json_encode($courts);
exit();