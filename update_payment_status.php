<?php
require 'db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit(json_encode(['error' => 'Unauthorized']));
}

$user_id = $_SESSION['user_id'];

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['booking_id']) || !isset($input['status'])) {
    http_response_code(400);
    exit(json_encode(['error' => 'Invalid input']));
}

$booking_id = $input['booking_id'];
$status = $input['status'];
$error = $input['error'] ?? '';

try {
    // Update order status based on payment result
    $stmt = $conn->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE booking_id = ? AND user_id = ?");
    $stmt->bind_param("sii", $status, $booking_id, $user_id);
    $stmt->execute();
    
    if ($status === 'failed') {
        // Add failure notification
        $message = "❌ Payment failed for booking #$booking_id. Reason: $error. Please try again.";
        $stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $message);
        $stmt->execute();
    }
    
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>