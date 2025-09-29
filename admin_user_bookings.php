<?php
require 'db.php';
session_start();

// Only admin can access
if (!isset($_SESSION["admin_id"])) {
  header("Location: admin_login.php");
  exit();
}

// Get user id from query
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("Invalid user ID");
}
$user_id = intval($_GET['id']);

// Fetch user info
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

if (!$user) {
  die("User not found.");
}

// Fetch user bookings
$booking_stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY id DESC");
$booking_stmt->bind_param("i", $user_id);
$booking_stmt->execute();
$bookings = $booking_stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>User Bookings - Catraze</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; padding: 20px; }
    h2, h3 { text-align: center; color: #f04e23; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    th, td {
      padding: 10px;
      text-align: center;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
    }
    th {
      background-color: #f04e23;
      color: white;
    }
    .status-approved { color: green; font-weight: bold; }
    .status-rejected { color: red; font-weight: bold; }
    .status-pending { color: orange; font-weight: bold; }
    .assign-btn {
      background: #007bff;
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 12px;
    }
    .assign-btn:hover { background: #0056b3; }
  </style>
</head>

<body>

<!-- Floating Go Back Arrow -->
<a href="javascript:history.back()" class="go-back-arrow" data-tooltip="Go Back">
  <span class="arrow-left"></span>
</a>
<style>
.go-back-arrow {
  position: fixed; top: 10px; left: 15px;
  background: transparent; border: 2px solid #28a745;
  width: 32px; height: 32px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  text-decoration: none; transition: all 0.3s ease; z-index: 1000;
  opacity: 0.95;
}
.go-back-arrow::after {
  content: attr(data-tooltip); position: absolute;
  top: -35px; left: 50%; transform: translateX(-50%);
  background: #28a745; color: #fff; padding: 5px 10px;
  font-size: 12px; border-radius: 4px; white-space: nowrap;
  opacity: 0; pointer-events: none; transition: opacity 0.3s, transform 0.3s;
}
.go-back-arrow:hover::after { opacity: 1; transform: translateX(-50%) translateY(-5px); }
.go-back-arrow:hover { background: #28a745; transform: scale(1.15); opacity: 1; }
.arrow-left { display: inline-block; width: 8px; height: 8px; border-top: 2px solid white; border-left: 2px solid white; transform: rotate(-45deg); margin-left: 3px; }
</style>

<h2>Bookings for <?php echo htmlspecialchars($user['name']); ?></h2>
<h3>Email: <?php echo htmlspecialchars($user['email']); ?> | Mobile: <?php echo htmlspecialchars($user['mobile']); ?></h3>

<table>
  <tr>
    <th>ID</th>
    <th>Service</th>
    <th>Date</th>
    <th>Guests</th>
    <th>Venue</th>
    <th>Status</th>
    <th>Payment</th>
    <th>Workers</th>
    <th>Action</th>
  </tr>

  <?php if ($bookings->num_rows > 0): ?>
    <?php while ($row = $bookings->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo ucfirst($row['service_type']); ?></td>
        <td><?php echo $row['event_date']; ?></td>
        <td><?php echo $row['guests']; ?></td>
        <td><?php echo htmlspecialchars($row['venue']); ?></td>
        
        <!-- Status -->
        <td class="status-<?php echo strtolower($row['status']); ?>">
          <?php echo $row['status']; ?>
        </td>

        <!-- Payment -->
        <td><?php echo $row['payment_status']; ?></td>

        <!-- Workers -->
        <td>
          <?php
            $wid = $row['id'];
            $w = $conn->query("SELECT COUNT(*) AS workers_count, SUM(total_salary) AS total_salary 
                                FROM workers WHERE booking_id = $wid")->fetch_assoc();
            if ($w && $w['workers_count'] > 0) {
              echo $w['workers_count'] . " Workers (₹" . $w['total_salary'] . ")";
            } else {
              echo "Not Assigned";
            }
          ?>
        </td>

        <!-- Assign Workers Button -->
        <td>
          <?php if ($row['status'] === "Approved"): ?>
            <a href="assign_workers.php?booking_id=<?php echo $row['id']; ?>" class="assign-btn">Assign Workers</a>
          <?php else: ?>
            <em>Pending/Rej.</em>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="10">No bookings found.</td></tr>
  <?php endif; ?>
</table>

</body>
</html>
