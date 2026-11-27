<?php
include "db.php";

header("Content-Type: application/json");

// read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if(!$data){
    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid data"
    ]);
    exit();
}


// fetch data from JSON
$first_name = trim($data['first_name']);
$last_name = trim($data['last_name']);
$nic = trim($data['nic']);
$dob = $data['dob'];
$address = trim($data['address']);
$permanent_address = trim($data['permanent_address']);
$gender = $data['gender'];
$occupation = trim($data['occupation']);
$mobile_no = trim($data['mobile_no']);
$email = trim($data['email']);
$user_name = trim($data['user_name']);
$password = $data['password'];
$confirm_password = $data['confirm_password'];
$term_accepted = $data['term_accepted'];

// validation
if($password !== $confirm_password){
    echo json_encode([
        "status"=>"error",
        "message"=>"Passwords do not match"
    ]);
    exit();
}

if(strlen($password) < 6){
    echo json_encode([
        "status"=>"error",
        "message"=>"Password must be at least 6 characters"
    ]);
    exit();
}

// hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// check existing username or email
$check = $conn->prepare("SELECT user_id FROM user WHERE user_name=? OR email=?");
$check->bind_param("ss", $user_name, $email);
$check->execute();
$result = $check->get_result();

if($result->num_rows > 0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Username or Email already exists"
    ]);
    exit();
}

// insert into user table
$user_query = $conn->prepare("
    INSERT INTO user (user_name, email, password_hash, role)
    VALUES (?, ?, ?, 'Client')
");
$user_query->bind_param("sss", $user_name, $email, $hashed_password);

if(!$user_query->execute()){
    echo json_encode([
        "status"=>"error",
        "message"=>"User insert failed: ".$user_query->error
    ]);
    exit();
}

$user_id = $conn->insert_id;

// generate QR token
$qr_token = bin2hex(random_bytes(16));

// insert into client table
$client_query = $conn->prepare("
    INSERT INTO client 
    (user_id, first_name, last_name, nic, dob, address, permanent_address, gender, occupation, mobile_no, qr_token, term_accepted)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
");

$client_query->bind_param(
    "issssssssssi",
    $user_id,
    $first_name,
    $last_name,
    $nic,
    $dob,
    $address,
    $permanent_address,
    $gender,
    $occupation,
    $mobile_no,
    $qr_token,
    $term_accepted
);

if(!$client_query->execute()){
    echo json_encode([
        "status"=>"error",
        "message"=>"Client insert failed: ".$client_query->error
    ]);
    exit();
}

// success
echo json_encode([
    "status"=>"success",
    "message"=>"Registration successful!"
]);
?>