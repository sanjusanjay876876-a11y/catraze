<?php
require 'db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Fetch bookings of logged-in user
$stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Bookings - Catraze</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; padding: 30px; }
    h2 { text-align: center; color: #f04e23; }
    table {
      width: 100%; border-collapse: collapse; margin-top: 20px;
      background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    th, td {
      padding: 12px; text-align: center; border-bottom: 1px solid #ddd; font-size: 14px;
    }
    th { background: #f04e23; color: white; }

    /* Status colors */
    .status-approved { color: green; font-weight: bold; }
    .status-rejected { color: red; font-weight: bold; }
    .status-pending { color: orange; font-weight: bold; }

    /* Payment colors */
    .payment-paid { color: green; font-weight: bold; }
    .payment-unpaid { color: red; font-weight: bold; }

    /* Pay Now button */
    .pay-btn {
      background: green; color: white; padding: 6px 12px;
      border-radius: 5px; text-decoration: none; font-size: 13px;
      transition: 0.3s;
    }
    .pay-btn:hover { background: darkgreen; }
  </style>
</head>


<!-- Floating Go Back Arrow -->
<a href="javascript:history.back()" class="go-back-arrow" data-tooltip="Go Back">
  <span class="arrow-left"></span>
</a>

<style>
.go-back-arrow {
  position: fixed;
  top: 10px;
  left: 15px;
  background: transparent;       
  border: 2px solid #28a745;     /* Green border */
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: all 0.3s ease;
  z-index: 1000;
  opacity: 0.95;                  
  animation: bounceIn 1s ease, pulse 2s infinite;
}

/* Tooltip styling (green background now) */
.go-back-arrow::after {
  content: attr(data-tooltip);
  position: absolute;
  top: -35px; /* Above arrow */
  left: 50%;
  transform: translateX(-50%);
  background: #28a745; /* Green background */
  color: #fff;
  padding: 5px 10px;
  font-size: 12px;
  border-radius: 4px;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s, transform 0.3s;
}

/* Show tooltip on hover */
.go-back-arrow:hover::after {
  opacity: 1;
  transform: translateX(-50%) translateY(-5px);
}

.go-back-arrow:hover {
  background: #28a745;
  transform: scale(1.15);
  opacity: 1;                    
}

.arrow-left {
  display: inline-block;
  width: 8px;
  height: 8px;
  border-top: 2px solid white;
  border-left: 2px solid white;
  transform: rotate(-45deg);
  margin-left: 3px;
  filter: drop-shadow(0 0 4px rgba(255,255,255,0.8));
  animation: nudge 1.5s infinite ease-in-out;
}

.go-back-arrow:hover .arrow-left {
  filter: drop-shadow(0 0 8px rgba(255,255,255,1));
  transform: rotate(-45deg) scale(1.1);
}

@keyframes bounceIn {
  0%   { transform: scale(0.5); opacity: 0; }
  60%  { transform: scale(1.2); opacity: 1; }
  80%  { transform: scale(0.9); }
  100% { transform: scale(1); }
}

@keyframes pulse {
  0%   { box-shadow: 0 0 5px rgba(40,167,69,0.6), 0 0 10px rgba(40,167,69,0.4); }
  50%  { box-shadow: 0 0 12px rgba(40,167,69,0.8), 0 0 25px rgba(40,167,69,0.6); }
  100% { box-shadow: 0 0 5px rgba(40,167,69,0.6), 0 0 10px rgba(40,167,69,0.4); }
}

@keyframes nudge {
  0%   { transform: rotate(-45deg) translateX(0); }
  50%  { transform: rotate(-45deg) translateX(-3px); }
  100% { transform: rotate(-45deg) translateX(0); }
}
</style>



<body>

<h2>My Bookings</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Service</th>
    <th>Package</th>
    <th>Date</th>
    <th>Guests</th>
    <th>Venue</th>
    <th>Status</th>
    <th>Payment</th>
    <th>Workers</th>
  </tr>

  <?php while ($row = $result->fetch_assoc()): ?>
    <?php
      // Fetch workers for this booking
      $wid = $row['id'];
      $w = $conn->query("SELECT workers_count, total_salary FROM workers WHERE booking_id = $wid")->fetch_assoc();
    ?>
    <tr>
      <td><?= $row['id']; ?></td>
      <td><?= ucfirst($row['service_type']); ?></td>
      <td><?= ucfirst($row['package_type']); ?></td>
      <td><?= $row['event_date']; ?></td>
      <td><?= $row['guests']; ?></td>
      <td><?= htmlspecialchars($row['venue']); ?></td>

      <!-- Status -->
      <td class="status-<?= strtolower($row['status']); ?>">
        <?= $row['status']; ?>
      </td>

      <!-- Payment -->
      <td>
        <?php if ($row['status'] === 'Approved' && $row['payment_status'] === 'Unpaid'): ?>
          <a href="payment.php?booking_id=<?= $row['id']; ?>" class="pay-btn">Pay Now</a>
        <?php else: ?>
          <span class="payment-<?= strtolower($row['payment_status']); ?>">
            <?= $row['payment_status']; ?>
          </span>
        <?php endif; ?>
      </td>

      <!-- Workers -->
      <td>
        <?php if ($w): ?>
          👷 <?= $w['workers_count']; ?> Workers <br>
          💰 ₹<?= $w['total_salary']; ?>
        <?php else: ?>
          <span style="color:gray;">Not Assigned</span>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
