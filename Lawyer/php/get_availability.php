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
    
    // Get lawyer_id from session
    if (!isset($_SESSION['lawyer_id'])) {
        // Try to fetch it from user_id if not in session
        if (isset($_SESSION['user_id'])) {
            $u_id = $_SESSION['user_id'];
            $l_stmt = $conn->prepare("SELECT lawyer_id FROM lawyer WHERE user_id = ?");
            $l_stmt->bind_param("i", $u_id);
            $l_stmt->execute();
            $l_res = $l_stmt->get_result();
            if ($l_row = $l_res->fetch_assoc()) {
                $_SESSION['lawyer_id'] = $l_row['lawyer_id'];
            }
            $l_stmt->close();
        }
    }

    $lawyer_id = isset($_SESSION['lawyer_id']) ? (int)$_SESSION['lawyer_id'] : 3;
    
    // Prepare query
    $query = "SELECT availability_id, lawyer_id, available_date, start_time, end_time, is_available 
              FROM lawyer_availability 
              WHERE lawyer_id = ? 
              ORDER BY available_date ASC";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    $stmt->bind_param("i", $lawyer_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $availability = [];
    
    while ($row = $result->fetch_assoc()) {
        $availability[] = [
            'availability_id' => (int)$row['availability_id'],
            'lawyer_id' => (int)$row['lawyer_id'],
            'available_date' => $row['available_date'],
            'start_time' => $row['start_time'],
            'end_time' => $row['end_time'],
            'is_available' => (int)$row['is_available']
        ];
    }
    
    $stmt->close();
    
    ob_end_clean();
    echo json_encode([
        'success' => true,
        'availability' => $availability
    ]);
    
} catch (Exception $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}