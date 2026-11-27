<?php
// php/update_case.php
header('Content-Type: application/json');
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'], $data['status'])) {
    echo json_encode(['success' => false, 'message' => 'Missing data']);
    exit;
}

$id = (int)$data['id'];
$status = $data['status'];
$hearingDate = !empty($data['hearing_date']) ? $data['hearing_date'] : null;

try {
    $stmt = $conn->prepare("UPDATE lawyer_cases SET status = ?, next_hearing_date = ?, updated_at = NOW() WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssii", $status, $hearingDate, $id, $_SESSION['user_id']);

    // if ($stmt->execute()) {
    //     echo json_encode(['success' => true]);
    // } else {
    //     echo json_encode(['success' => false, 'message' => $conn->error]);
    // }
    if ($stmt->execute()) {

    echo json_encode([
        'success' => true,
        'affected_rows' => $stmt->affected_rows,
        'session_user_id' => $_SESSION['user_id']
    ]);

} else {

    echo json_encode([
        'success' => false,
        'message' => $stmt->error
    ]);
}
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
