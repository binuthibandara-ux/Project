<?php
session_start();
header('Content-Type: application/json');

require_once 'db.php';

$case_id = $_GET['id'] ?? null;
$client_id = $_SESSION['client_id'] ?? null;

if (!$case_id || !$client_id) {
    echo json_encode(["error" => "Invalid request"]);
    exit;
}

$case_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'lawyer_cases'");
if (!$case_table_check || mysqli_num_rows($case_table_check) === 0) {
    echo json_encode(["error" => "Case management table is missing"]);
    exit;
}
$sql = "
SELECT 
    lc.id AS case_id,
    lc.case_summary,

    CASE
        WHEN lc.case_summary IS NOT NULL AND lc.case_summary <> ''
            THEN CONCAT('Case #', lc.id, ' - ', lc.case_summary)
        ELSE CONCAT('Case #', lc.id)
    END AS case_description,

    lc.status,
    lc.next_hearing_date,
    lc.created_at,
    a.appointment_datetime,
    c.court_name,
    COALESCE(l.full_name, u.user_name, '-') AS lawyer_name

FROM lawyer_cases lc
JOIN appointment a ON lc.appointment_id = a.appointment_id
LEFT JOIN court c ON a.court_id = c.court_id
LEFT JOIN lawyer l ON a.lawyer_id = l.lawyer_id
LEFT JOIN `user` u ON u.user_id = l.user_id

WHERE lc.id = ? AND a.client_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $case_id, $client_id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo json_encode(["error" => "Case not found"]);
    exit;
}

echo json_encode($data);
?>