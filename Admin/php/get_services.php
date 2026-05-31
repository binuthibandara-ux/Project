<?php
include 'db.php';

$sql = "SELECT service_id, service_name, category FROM service ORDER BY category";

$result = $conn->query($sql);

$services = [];

while($row = $result->fetch_assoc()){
    $services[] = $row;
}

echo json_encode($services);
?>