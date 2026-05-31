<?php

include "db.php";

$search = $_GET['search'] ?? '';

$query = "
SELECT
    lawyer.lawyer_id,
    lawyer.full_name,
    service.service_name

FROM lawyer

JOIN lawyer_service
ON lawyer.lawyer_id = lawyer_service.lawyer_id

JOIN service
ON lawyer_service.service_id = service.service_id

WHERE lawyer.full_name LIKE ?

LIMIT 10
";

$stmt = $conn->prepare($query);

$term = "%" . $search . "%";

$stmt->bind_param("s", $term);
$stmt->execute();

$result = $stmt->get_result();

$lawyers = [];

while($row = $result->fetch_assoc())
{
    $lawyers[] = $row;
}

header("Content-Type: application/json");
echo json_encode($lawyers);