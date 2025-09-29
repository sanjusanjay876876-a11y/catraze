<?php
require 'db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's bookings
$stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Catraze</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h2 {
            color: #f04e23;
            text-align: center;
            margin-bottom: 30px;
        }
        .booking-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 5px solid #f04e23;
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .booking-id {
            font-size: 18px;
            font-weight: bold;
            color: #f04e23;
        }
        .booking-date {
            color: #6c757d;
            font-size: 14px;
        }
        .booking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        .detail-label {
            font-weight: bold;
            color: #495057;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .detail-value {
            color: #212529;
            font-size: 14px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        .payment-paid {
            background: #d4edda;
            color: #155724;
        }
        .payment-unpaid {
            background: #fff3cd;
            color: #856404;
        }
        .payment-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .booking-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: #f04e23;
            color: white;
        }
        .btn-primary:hover {
            background: #d63916;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #545b62;
        }
        .no-bookings {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }
        .amount {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #f04e23;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .message-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-top: 10px;
            font-style: italic;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Back to Home</a>
        
        <h2>📋 My Bookings</h2>
        
        <?php if (empty($bookings)): ?>
            <div class="no-bookings">
                <h3>No bookings found</h3>
                <p>You haven't made any bookings yet.</p>
                <a href="index.php" class="btn btn-primary">Book a Service</a>
            </div>
        <?php else: ?>
            <?php foreach ($bookings as $booking): ?>
                <div class="booking-card">
                    <div class="booking-header">
                        <div>
                            <div class="booking-id">Booking #<?= $booking['id'] ?></div>
                            <div class="booking-date">Created: <?= date('d M Y, h:i A', strtotime($booking['created_at'])) ?></div>
                        </div>
                        <div>
                            <span class="status-badge status-<?= strtolower($booking['status']) ?>"><?= $booking['status'] ?></span>
                            <span class="status-badge payment-<?= strtolower($booking['payment_status']) ?>"><?= $booking['payment_status'] ?></span>
                        </div>
                    </div>
                    
                    <div class="booking-details">
                        <div class="detail-item">
                            <div class="detail-label">Service</div>
                            <div class="detail-value"><?= ucfirst($booking['service_type']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Event Date</div>
                            <div class="detail-value"><?= date('d M Y', strtotime($booking['event_date'])) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Guests</div>
                            <div class="detail-value"><?= $booking['guests'] ?> people</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Total Amount</div>
                            <div class="detail-value amount">₹<?= number_format($booking['total_amount'], 2) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Venue</div>
                            <div class="detail-value"><?= $booking['venue'] ?></div>
                        </div>
                        <?php if (!empty($booking['transaction_id'])): ?>
                        <div class="detail-item">
                            <div class="detail-label">Transaction ID</div>
                            <div class="detail-value" style="font-family: monospace; font-size: 12px;"><?= $booking['transaction_id'] ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($booking['message'])): ?>
                        <div class="message-box">
                            <strong>Special Instructions:</strong> <?= htmlspecialchars($booking['message']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="booking-actions">
                        <?php if ($booking['status'] === 'Approved' && $booking['payment_status'] === 'Unpaid'): ?>
                            <a href="proceed_payment.php?booking_id=<?= $booking['id'] ?>" class="btn btn-success">
                                💳 Pay Now - ₹<?= number_format($booking['total_amount'], 2) ?>
                            </a>
                        <?php elseif ($booking['status'] === 'Pending'): ?>
                            <span class="btn btn-secondary" style="cursor: not-allowed;">
                                ⏳ Waiting for Admin Approval
                            </span>
                        <?php elseif ($booking['payment_status'] === 'Paid'): ?>
                            <span class="btn btn-success" style="cursor: default;">
                                ✅ Payment Completed
                            </span>
                        <?php elseif ($booking['status'] === 'Rejected'): ?>
                            <span class="btn" style="background: #dc3545; color: white; cursor: default;">
                                ❌ Booking Rejected
                            </span>
                        <?php endif; ?>
                        
                        <!-- You can add more actions like View Details, Cancel, etc. -->
                        <a href="#" onclick="showBookingDetails(<?= $booking['id'] ?>)" class="btn btn-secondary">
                            📄 View Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="btn btn-primary">📅 Book Another Service</a>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
    function showBookingDetails(bookingId) {
        // You can implement a modal or redirect to a detailed view
        alert('Booking details for ID: ' + bookingId + '\n\nYou can implement a detailed view modal here.');
    }
    
    // Auto-refresh page every 30 seconds to check for status updates
    setTimeout(function() {
        location.reload();
    }, 30000);
    </script>
</body>
</html>