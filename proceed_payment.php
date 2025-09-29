<?php
require 'db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = $_GET['booking_id'] ?? '';
$dummy_mode = $_GET['dummy'] ?? false; // Add dummy mode parameter
$error = $success = "";

// Dummy pricing for testing
if ($dummy_mode) {
    $booking = [
        'id' => 'DEMO-001',
        'service_type' => 'catering',
        'event_date' => date('Y-m-d', strtotime('+7 days')),
        'guests' => 50,
        'venue' => 'Test Venue, Mumbai',
        'status' => 'Approved',
        'payment_status' => 'Unpaid',
        'total_amount' => 99 // Dummy amount for testing
    ];
} else {
    // Validate and get booking details
    if (!empty($booking_id)) {
        $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $booking_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $booking = $result->fetch_assoc();
        
        if (!$booking) {
            die("Invalid booking ID or unauthorized access.");
        }
        
        // Check if booking is approved
        if ($booking['status'] !== 'Approved') {
            die("This booking is not yet approved by admin. Please wait for approval.");
        }
        
        // Check if already paid
        if ($booking['payment_status'] === 'Paid') {
            die("This booking has already been paid for.");
        }
        
    } else {
        die("Booking ID is required.");
    }
}

// Handle payment initiation
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['proceed_payment'])) {
    // Get user details for Razorpay
    $user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user_data = $user_result->fetch_assoc();
    
    // Prepare Razorpay data
    $_SESSION['razorpay_data'] = [
        'booking_id' => $booking['id'],
        'amount' => $booking['total_amount'] * 100, // Convert to paise
        'user_name' => $user_data['name'] ?? $user_data['username'] ?? 'Customer',
        'user_email' => $user_data['email'] ?? '',
        'user_phone' => $user_data['phone'] ?? $user_data['mobile'] ?? '',
        'service_type' => ucfirst($booking['service_type']),
        'event_date' => $booking['event_date']
    ];
    
    $success = "Redirecting to payment gateway...";
    echo "<script>
        setTimeout(function() {
            document.getElementById('razorpay-button').click();
        }, 1000);
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proceed to Payment - Catraze</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h2 {
            color: #f04e23;
            text-align: center;
            margin-bottom: 30px;
        }
        .booking-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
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
            font-size: 20px;
        }
        .status-approved {
            color: #28a745;
            font-weight: bold;
        }
        .payment-methods {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .payment-methods h4 {
            color: #28a745;
            margin-top: 0;
        }
        .payment-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 15px 0;
        }
        .payment-option {
            background: white;
            border: 2px solid #28a745;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
            color: #28a745;
        }
        .upi-highlight {
            background: #007bff !important;
            color: white !important;
            border-color: #007bff !important;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            margin: 10px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            border: none;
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
        .text-center {
            text-align: center;
        }
        .msg {
            text-align: center;
            font-weight: bold;
            margin: 20px 0;
        }
        .success {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
        .security-note {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .upi-apps {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 15px 0;
            flex-wrap: wrap;
        }
        .upi-app {
            background: white;
            border: 2px solid #007bff;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            min-width: 80px;
        }
        .upi-app img {
            width: 40px;
            height: 40px;
            margin-bottom: 5px;
        }
        .discount-banner {
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Proceed to Payment</h2>
        
        <?php if ($success): ?>
            <div class="msg success"><?= $success; ?></div>
        <?php elseif ($error): ?>
            <div class="msg error"><?= $error; ?></div>
        <?php elseif ($dummy_mode && isset($_GET['success'])): ?>
            <div class="msg success">Demo payment completed successfully! This was a test transaction.</div>
        <?php endif; ?>
        
        <div class="booking-details">
            <h3>Booking Details <?php if ($dummy_mode): ?><span style="background: #007bff; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; margin-left: 10px;">DEMO MODE</span><?php endif; ?></h3>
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
                <span class="label">Status:</span>
                <span class="value status-approved">Approved</span>
            </div>
            <div class="detail-row">
                <span class="label">Total Amount:</span>
                <span class="value amount">₹<?= number_format($booking['total_amount'], 2) ?></span>
            </div>
        </div>
        
        <div class="discount-banner">
            Pay with UPI and get instant confirmation! No processing delays.
            <?php if (!$dummy_mode): ?>
                <br><a href="proceed_payment.php?dummy=1" style="color: white; text-decoration: underline;">Try Demo Payment (₹99)</a>
            <?php endif; ?>
        </div>
        
        <div class="payment-methods">
            <h4>Available Payment Methods</h4>
            <p>Pay securely using any of these methods (UPI recommended for fastest processing):</p>
            <div class="payment-options">
                <div class="payment-option upi-highlight">UPI (Recommended)</div>
                <div class="payment-option">Credit/Debit Card</div>
                <div class="payment-option">Net Banking</div>
                <div class="payment-option">Wallets</div>
            </div>
            
            <div class="upi-apps">
                <div class="upi-app">
                    <div style="font-size: 30px;">📱</div>
                    <div style="font-size: 12px;">Google Pay</div>
                </div>
                <div class="upi-app">
                    <div style="font-size: 30px;">💰</div>
                    <div style="font-size: 12px;">PhonePe</div>
                </div>
                <div class="upi-app">
                    <div style="font-size: 30px;">🔵</div>
                    <div style="font-size: 12px;">Paytm</div>
                </div>
                <div class="upi-app">
                    <div style="font-size: 30px;">🟣</div>
                    <div style="font-size: 12px;">BHIM UPI</div>
                </div>
            </div>
        </div>
        
        <div class="security-note">
            <strong>Secure Payment:</strong> Your payment is processed through Razorpay's secure gateway. 
            We do not store your payment information. All transactions are encrypted and secure. 
            UPI payments are processed instantly!
        </div>
        
        <div class="text-center">
            <form method="POST" style="display: inline;">
                <button type="submit" name="proceed_payment" class="btn btn-primary">
                    Pay Now - ₹<?= number_format($booking['total_amount'], 2) ?>
                </button>
            </form>
            <a href="user_bookings.php" class="btn btn-secondary">Back to My Bookings</a>
        </div>
    </div>
    
    <!-- Hidden Razorpay Button -->
    <?php if (isset($_SESSION['razorpay_data'])): ?>
    <button id="razorpay-button" style="display: none;"></button>

    <script>
    document.getElementById('razorpay-button').onclick = function(e) {
      var options = {
        "key": "rzp_test_RIZ6VfQgTUV4t6", // Replace with your actual key
        "amount": <?= $_SESSION['razorpay_data']['amount']; ?>,
        "currency": "INR",
        "name": "Catraze Events",
        "description": "<?= $_SESSION['razorpay_data']['service_type']; ?> Service Booking",
        "order_id": "", // You can generate order_id for better tracking
        "handler": function (response) {
          // Payment successful - redirect to success page
          <?php if ($dummy_mode): ?>
          alert('Demo Payment Successful!\\nPayment ID: ' + response.razorpay_payment_id + '\\nAmount: ₹99\\n\\nThis was a test transaction - no real money was charged.');
          window.location.href = 'proceed_payment.php?dummy=1&success=1';
          <?php else: ?>
          window.location.href = 'payment_success.php?payment_id=' + response.razorpay_payment_id + 
                               '&booking_id=' + <?= $booking['id']; ?>;
          <?php endif; ?>
        },
        "prefill": {
          "name": "<?= $_SESSION['razorpay_data']['user_name']; ?>",
          "email": "<?= $_SESSION['razorpay_data']['user_email']; ?>",
          "contact": "<?= $_SESSION['razorpay_data']['user_phone']; ?>"
        },
        "notes": {
          "booking_id": "<?= $_SESSION['razorpay_data']['booking_id']; ?>",
          "service_type": "<?= $_SESSION['razorpay_data']['service_type']; ?>",
          "event_date": "<?= $_SESSION['razorpay_data']['event_date']; ?>"
        },
        "theme": {
          "color": "#f04e23"
        },
        "method": {
          "upi": true,
          "card": true,
          "netbanking": true,
          "wallet": true,
          "emi": true,
          "paylater": true
        },
        "config": {
          "display": {
            "blocks": {
              "upi": {
                "name": "UPI",
                "instruments": [
                  {
                    "method": "upi",
                    "flows": ["intent", "collect", "qr"]
                  }
                ]
              },
              "cards": {
                "name": "Cards"
              },
              "netbanking": {
                "name": "Netbanking"
              },
              "wallet": {
                "name": "Wallet"
              },
              "emi": {
                "name": "EMI"
              },
              "paylater": {
                "name": "Pay Later"
              }
            },
            "sequence": ["upi", "cards", "emi", "netbanking", "wallet", "paylater"],
            "preferences": {
              "show_default_blocks": true
            }
          }
        },
        "config": {
          "display": {
            "blocks": {
              "upi": {
                "name": "Pay using UPI",
                "instruments": [
                  {
                    "method": "upi",
                    "flows": ["intent", "collect", "qr"]
                  }
                ]
              },
              "card": {
                "name": "Credit/Debit Card"
              },
              "netbanking": {
                "name": "Net Banking"
              },
              "wallet": {
                "name": "Wallets"
              }
            },
            "sequence": ["upi", "card", "netbanking", "wallet"],
            "preferences": {
              "show_default_blocks": true
            }
          }
        },
        "modal": {
          "ondismiss": function() {
            alert('Payment cancelled. You can retry payment anytime from this page.');
            location.reload();
          }
        }
      };
      
      var rzp = new Razorpay(options);
      
      // Handle payment failure
      rzp.on('payment.failed', function (response) {
        alert('Payment failed: ' + response.error.description);
        console.log('Payment failed:', response);
      });
      
      rzp.open();
      e.preventDefault();
    }
    </script>

    <?php unset($_SESSION['razorpay_data']); ?>
    <?php endif; ?>
</body>
</html>