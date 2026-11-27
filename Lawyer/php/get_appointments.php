<?php
// php/get_appointments.php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

// Start session to access $_SESSION variables
session_start();



// Force require the central database configuration layout
require_once "db.php"; 

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'error' => true, 
        'message' => 'Unauthorized access. Please log in again.'
    ]);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    // ====== CLEAN TARGETED SCHEMA QUERY ======
    $query = "SELECT 
                a.appointment_id, 
                a.client_id, 
                a.appointment_datetime, 
                a.status, 
                a.created_at,
                CONCAT(c.first_name, ' ', c.last_name) AS client_name, 
                u_client.email AS client_email,
                c.mobile_no AS client_phone,
                l.full_name AS lawyer_name,
                s.service_name,
                co.court_name
              FROM appointment a
              JOIN client c ON a.client_id = c.client_id
              JOIN user u_client ON c.user_id = u_client.user_id
              JOIN lawyer l ON a.lawyer_id = l.lawyer_id
              LEFT JOIN service s ON a.service_id = s.service_id
              LEFT JOIN court co ON a.court_id = co.court_id
              WHERE l.user_id = ? 
              ORDER BY a.appointment_datetime DESC";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception($conn->error);
    }
    
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $appointments = [];
    $counts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'cancelled' => 0, 'completed' => 0];

    while ($row = $result->fetch_assoc()) {
        $appointments[] = [
            'id' => $row['appointment_id'],
            'client_id' => $row['client_id'],
            'client_name' => !empty(trim($row['client_name'])) ? $row['client_name'] : 'Unknown Client',
            'client_email' => $row['client_email'] ?? 'N/A',
            'client_phone' => $row['client_phone'] ?? 'N/A',
            'lawyer_name' => $row['lawyer_name'] ?? 'Counsel',
            'service_type' => $row['service_name'] ?? 'General Consultation',
            'court_name' => $row['court_name'] ?? 'General Jurisdiction',
            'appointment_date' => $row['appointment_datetime'],
            'status' => strtoupper($row['status'] ?? 'PENDING'),
            'created_at' => $row['created_at']
        ];
        
        $counts['all']++;
        $statusKey = strtolower($row['status'] ?? 'pending');
        if (array_key_exists($statusKey, $counts)) {
            $counts[$statusKey]++;
        }
    }
    $stmt->close();

    echo json_encode([
        'error' => false,
        'appointments' => $appointments,
        'counts' => $counts
    ]);

} catch (Exception $e) {
    echo json_encode([
        'error' => true,
        'message' => 'Query Execution Failed: ' . $e->getMessage()
    ]);
}
?>