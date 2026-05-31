<?php

include "db.php";

$practice_area = $_GET['practice_area'];

$query = "
SELECT 
    lawyer.lawyer_id,
    lawyer.full_name,
    lawyer.qualification,
    lawyer.experience_years,
    lawyer.consultation_fee,
    lawyer.address,
    service.service_name

FROM lawyer

JOIN lawyer_service 
ON lawyer.lawyer_id = lawyer_service.lawyer_id

JOIN service
ON lawyer_service.service_id = service.service_id

WHERE service.service_name = ?
";

$stmt = $conn->prepare($query);

$stmt->bind_param("s", $practice_area);

$stmt->execute();

$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc())
{
    $data[] = $row;
}

echo json_encode($data);

?>