<?php
session_start();


$_SESSION = [];


session_destroy();


header("Location: /Project/Client/html/login.html");
exit();

?>