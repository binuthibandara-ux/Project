<?php
include "db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM users 
              WHERE name LIKE '%$search%' 
              OR email LIKE '%$search%'";
} else {
    $query = "SELECT * FROM users";
}

$result = $conn->query($query);
?>