<?php
require 'db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['total' => 0, 'pending_payment' => 0, 'pending_approval' => 0]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Get current booking counts
$stmt = $conn->prepare("SELECT 
    SUM(CASE WHEN status = 'Approved' AND payment_status = 'Unpaid' THEN 1 ELSE 0 END) as pending_payment,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_approval
    FROM bookings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stats = $result->fetch_assoc();

$total = $stats['pending_payment'] + $stats['pending_approval'];

echo json_encode([
    'total' => $total,
    'pending_payment' => $stats['pending_payment'],
    'pending_approval' => $stats['pending_approval']
]);
?>