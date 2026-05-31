<?php
// Lawyer/php/update_profile.php
session_start();
header('Content-Type: application/json');
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid Request Method.']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

// Since we are using FormData, we use $_POST instead of file_get_contents
if (empty($_POST['current_password'])) {
    echo json_encode(['success' => false, 'message' => 'Current Password is required to authorize changes.']);
    exit;
}

$userId = $_SESSION['user_id'];
$currentPassword = $_POST['current_password'];

// 1. Verify Current Password
$stmt = $conn->prepare("SELECT password_hash FROM user WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$userRow = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$userRow || !password_verify($currentPassword, $userRow['password_hash'])) {
    echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
    exit;
}

// Start Transaction
$conn->begin_transaction();

try {
    // 2. Update User Table (Email)
    if (!empty($_POST['email'])) {
        $userUpdate = $conn->prepare("UPDATE user SET email = ? WHERE user_id = ?");
        $userUpdate->bind_param("si", $_POST['email'], $userId);
        $userUpdate->execute();
        $userUpdate->close();
    }

    // 3. Update Password if provided
    if (!empty($_POST['new_password'])) {
        $hashedPassword = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
        $passUpdate = $conn->prepare("UPDATE user SET password_hash = ? WHERE user_id = ?");
        $passUpdate->bind_param("si", $hashedPassword, $userId);
        $passUpdate->execute();
        $passUpdate->close();
    }

    // 4. Handle Profile Picture Upload
    $profile_photo_name = null;
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_photo'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            $new_name = "lawyer_" . $userId . "_" . time() . "." . $ext;
            $upload_dir = "../uploads/profile_pics/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (move_uploaded_file($file['tmp_name'], $upload_dir . $new_name)) {
                $profile_photo_name = $new_name;
            }
        }
    }

    // 5. Update Lawyer Table
    $sql = "UPDATE lawyer SET
            full_name = ?,
            phone_no = ?,
            address = ?,
            qualification = ?,
            experience_years = ?,
            consultation_fee = ?";

    if ($profile_photo_name) {
        $sql .= ", profile_photo = ?";
    }

    $sql .= " WHERE user_id = ?";

    $lawyerUpdate = $conn->prepare($sql);

    $exp = (int)($_POST['experience_years'] ?? 0);
    $fee = (float)($_POST['consultation_fee'] ?? 0.00);

    if ($profile_photo_name) {
        $lawyerUpdate->bind_param("ssssidsi",
            $_POST['full_name'],
            $_POST['phone_no'],
            $_POST['address'],
            $_POST['qualification'],
            $exp,
            $fee,
            $profile_photo_name,
            $userId
        );
    } else {
        $lawyerUpdate->bind_param("ssssidi",
            $_POST['full_name'],
            $_POST['phone_no'],
            $_POST['address'],
            $_POST['qualification'],
            $exp,
            $fee,
            $userId
        );
    }

    if (!$lawyerUpdate->execute()) {
        throw new Exception("Lawyer table update failed: " . $lawyerUpdate->error);
    }
    $lawyerUpdate->close();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>