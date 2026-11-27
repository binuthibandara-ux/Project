<?php
session_start();


header('Content-Type: application/json');

require_once 'db.php';

$client_id = $_SESSION['client_id'] ?? null;

if (!$client_id) {
    echo json_encode([]);
    exit;
}

$case_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'lawyer_cases'");
if (!$case_table_check || mysqli_num_rows($case_table_check) === 0) {
    echo json_encode([]);
    exit;
}


$sql = "
SELECT 
    lc.id AS case_id,
    CASE
        WHEN lc.case_summary IS NOT NULL AND lc.case_summary <> ''
            THEN lc.case_summary
        ELSE 'No Summary'
    END AS case_description,
    lc.status AS case_status,
    lc.created_at AS created_at,
    c.court_name,
    COALESCE(l.full_name, u.user_name, '-') AS lawyer_name
FROM lawyer_cases lc
INNER JOIN appointment a 
    ON lc.appointment_id = a.appointment_id
LEFT JOIN court c 
    ON a.court_id = c.court_id
LEFT JOIN lawyer l 
    ON a.lawyer_id = l.lawyer_id
LEFT JOIN `user` u
    ON u.user_id = l.user_id
WHERE a.client_id = ?
ORDER BY lc.created_at DESC
";

// prepare + execute
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();

$result = $stmt->get_result();
$cases = $result->fetch_all(MYSQLI_ASSOC);

// return JSON
echo json_encode($cases);
?>