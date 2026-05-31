

<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "legal_system"
);

if($conn->connect_error)
{
    die("Database Connection Failed");
}

?>