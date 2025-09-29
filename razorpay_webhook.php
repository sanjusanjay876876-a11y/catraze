<?php
require 'db.php';

// Razorpay webhook secret (you can set this in your Razorpay dashboard)
$webhook_secret = 'your_webhook_secret_here';

// Get the raw POST body
$payload = file_get_contents('php://input');

// Get the signature from headers
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

// Verify webhook signature (optional but recommended)
if (!empty($webhook_secret)) {
    $expected_signature = hash_hmac('sha256', $payload, $webhook_secret);
    if (!hash_equals($expected_signature, $signature)) {
        http_response_code(400);
        exit('Invalid signature');
    }
}

// Parse the JSON payload
$data = json_decode($payload, true);

if (!$data) {
    http_response_code(400);
    exit('Invalid JSON');
}

// Handle payment success event
if ($data['event'] === 'payment.captured') {
    $payment = $data['payload']['payment']['entity'];
    $payment_id = $payment['id'];
    $amount = $payment['amount'] / 100; // Convert from paise to rupees
    $status = $payment['status'];
    
    // Extract booking_id from notes
    $booking_id = $payment['notes']['booking_id'] ?? null;
    
    if ($booking_id && $status === 'captured') {
        // Update booking payment status
        $stmt = $conn->prepare("UPDATE bookings SET 
            payment_status = 'Paid', 
            amount_paid = ?,
            transaction_id = ?, 
            status = 'Confirmed' 
            WHERE id = ?");
        $stmt->bind_param("dsi", $amount, $payment_id, $booking_id);
        
        if ($stmt->execute()) {
            // Log successful webhook processing
            error_log("Razorpay webhook: Payment confirmed for booking ID: $booking_id");
            
            // You can also send confirmation email/SMS here
            // sendBookingConfirmationEmail($booking_id);
        } else {
            error_log("Razorpay webhook: Failed to update booking ID: $booking_id");
        }
        $stmt->close();
    }
}

// Handle payment failed event
elseif ($data['event'] === 'payment.failed') {
    $payment = $data['payload']['payment']['entity'];
    $payment_id = $payment['id'];
    $booking_id = $payment['notes']['booking_id'] ?? null;
    
    if ($booking_id) {
        // Update booking payment status to failed
        $stmt = $conn->prepare("UPDATE bookings SET 
            payment_status = 'Failed', 
            transaction_id = ? 
            WHERE id = ?");
        $stmt->bind_param("si", $payment_id, $booking_id);
        $stmt->execute();
        $stmt->close();
        
        error_log("Razorpay webhook: Payment failed for booking ID: $booking_id");
    }
}

// Respond with 200 OK
http_response_code(200);
echo 'OK';
?>

<?php
// Optional: Function to send booking confirmation email
function sendBookingConfirmationEmail($booking_id) {
    global $conn;
    
    // Get booking and user details
    $stmt = $conn->prepare("
        SELECT b.*, u.name, u.email 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        WHERE b.id = ?
    ");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    
    if ($booking) {
        $to = $booking['email'];
        $subject = "Booking Confirmation - Catraze Events";
        $message = "Dear " . $booking['name'] . ",\n\n";
        $message .= "Your booking has been confirmed!\n\n";
        $message .= "Booking Details:\n";
        $message .= "Booking ID: #" . $booking['id'] . "\n";
        $message .= "Service: " . ucfirst($booking['service_type']) . "\n";
        $message .= "Event Date: " . date('d M Y', strtotime($booking['event_date'])) . "\n";
        $message .= "Guests: " . $booking['guests'] . "\n";
        $message .= "Amount Paid: ₹" . number_format($booking['total_amount'], 2) . "\n";
        $message .= "Payment ID: " . $booking['transaction_id'] . "\n\n";
        $message .= "We will contact you soon with further details.\n\n";
        $message .= "Thank you for choosing Catraze Events!";
        
        $headers = "From: noreply@catraze.com\r\n";
        $headers .= "Reply-To: support@catraze.com\r\n";
        
        mail($to, $subject, $message, $headers);
    }
}
?>