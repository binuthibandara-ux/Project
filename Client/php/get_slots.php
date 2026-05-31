<?php
include "db.php";

$lawyer_id = $_GET['lawyer_id'] ?? null;
$date = $_GET['date'] ?? null;

if (!$lawyer_id || !$date) {
    echo json_encode([]);
    exit;
}

/* All possible slots */
$all_slots = [
    "09:00:00",
    "10:00:00",
    "11:00:00",
    "12:00:00",
    "14:00:00",
    "15:00:00"
];

/* Get booked slots */
$stmt = $conn->prepare("
    SELECT TIME(appointment_datetime) as booked_time 
    FROM appointment 
    WHERE lawyer_id=? AND DATE(appointment_datetime)=?
");

$stmt->bind_param("is", $lawyer_id, $date);
$stmt->execute();
$result = $stmt->get_result();

$booked = [];
while ($row = $result->fetch_assoc()) {
    $booked[] = $row['booked_time'];
}

/* Remove booked slots */
$available = array_values(array_diff($all_slots, $booked));

echo json_encode($available);
?>