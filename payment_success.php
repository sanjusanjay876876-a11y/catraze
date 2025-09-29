<?php
require 'db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$payment_id = $_GET['payment_id'] ?? '';
$booking_id = $_GET['booking_id'] ?? '';
$error = '';
$success = '';

if (!empty($payment_id) && !empty($booking_id)) {
    // Verify the payment with Razorpay API (optional but recommended)
    // For now, we'll just update the database
    
    // Update booking payment status
    $stmt = $conn->prepare("UPDATE bookings SET 
        payment_status = 'Paid', 
        transaction_id = ?, 
        status = 'Confirmed' 
        WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $payment_id, $booking_id, $_SESSION['user_id']);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $success = "Payment successful! Your booking has been confirmed.";
        
        // Get booking details for display
        $booking_stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
        $booking_stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
        $booking_stmt->execute();
        $booking_result = $booking_stmt->get_result();
        $booking = $booking_result->fetch_assoc();
    } else {
        $error = "Error updating payment status. Please contact support.";
    }
} else {
    $error = "Invalid payment details.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - Catraze</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .success-icon {
            color: #28a745;
            font-size: 64px;
            margin-bottom: 20px;
        }
        .error-icon {
            color: #dc3545;
            font-size: 64px;
            margin-bottom: 20px;
        }
        h2 {
            color: #f04e23;
            margin-bottom: 30px;
        }
        .success-msg {
            color: #28a745;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .error-msg {
            color: #dc3545;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .booking-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        .booking-details h3 {
            color: #f04e23;
            margin-top: 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #495057;
        }
        .value {
            color: #212529;
        }
        .amount {
            color: #28a745;
            font-weight: bold;
            font-size: 18px;
        }
        .buttons {
            margin-top: 30px;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 10px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: #f04e23;
            color: white;
        }
        .btn-primary:hover {
            background: #d63916;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #545b62;
        }
        .payment-id {
            background: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            margin: 15px 0;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success && isset($booking)): ?>
            <div class="success-icon">✅</div>
            <h2>Payment Successful!</h2>
            <div class="success-msg"><?= $success ?></div>
            
            <div class="booking-details">
                <h3>Booking Details</h3>
                <div class="detail-row">
                    <span class="label">Booking ID:</span>
                    <span class="value">#<?= $booking['id'] ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Service:</span>
                    <span class="value"><?= ucfirst($booking['service_type']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Event Date:</span>
                    <span class="value"><?= date('d M Y', strtotime($booking['event_date'])) ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Guests:</span>
                    <span class="value"><?= $booking['guests'] ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Venue:</span>
                    <span class="value"><?= $booking['venue'] ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Amount Paid:</span>
                    <span class="value amount">₹<?= number_format($booking['total_amount'], 2) ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Payment Status:</span>
                    <span class="value" style="color: #28a745;">✅ <?= $booking['payment_status'] ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Booking Status:</span>
                    <span class="value" style="color: #28a745;">✅ <?= $booking['status'] ?></span>
                </div>
            </div>
            
            <div class="payment-id">
                <strong>Payment ID:</strong> <?= $payment_id ?>
            </div>
            
            <p style="color: #6c757d; margin: 20px 0;">
                <strong>Thank you for your booking!</strong><br>
                Your payment has been processed successfully. We will contact you soon with further details about your event.
            </p>
            
        <?php else: ?>
            <div class="error-icon">❌</div>
            <h2>Payment Error</h2>
            <div class="error-msg"><?= $error ?: 'Something went wrong with your payment.' ?></div>
            
            <p style="color: #6c757d; margin: 20px 0;">
                If you have been charged, please contact our support team with your transaction details.
            </p>
        <?php endif; ?>
        
        <div class="buttons">
            <a href="user_bookings.php" class="btn btn-primary">View My Bookings</a>
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</body>
</html>