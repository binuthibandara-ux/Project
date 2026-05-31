<?php
$conn = new mysqli("localhost:3306", "root", "", "legal_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>