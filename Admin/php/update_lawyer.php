<?php

$conn = new mysqli("localhost", "root", "", "legal_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$lawyer_id = $_POST['lawyer_id'];
$name = $_POST['full_name'];
$phone = $_POST['phone_no'];
$qualification = $_POST['qualification'];
$experience = $_POST['experience_years'];
$fee = $_POST['consultation_fee'];
$status = $_POST['status'];   // 🔥 ADDED

$sql = "UPDATE lawyer 
        SET full_name = ?,
            phone_no = ?,
            qualification = ?,
            experience_years = ?,
            consultation_fee = ?,
            status = ?       
        WHERE lawyer_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssidsi",
    $name,
    $phone,
    $qualification,
    $experience,
    $fee,
    $status,     
    $lawyer_id
);

$stmt->execute();

$stmt->close();
$conn->close();

header("Location: ../html/ManageLawyers.html?updated=1");
exit();

?>