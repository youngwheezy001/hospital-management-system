<?php
/**
 * AfyaSmart HMS - Real-time Payment Status API
 * Returns JSON status of a bill for the frontend poller
 */
require_once 'db.php';
header('Content-Type: application/json');

$bill_id = isset($_GET['bill_id']) ? (int)$_GET['bill_id'] : 0;

if ($bill_id === 0) {
    echo json_encode(["status" => "error", "message" => "Invalid Bill ID"]);
    exit;
}

$stmt = $conn->prepare("SELECT status FROM billing WHERE id = ?");
$stmt->bind_param("i", $bill_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if ($result) {
    echo json_encode(["status" => "success", "payment_status" => $result['status']]);
} else {
    echo json_encode(["status" => "error", "message" => "Bill not found"]);
}
exit();
