<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}


$user_id = $_SESSION['user_id'];
$client_id = $_SESSION['client_id'];

// Optional: filter by case_id
$case_id = isset($_GET['case_id']) && $_GET['case_id'] !== '' ? intval($_GET['case_id']) : null;

// Feature-detection for document table columns
$case_table_ready = false;
$case_check = $conn->query("SHOW TABLES LIKE 'lawyer_cases'");
if ($case_check && $case_check->num_rows > 0) $case_table_ready = true;

$documents_case_column_ready = false;
$col_check = $conn->query("SHOW COLUMNS FROM document LIKE 'case_id'");
if ($col_check && $col_check->num_rows > 0) $documents_case_column_ready = true;

$documents_type_column_ready = false;
$col_check2 = $conn->query("SHOW COLUMNS FROM document LIKE 'document_type'");
if ($col_check2 && $col_check2->num_rows > 0) $documents_type_column_ready = true;

$docs = [];

if ($documents_case_column_ready) {
    // Newer schema: document has case_id and user_id fields.
    $document_type_field = $documents_type_column_ready ? "COALESCE(d.document_type, d.file_type)" : "d.file_type";

    $query = "
        SELECT d.document_id, d.original_name AS file_name, d.file_name AS stored_name, d.file_size, d.file_type,
               {$document_type_field} AS document_type, d.file_hash,
               d.user_id AS uploader_id,
               COALESCE(l.full_name, uploader.user_name, CONCAT('User #', d.user_id)) AS uploaded_by_name,
               (d.user_id = ?) AS uploaded_by_you
        FROM document d
        LEFT JOIN lawyer_cases lc ON lc.id = d.case_id
        LEFT JOIN appointment ap ON ap.appointment_id = lc.appointment_id
        LEFT JOIN client cl ON cl.client_id = ap.client_id
        LEFT JOIN `user` uploader ON uploader.user_id = d.user_id
        LEFT JOIN lawyer l ON l.user_id = d.user_id
        WHERE ap.client_id = ?
    ";

    if ($case_id) {
        $query .= " AND d.case_id = ?";
    }

    $query .= " ORDER BY d.document_id DESC";

    $stmt = $conn->prepare($query);

    if ($case_id) {
        // bind: uploaded_by_you comparison param, client_id, case_id
        $stmt->bind_param("iii", $user_id, $client_id, $case_id);
    } else {
        $stmt->bind_param("ii", $user_id, $client_id);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        // Normalize keys for client-side
        $row['document_id'] = $row['document_id'];
        $row['file_name'] = $row['file_name'] ?? $row['stored_name'];
        $row['uploaded_by_name'] = $row['uploaded_by_name'] ?? null;
        $row['uploaded_by_you'] = !empty($row['uploaded_by_you']) ? true : false;
        $docs[] = $row;
    }

} else {
    // Fallback for older schema that may use file_path and uploaded_by
    $query = "
        SELECT d.document_id, d.file_name AS file_name, d.file_path AS stored_name, d.file_type,
               d.document_type, d.document_hash,
               d.uploaded_by AS uploader_id,
               uploader.user_name AS uploaded_by_name,
               (d.uploaded_by = ?) AS uploaded_by_you
        FROM document d
        LEFT JOIN `user` uploader ON uploader.user_id = d.uploaded_by
        LEFT JOIN lawyer_cases lc ON lc.id = d.case_id
        LEFT JOIN appointment ap ON ap.appointment_id = lc.appointment_id
        WHERE ap.client_id = ?
        ORDER BY d.document_id DESC
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $client_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['uploaded_by_name'] = $row['uploaded_by_name'] ?? null;
        $row['uploaded_by_you'] = !empty($row['uploaded_by_you']) ? true : false;
        $docs[] = $row;
    }
}

echo json_encode($docs);
