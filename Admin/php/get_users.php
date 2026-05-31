<?php

$conn = new mysqli("localhost", "root", "", "legal_system");

if ($conn->connect_error) {
    die("Connection failed");
}

$search = $_GET['search'] ?? '';
$role   = $_GET['role'] ?? '';

$sql = "SELECT user_id, user_name, email, role FROM user WHERE 1=1";
if (isset($_GET['count'])) {

    $result = $conn->query("SELECT COUNT(*) AS total FROM user");

    if (!$result) {
        echo json_encode(["error" => $conn->error]);
        exit;
    }

    $row = $result->fetch_assoc();

    echo json_encode([
        "total" => (int)$row["total"]
    ]);

    exit;
}
/* SAFE SEARCH */
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $sql .= " AND (user_name LIKE '%$search%' OR email LIKE '%$search%')";
}

/* SAFE ROLE */
if (!empty($role)) {
    $role = $conn->real_escape_string($role);
    $sql .= " AND role = '$role'";
}

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "<tr>
                <td>{$row['user_id']}</td>
                <td>{$row['user_name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['role']}</td>
                <td>
                    <button class='action-btn' onclick='editUser({$row['user_id']})'>Edit</button>
                    <button class='action-btn danger' onclick='deleteUser({$row['user_id']})'>Delete</button>
                </td>
              </tr>";
    }

} else {
    echo "<tr><td colspan='5'>No results found</td></tr>";
}

$conn->close();

?>