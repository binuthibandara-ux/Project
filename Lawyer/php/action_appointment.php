<?php
header('Content-Type: application/json');
session_start();
require_once "db.php";

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!isset($data['id'], $data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Missing data.']);
    exit;
}

// Map actions to match the exact ENUM values in your SQL: 'Pending','Approved','Completed','Cancelled'
$actionMap = [
    'approve'   => 'Approved',
    'cancel'    => 'Cancelled',
    'complete'  => 'Completed'
];

$newStatus = $actionMap[$data['action']] ?? null;

if (!$newStatus) {
    echo json_encode(['success' => false, 'message' => 'Invalid action type.']);
    exit;
}

// Use appointment_id (from your SQL file) instead of id
$stmt = $conn->prepare("UPDATE appointment SET status = ? WHERE appointment_id = ?");
$stmt->bind_param("si", $newStatus, $data['id']);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed: ' . $conn->error]);
}
?>