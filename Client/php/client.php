<?php
session_set_cookie_params(['path' => '/']);
session_start();

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user WHERE user_name = ? AND role = 'Client'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        if (password_verify($password, $user['password_hash'])) {

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['user_name'];
            $_SESSION['role'] = $user['role'];

          
            $clientStmt = $conn->prepare("SELECT client_id FROM client WHERE user_id = ?");
            $clientStmt->bind_param("i", $user['user_id']);
            $clientStmt->execute();
            $clientStmt->bind_result($client_id);
            $clientStmt->fetch();
            $clientStmt->close();

            if ($client_id) {
                $_SESSION['client_id'] = $client_id;
            } else {
                die("Client ID not found");
            }

            session_write_close();

            header("Location: /Project/Client/client_dashboard.php");
            exit();
        }
    }
}
?>