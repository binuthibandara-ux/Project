<?php
// Ensure clean JSON output
header('Content-Type: application/json; charset=utf-8');
ob_start();

// Load database connection
require_once "db.php";

// Initialize session
session_start();

try {
    // Validate database connection
    if (!isset($conn) || $conn->connect_error) {
        throw new Exception('Database connection failed');
    }
    
    // Only process POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }
    
    // Get JSON data
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    
    if (!$data) {
        throw new Exception('Invalid JSON');
    }
    
    // Validate required fields
    if (empty($data['date']) || empty($data['start_time']) || empty($data['end_time'])) {
        throw new Exception('Missing required fields: date, start_time, end_time');
    }
    
    // Get lawyer_id from JSON payload or session
    $lawyer_id = (isset($data['lawyer_id']) && $data['lawyer_id'] != 0) ? (int)$data['lawyer_id'] : (isset($_SESSION['lawyer_id']) ? (int)$_SESSION['lawyer_id'] : 3);
    $is_available = isset($data['is_available']) ? (int)$data['is_available'] : 1;
    
    // Check if record exists
    $checkQuery = "SELECT availability_id FROM lawyer_availability WHERE lawyer_id = ? AND available_date = ?";
    $checkStmt = $conn->prepare($checkQuery);
    if (!$checkStmt) {
        throw new Exception('Prepare check failed: ' . $conn->error);
    }
    
    $checkStmt->bind_param("is", $lawyer_id, $data['date']);
    if (!$checkStmt->execute()) {
        throw new Exception('Execute check failed: ' . $checkStmt->error);
    }
    
    $result = $checkStmt->get_result();
    $recordExists = $result->num_rows > 0;
    $checkStmt->close();
    
    // Update or Insert
    if ($recordExists) {
        $query = "UPDATE lawyer_availability 
                  SET start_time = ?, end_time = ?, is_available = ?, updated_at = NOW() 
                  WHERE lawyer_id = ? AND available_date = ?";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception('Prepare update failed: ' . $conn->error);
        }
        $stmt->bind_param("ssiis", $data['start_time'], $data['end_time'], $is_available, $lawyer_id, $data['date']);
    } else {
        $query = "INSERT INTO lawyer_availability (lawyer_id, available_date, start_time, end_time, is_available) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception('Prepare insert failed: ' . $conn->error);
        }
        $stmt->bind_param("isssi", $lawyer_id, $data['date'], $data['start_time'], $data['end_time'], $is_available);
    }
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    
    $stmt->close();
    
    ob_end_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Availability updated successfully'
    ]);
    
} catch (Exception $e) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}