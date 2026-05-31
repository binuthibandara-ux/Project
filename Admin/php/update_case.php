<?php
include "db.php";

header('Content-Type: application/json; charset=utf-8');

if (!isset($conn) || !$conn) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
    exit;
}

if (!isset($_POST['case_id']) || !isset($_POST['status'])) {
    echo json_encode(["success" => false, "error" => "Required fields are missing"]);
    exit;
}

$id = intval($_POST['case_id']); 
$status = trim($_POST['status']);


$checkStmt = $conn->prepare("SELECT case_id FROM case_file WHERE case_id = ? OR appointment_id = ? LIMIT 1");
$checkStmt->bind_param("ii", $id, $id);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();
$caseExists = $checkResult->fetch_assoc();
$checkStmt->close();

if ($caseExists) {
   
    $sql = "UPDATE case_file SET status = ? WHERE case_id = ? OR appointment_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["success" => false, "error" => $conn->error]);
        exit;
    }
    $stmt->bind_param("sii", $status, $id, $id);
} else {
    
    $sql = "INSERT INTO case_file (case_id, appointment_id, status, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["success" => false, "error" => $conn->error]);
        exit;
    }
    $stmt->bind_param("iis", $id, $id, $status);
}

if ($stmt->execute()) {
   
    if ($status === "Completed") {
        $sync = $conn->prepare("UPDATE appointment SET status = 'Completed' WHERE appointment_id = ?");
        $sync->bind_param("i", $id);
        $sync->execute();
        $sync->close();
    }
    
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => "Database write error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
exit;
?>