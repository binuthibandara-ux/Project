<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$conn = new mysqli("localhost", "root", "", "legal_system");

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT 
        c.client_id,
        c.first_name,
        c.last_name,
        c.address,
        c.mobile_no,
        c.nic,
        u.email
    FROM client c
    JOIN user u ON c.user_id = u.user_id
    WHERE c.user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

$stmt1 = $conn->prepare("SELECT COUNT(*) AS total FROM appointment WHERE client_id = ?");
$stmt1->bind_param("i", $data['client_id']);
$stmt1->execute();
$totalAppointments = $stmt1->get_result()->fetch_assoc();

$stmt2 = $conn->prepare("
    SELECT COUNT(*) AS total 
    FROM appointment 
    WHERE client_id = ? AND status = 'Pending'
");
$stmt2->bind_param("i", $data['client_id']);
$stmt2->execute();
$pendingAppointments = $stmt2->get_result()->fetch_assoc();

$stmt3 = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM lawyer_cases lc
    JOIN appointment a ON lc.appointment_id = a.appointment_id
    WHERE a.client_id = ? AND lc.status != 'Case Closed'
");
$stmt3->bind_param("i", $data['client_id']);
$stmt3->execute();
$activeCases = $stmt3->get_result()->fetch_assoc();




echo json_encode([
    "client_id" => $data['client_id'],
    "name" => $data['first_name'] . ' ' . $data['last_name'],
    "email" => $data['email'],
    "phone" => $data['mobile_no'],
    "nic" => $data['nic'],
    "address" => $data['address'],

   "totalAppointments" => $totalAppointments['total'],
    "pendingAppointments" => $pendingAppointments['total'],
    "activeCases" => $activeCases['total']

    
]);
?>