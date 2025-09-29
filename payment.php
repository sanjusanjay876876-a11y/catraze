<?php
require 'db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$success = $error = "";

// Get booking ID from URL
if (!isset($_GET['booking_id'])) {
  $error = "Invalid request. No booking selected.";
} else {
  $booking_id = intval($_GET['booking_id']);

  // Fetch booking details
  $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
  $stmt->bind_param("ii", $booking_id, $user_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $booking = $result->fetch_assoc();
  $stmt->close();

  if (!$booking) {
    $error = "Booking not found.";
  } elseif ($booking['status'] !== "Approved") {
    $error = "⏳ Payment not allowed until admin approves your booking.";
  } elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Simulate payment success
    $update = $conn->prepare("UPDATE bookings SET payment_status = 'Paid' WHERE id = ?");
    $update->bind_param("i", $booking_id);
    if ($update->execute()) {
      $success = "✅ Payment successful! Your booking is now confirmed.";
    } else {
      $error = "❌ Payment failed. Try again.";
    }
    $update->close();
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment - Catraze</title>
  <style>
    body { font-family: Arial; background: #f2f2f2; padding: 30px; }
    .container {
      max-width: 500px;
      margin: auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 { text-align: center; color: #f04e23; }

    .info {
      background-color: #fafafa;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .info p { margin: 8px 0; }

    button {
      background-color: #28a745;
      color: white;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover { background-color: #218838; }

    .success { text-align: center; color: green; margin-bottom: 10px; }
    .error { text-align: center; color: red; margin-bottom: 10px; }
  </style>
</head>
<body>

<div class="container">
  <h2>Complete Your Payment</h2>

  <?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
  <?php elseif ($error): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>

  <?php if (isset($booking) && $booking && !$success && $booking['status'] === "Approved"): ?>
    <div class="info">
      <p><strong>Service:</strong> <?php echo ucfirst($booking['service_type']); ?></p>
      <p><strong>Package:</strong> <?php echo ucfirst($booking['package_type']); ?></p>
      <p><strong>Venue:</strong> <?php echo htmlspecialchars($booking['venue']); ?></p>
      <p><strong>Guests:</strong> <?php echo $booking['guests']; ?></p>
      <p><strong>Estimated Price:</strong> ₹<?php echo $booking['guests'] * 500; ?>/-</p>
    </div>

    <form method="POST">
      <button type="submit">💳 Pay Now</button>
    </form>
  <?php endif; ?>
</div>

</body>
</html>
