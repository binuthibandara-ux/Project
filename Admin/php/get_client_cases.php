
<?php

header("Content-Type: application/json");

require_once "db.php";

try {

    $client_id = filter_input(
        INPUT_GET,
        "client_id",
        FILTER_VALIDATE_INT
    );

    if (!$client_id) {
        throw new Exception("Invalid client ID.");
    }

    $sql = "
        SELECT
            lc.id AS case_id,

            CONCAT(c.first_name, ' ', c.last_name)
                AS client_name,

            u.email,

            COALESCE(l.full_name, 'Not Assigned')
                AS lawyer_name,

            COALESCE(s.service_name, 'Not Specified')
                AS practice_area

        FROM lawyer_cases lc

        INNER JOIN appointment a
            ON lc.appointment_id = a.appointment_id

        INNER JOIN client c
            ON a.client_id = c.client_id

        INNER JOIN user u
            ON c.user_id = u.user_id

        LEFT JOIN lawyer l
            ON lc.user_id = l.user_id

        LEFT JOIN service s
            ON a.service_id = s.service_id

        WHERE c.client_id = ?

        ORDER BY lc.id DESC
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("Database query preparation failed.");
    }

    $stmt->bind_param("i", $client_id);

    $stmt->execute();

    $result = $stmt->get_result();

    $cases = [];

    while ($row = $result->fetch_assoc()) {
        $cases[] = $row;
    }

    echo json_encode([
        "success" => true,
        "cases" => $cases
    ]);

    $stmt->close();

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}

?>
