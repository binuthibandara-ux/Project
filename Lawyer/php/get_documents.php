<?php
// php/get_documents.php
header('Content-Type: application/json');
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => true, 'message' => 'Unauthorized']);
    exit;
}

$lawyer_user_id = $_SESSION['user_id'];

try {
    // 1. Fetch Cases for the lawyer (for dropdowns)
    $cases_query = "SELECT id, case_title FROM lawyer_cases WHERE user_id = ?";
    $stmt = $conn->prepare($cases_query);
    $stmt->bind_param("i", $lawyer_user_id);
    $stmt->execute();
    $cases_result = $stmt->get_result();
    $cases = [];
    while ($row = $cases_result->fetch_assoc()) {
        $cases[] = $row;
    }
    $stmt->close();

    // 2. Fetch Documents for those cases
    $docs_query = "SELECT
                    d.document_id,
                    d.case_id,
                    lc.case_title,
                    u.user_name AS uploaded_by,
                    d.document_type,
                    d.original_name,
                    d.file_size,
                    d.file_hash,
                    d.uploaded_at,
                    CONCAT(c.first_name, ' ', c.last_name) AS client_name
                  FROM document d
                  JOIN lawyer_cases lc ON d.case_id = lc.id
                  JOIN user u ON d.user_id = u.user_id
                  JOIN appointment a ON lc.appointment_id = a.appointment_id
                  JOIN client c ON a.client_id = c.client_id
                  WHERE lc.user_id = ?
                  ORDER BY d.uploaded_at DESC";

    $stmt = $conn->prepare($docs_query);
    $stmt->bind_param("i", $lawyer_user_id);
    $stmt->execute();
    $docs_result = $stmt->get_result();

    $documents = [];
    $total_size = 0;

    while ($row = $docs_result->fetch_assoc()) {
        $documents[] = $row;
        $total_size += (int)$row['file_size'];
    }
    $stmt->close();

    echo json_encode([
        'error' => false,
        'cases' => $cases,
        'documents' => $documents,
        'stats' => [
            'total_docs' => count($documents),
            'total_size_mb' => round($total_size / (1024 * 1024), 2)
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => true, 'message' => $e->getMessage()]);
}
?> 
