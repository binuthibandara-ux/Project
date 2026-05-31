<?php
include "db.php";
header('Content-Type: application/json');

error_reporting(0); // hide warnings from breaking JSON

$district_id = $_GET['district_id'] ?? null;

if (!$district_id) {
    echo json_encode([]);
    exit;
}


$sql = "SELECT court_id, court_name 
        FROM court 
        WHERE city_id IN (
            SELECT city_id FROM city WHERE district_id = ?
        )";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["error" => "SQL prepare failed"]);
    exit;
}

$stmt->bind_param("i", $district_id);
$stmt->execute();

$result = $stmt->get_result();

$courts = [];

while ($row = $result->fetch_assoc()) {
    $courts[] = $row;
}

echo json_encode($courts);
?>