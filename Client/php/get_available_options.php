<?php

include "db.php"; 

header('Content-Type: application/json');

$options = [
    "lawyers" => [],
    "services" => [],
    "courts" => []
];


$stmt = $conn->query("SELECT lawyer_id, full_name FROM lawyer");
$options["lawyers"] = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $conn->query("SELECT service_id, service_name FROM service");
$options["services"] = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $conn->query("SELECT court_id, court_name FROM court");
$options["courts"] = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($options);
?>