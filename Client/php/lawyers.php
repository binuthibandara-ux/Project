
<?php

include "db.php";

header("Content-Type: application/json; charset=UTF-8");

$practice_area = isset($_GET['practice_area'])
    ? trim($_GET['practice_area'])
    : "";

$query = "
    SELECT
        l.lawyer_id,
        l.full_name,
        l.qualification,
        l.experience_years,
        l.consultation_fee,
        l.address,

        (
            SELECT GROUP_CONCAT(
                DISTINCT s.service_name
                ORDER BY s.service_name
                SEPARATOR ', '
            )
            FROM lawyer_service ls
            INNER JOIN service s
                ON ls.service_id = s.service_id
            WHERE ls.lawyer_id = l.lawyer_id
        ) AS practice_areas

    FROM lawyer l

    WHERE (
        ? = ''
        OR EXISTS (
            SELECT 1
            FROM lawyer_service ls
            INNER JOIN service s
                ON ls.service_id = s.service_id
            WHERE ls.lawyer_id = l.lawyer_id
            AND s.service_name = ?
        )
    )

    ORDER BY l.full_name ASC
";

$stmt = $conn->prepare($query);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "error" => "Could not prepare the database query."
    ]);
    exit;
}

$stmt->bind_param("ss", $practice_area, $practice_area);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        "error" => "Could not retrieve lawyers."
    ]);
    exit;
}

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$stmt->close();
$conn->close();

?>
