<?php
include('db.php');
header('Content-Type: application/json');

$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM lawyer 
        WHERE full_name LIKE ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

$searchParam = "%$search%";
$stmt->bind_param("s", $searchParam);

$stmt->execute();
$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

$stmt->close();
$conn->close();
?>