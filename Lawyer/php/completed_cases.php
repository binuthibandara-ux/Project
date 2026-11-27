
<?php

session_start();

include "db.php";

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please log in again."
    ]);
    exit();
}

$user_id = (int) $_SESSION['user_id'];

$sql = "
    SELECT
        lc.id AS case_id,
        lc.case_title,
        lc.closed_at,
        CONCAT(c.first_name, ' ', c.last_name) AS client_name,
        COALESCE(s.service_name, 'Not Specified') AS practice_area

    FROM lawyer_cases lc

    INNER JOIN appointment a
        ON lc.appointment_id = a.appointment_id

    INNER JOIN client c
        ON a.client_id = c.client_id

    LEFT JOIN service s
        ON a.service_id = s.service_id

    WHERE lc.user_id = ?
      AND lc.status = 'Case Closed'

    ORDER BY lc.closed_at DESC, lc.id DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database query failed."
    ]);
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$cases = [];

while ($row = $result->fetch_assoc()) {

   $cases[] = [
    "case_id" => (int) $row["case_id"],
    "case_title" => $row["case_title"],
    "client_name" => $row["client_name"],
    "practice_area" => $row["practice_area"],
    "status" => "Case Closed",
    "closed_at" => !empty($row["closed_at"])
        ? date("d M Y", strtotime($row["closed_at"]))
        : "Not recorded"
];
}

$stmt->close();

echo json_encode([
    "success" => true,
    "cases" => $cases
]);

?>
