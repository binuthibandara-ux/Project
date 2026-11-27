<?php

header("Content-Type: application/json");

require_once "db.php";

try {

    $sql = "
        SELECT
            c.client_id,
            CONCAT(c.first_name, ' ', c.last_name) AS client_name

        FROM client c

        INNER JOIN user u
            ON c.user_id = u.user_id

        WHERE u.role = 'Client'

        ORDER BY c.first_name ASC
    ";

    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception($conn->error);
    }

    $clients = [];

    while ($row = $result->fetch_assoc()) {
        $clients[] = $row;
    }

    echo json_encode([
        "success" => true,
        "clients" => $clients
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load clients."
    ]);
}

?>