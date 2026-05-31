<?php
// php/get_cases.php
header('Content-Type: application/json');
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => true, 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    $query = "SELECT
                lc.id,
                lc.case_title,
                lc.status,
                lc.next_hearing_date,
                c.first_name,
                c.last_name,
                u_client.email AS client_email
              FROM lawyer_cases lc
              JOIN appointment a ON lc.appointment_id = a.appointment_id
              JOIN client c ON a.client_id = c.client_id
              JOIN user u_client ON c.user_id = u_client.user_id
              WHERE lc.user_id = ?
              ORDER BY lc.updated_at DESC";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $cases = [];
    $counts = [
        'all' => 0,
        'filed' => 0,
        'progress' => 0,
        'hearing' => 0,
        'evidence' => 0,
        'closed' => 0
    ];

    while ($row = $result->fetch_assoc()) {
        $statusLower = strtolower($row['status']);

        $cases[] = [
            'id' => $row['id'],
            'case_title' => $row['case_title'],
            'status' => $row['status'],
            'next_hearing' => $row['next_hearing_date'],
            'client_name' => $row['first_name'] . ' ' . $row['last_name'],
            'client_email' => $row['client_email']
        ];

        $counts['all']++;
        if ($statusLower === 'case filed') $counts['filed']++;
        else if ($statusLower === 'in progress') $counts['progress']++;
        else if ($statusLower === 'hearing scheduled') $counts['hearing']++;
        else if ($statusLower === 'evidence submission') $counts['evidence']++;
        else if ($statusLower === 'case closed') $counts['closed']++;
    }

    echo json_encode([
        'error' => false,
        'cases' => $cases,
        'counts' => $counts
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => true, 'message' => $e->getMessage()]);
}
?>
