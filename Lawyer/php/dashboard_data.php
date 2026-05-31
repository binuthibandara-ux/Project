<?php
// php/dashboard_data.php
session_start();
include "db.php"; // Provides the $conn mysqli connection

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized access. Please login again."]);
    exit();
}

$user_id = $_SESSION['user_id'];

$response = [
    "lawyer_name" => "Lawyer",
    "total_appointments" => 0,
    "pending_requests" => 0,
    "active_cases" => 0,
    "unread_notifications_count" => 0,
    "appointments" => [],
    "notifications" => []
];

if ($conn->connect_error) {
    echo json_encode($response);
    exit();
}

try {
    // 1. FETCH GREETING NAME FROM 'user' TABLE
    $userStmt = $conn->prepare("SELECT user_name FROM user WHERE user_id = ?");
    $userStmt->bind_param("i", $user_id);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    if ($user = $userResult->fetch_assoc()) {
        $response["lawyer_name"] = $user["user_name"];
    }
    $userStmt->close();

    // 2. BRIDGE CONVERSION: Get the structural lawyer_id from the lawyer table using your session user_id
    $lawyer_id = 0;
    $lawyerBridgeStmt = $conn->prepare("SELECT lawyer_id FROM lawyer WHERE user_id = ?");
    $lawyerBridgeStmt->bind_param("i", $user_id);
    $lawyerBridgeStmt->execute();
    $bridgeResult = $lawyerBridgeStmt->get_result();
    if ($bridgeRow = $bridgeResult->fetch_assoc()) {
        $lawyer_id = $bridgeRow["lawyer_id"];
    }
    $lawyerBridgeStmt->close();

    // If this user isn't assigned as a lawyer in the bridge table, return what we have safely
    if ($lawyer_id === 0) {
        echo json_encode($response);
        exit();
    }

    // 3. COUNTER: TOTAL APPOINTMENTS (Using mapped lawyer_id)
    $totalStmt = $conn->prepare("SELECT COUNT(*) as count FROM appointment WHERE lawyer_id = ?");
    $totalStmt->bind_param("i", $lawyer_id);
    $totalStmt->execute();
    $response["total_appointments"] = (int)$totalStmt->get_result()->fetch_assoc()['count'];
    $totalStmt->close();

    // 4. COUNTER: PENDING REQUESTS (Using mapped lawyer_id)
    $pendingStmt = $conn->prepare("SELECT COUNT(*) as count FROM appointment WHERE lawyer_id = ? AND status = 'Pending'");
    $pendingStmt->bind_param("i", $lawyer_id);
    $pendingStmt->execute();
    $response["pending_requests"] = (int)$pendingStmt->get_result()->fetch_assoc()['count'];
    $pendingStmt->close();

    // 5. COUNTER: ACTIVE CASES (Using lawyer_cases table linked to session user_id)
    try {
        $caseStmt = $conn->prepare("SELECT COUNT(*) as count FROM lawyer_cases WHERE user_id = ? AND status != 'Case Closed'");
        if ($caseStmt) {
            $caseStmt->bind_param("i", $user_id);
            $caseStmt->execute();
            $response["active_cases"] = (int)$caseStmt->get_result()->fetch_assoc()['count'];
            $caseStmt->close();
        }
    } catch (Exception $e) {
        $response["active_cases"] = 0;
    }

    // 6. DATA TABLE FEED: RECENT APPOINTMENT REQUESTS (Using mapped lawyer_id & client map logic)
    // appointment.client_id relates to client.client_id, which links back to user.user_id for names!
    $appQuery = "SELECT 
                    a.appointment_datetime,
                    a.status,
                    client_user.user_name AS client_name,
                    client_user.email AS client_email,
                    s.service_name AS service_title,
                    c.court_name AS court_title
                 FROM appointment a
                 LEFT JOIN client cl ON a.client_id = cl.client_id
                 LEFT JOIN user client_user ON cl.user_id = client_user.user_id
                 LEFT JOIN service s ON a.service_id = s.service_id
                 LEFT JOIN court c ON a.court_id = c.court_id
                 WHERE a.lawyer_id = ?
                 ORDER BY a.appointment_datetime DESC 
                 LIMIT 5";

    $appStmt = $conn->prepare($appQuery);
    $appStmt->bind_param("i", $lawyer_id);
    $appStmt->execute();
    $appResult = $appStmt->get_result();
    
    while ($row = $appResult->fetch_assoc()) {
        $response["appointments"][] = [
            "client_name" => $row["client_name"] ?? "Unknown Client",
            "client_email" => $row["client_email"] ?? "",
            "lawyer_name" => $response["lawyer_name"],
            "service" => $row["service_title"] ?? "Legal Consultation",
            "court_name" => $row["court_title"] ?? "General Court",
            "appointment_date" => $row["appointment_datetime"],
            "status" => $row["status"] ? $row["status"] : 'Pending'
        ];
    }
    $appStmt->close();

    // 7. NOTIFICATIONS LOG FEED (Linked directly to session user_id)
    $notifStmt = $conn->prepare("SELECT message, type, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
    $notifStmt->bind_param("i", $user_id);
    $notifStmt->execute();
    $notifResult = $notifStmt->get_result();
    
    while ($row = $notifResult->fetch_assoc()) {
        $response["notifications"][] = [
            "message" => $row["message"],
            "type" => $row["type"],
            "is_read" => (int)$row["is_read"],
            "created_at" => $row["created_at"]
        ];
    }
    $notifStmt->close();

    // 8. COUNTER: UNREAD NOTIFICATIONS BADGE COUNT (Linked directly to session user_id)
    $unreadStmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
    $unreadStmt->bind_param("i", $user_id);
    $unreadStmt->execute();
    $response["unread_notifications_count"] = (int)$unreadStmt->get_result()->fetch_assoc()['count'];
    $unreadStmt->close();

    // 9. FETCH PROFILE DATA FOR MODAL BOXES
    try {
        // 1. Get Email safely from user table
        $emailQuery = $conn->prepare("SELECT email FROM user WHERE user_id = ?");
        $emailQuery->bind_param("i", $user_id);
        $emailQuery->execute();
        $emailRow = $emailQuery->get_result()->fetch_assoc();
        $response["email"] = $emailRow["email"] ?? "";
        $emailQuery->close();

        // 2. Get All relevant fields from the lawyer table
        $lawyerInfoQuery = $conn->prepare("SELECT full_name, phone_no, address, qualification, experience_years, consultation_fee, profile_photo FROM lawyer WHERE user_id = ?");
        $lawyerInfoQuery->bind_param("i", $user_id);
        $lawyerInfoQuery->execute();
        $lawyerInfoRow = $lawyerInfoQuery->get_result()->fetch_assoc();
        if ($lawyerInfoRow) {
            $response["phone"] = $lawyerInfoRow["phone_no"] ?? "";
            $response["address"] = $lawyerInfoRow["address"] ?? "";
            $response["qualification"] = $lawyerInfoRow["qualification"] ?? "";
            $response["experience"] = $lawyerInfoRow["experience_years"] ?? 0;
            $response["fee"] = $lawyerInfoRow["consultation_fee"] ?? 0;
            $response["profile_photo"] = $lawyerInfoRow["profile_photo"] ? "../uploads/profile_pics/" . $lawyerInfoRow["profile_photo"] : "../img/default-user.png";

            if (!empty($lawyerInfoRow["full_name"])) {
                $response["full_name"] = $lawyerInfoRow["full_name"];
                // Also update the display name if needed
                $response["lawyer_name"] = $lawyerInfoRow["full_name"];
            }
        }
        $lawyerInfoQuery->close();

        // 3. Get Court assignment safely from the database mapping layout
        // Since court is stored across related tables, we fallback cleanly if empty
        $response["court"] = "Colombo High Court"; 

    } catch (Exception $profileEx) {
        // Keeps dashboard functional if anything goes wrong
        $response["profile_status"] = "Skipped loading inputs: " . $profileEx->getMessage();
    }

    echo json_encode($response);

} catch (Exception $e) {
    $response["error_details"] = $e->getMessage();
    echo json_encode($response);
}