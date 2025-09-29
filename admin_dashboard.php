<?php
require 'db.php';
session_start();

// Restrict access to logged-in admins
if (!isset($_SESSION["admin_id"])) {
  header("Location: admin_login.php");
  exit();
}

// Handle Approve/Reject actions
if (isset($_GET['action'], $_GET['id'])) {
  $id = intval($_GET['id']);
  $action = ($_GET['action'] === 'approve') ? 'Approved' : 'Rejected';

  $booking_stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
  $booking_stmt->bind_param("i", $id);
  $booking_stmt->execute();
  $booking_result = $booking_stmt->get_result();
  $booking_data = $booking_result->fetch_assoc();

  if ($booking_data) {
    $total_amount = $booking_data['total_amount'];

    // Update booking status and total amount
    $stmt = $conn->prepare("UPDATE bookings SET status = ?, total_amount = ? WHERE id = ?");
    $stmt->bind_param("sdi", $action, $total_amount, $id);
    $stmt->execute();
    $stmt->close();

    // Notify the user
    $user_id = $booking_data['user_id'];
    $msg = ($action === "Approved") 
      ? "✅ Your booking (ID: $id) has been approved. Total amount: ₹" . number_format($total_amount, 2) . ". Please proceed with payment."
      : "❌ Your booking (ID: $id) has been rejected.";

    $stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt2->bind_param("is", $user_id, $msg);
    $stmt2->execute();
    $stmt2->close();
  }

  header("Location: admin_dashboard.php");
  exit();
}

// Fetch all bookings with users
$sql = "SELECT b.*, u.name AS user_name, u.email 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        ORDER BY b.id DESC";
$result = $conn->query($sql);

// Statistics
$total_bookings = 0;
$pending_bookings = 0;
$approved_bookings = 0;
$paid_bookings = 0;
$total_revenue = 0;
$all_bookings = [];

if ($result) {
  $all_bookings = $result->fetch_all(MYSQLI_ASSOC);
  $total_bookings = count($all_bookings);
  foreach ($all_bookings as $booking) {
    if ($booking['status'] === 'Pending') $pending_bookings++;
    if ($booking['status'] === 'Approved') $approved_bookings++;
    if ($booking['payment_status'] === 'Paid') $paid_bookings++;
    if ($booking['payment_status'] === 'Paid') $total_revenue += $booking['total_amount'];
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Catraze</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      background: #fef9f4; /* warm background */
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #f5f5dc; /* beige */
      color: #333;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
      display: flex;
      flex-direction: column;
      border-right: 2px solid #e0d8c3;
    }
    .sidebar h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #b85c38;
    }
    .sidebar a {
      padding: 12px 20px;
      color: #333;
      text-decoration: none;
      display: block;
      transition: background 0.2s, color 0.2s;
    }
    .sidebar a:hover {
      background: #e0d8c3;
      color: #000;
    }

    /* Main content */
    .main {
      margin-left: 220px;
      padding: 20px;
      width: calc(100% - 220px);
    }

    /* Banner */
    .banner {
      background: #f5e6d7; /* warm banner */
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      margin-bottom: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .banner h1 {
      margin: 0;
      color: #b85c38;
      font-size: 28px;
    }
    .banner p {
      margin: 5px 0 0;
      color: #555;
      font-size: 16px;
    }

    /* Stats */
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin: 20px 0;
    }
    .stat-card {
      background: #fff8f0; /* warm card background */
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .stat-number {
      font-size: 2em;
      font-weight: bold;
      color: #b85c38;
    }
    .stat-label {
      color: #6c757d;
      font-size: 14px;
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    th {
      background: #b85c38;
      color: white;
      padding: 12px;
      font-size: 14px;
    }
    td {
      background: #fef8f0; /* warm beige rows */
      padding: 12px;
      font-size: 14px;
      color: #333;
      vertical-align: middle;
    }
    tr:nth-child(even) td {
      background: #fff4e1; /* alternating row color */
    }
    tr:hover td {
      background: #f5e0c6; /* hover effect */
    }

    /* Actions column */
    .actions {
      display: flex;
      flex-direction: column; /* stack buttons vertically */
      gap: 5px;               /* space between buttons */
    }
    .actions a {
      padding: 6px 8px;       /* smaller padding */
      font-size: 12px;
      text-align: center;
      border-radius: 4px;
      display: block;          /* full width in flex column */
      white-space: nowrap;
      text-decoration: none;
    }
    .approve { background: #28a745; color: #fff; }
    .reject { background: #dc3545; color: #fff; }
    .assign { background: #007bff; color: #fff; }
    .highlight-pending td { background-color: #fff3cd !important; }
    .highlight-approved td { background-color: #d4edda !important; }

  </style>
</head>
<body>

<!-- Sidebar -->

<div class="sidebar">
  <h2>Catraze Admin</h2>
  <a href="admin_dashboard.php">🏠 Dashboard</a>
  <a href="admin_users.php">👥 Users</a>
  <a href="notifications.php">🔔 Notifications</a>
  <a href="admin_workers.php">👷 Workers Management</a>
  <a href="worker_details.php">👷 Worker Details</a>
  <a href="add_worker.php">➕ Add Worker</a>
  <a href="admin_venues.php">🏛️ Manage Venues</a> <!-- Added link -->
  <a href="logout.php">🚪 Logout</a>
</div>


<!-- Main content -->
<div class="main">
  <!-- Banner -->
  <div class="banner">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['admin_name']); ?>!</p>
  </div>

  <!-- Stats cards -->
  <div class="stats-container">
    <div class="stat-card"><div class="stat-number"><?= $total_bookings ?></div><div class="stat-label">Total Bookings</div></div>
    <div class="stat-card"><div class="stat-number"><?= $pending_bookings ?></div><div class="stat-label">Pending Approval</div></div>
    <div class="stat-card"><div class="stat-number"><?= $approved_bookings ?></div><div class="stat-label">Approved</div></div>
    <div class="stat-card"><div class="stat-number"><?= $paid_bookings ?></div><div class="stat-label">Paid Bookings</div></div>
    <div class="stat-card"><div class="stat-number">₹<?= number_format($total_revenue) ?></div><div class="stat-label">Total Revenue</div></div>
  </div>

  <!-- Bookings table -->
  <table>
    <tr>
      <th>ID</th>
      <th>User</th>
      <th>Email</th>
      <th>Service</th>
      <th>Guests</th>
      <th>Items</th>
      <th>Stage Type</th>
      <th>Stage Size</th>
      <th>Total Amount</th>
      <th>Payment</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>

    <?php if ($all_bookings): ?>
      <?php foreach ($all_bookings as $row): 
        $items_list = json_decode($row['items'], true) ?? [];
        $items_str = implode(", ", $items_list);
        $row_class = ($row['status'] === 'Pending') ? 'highlight-pending' : (($row['status'] === 'Approved') ? 'highlight-approved' : '');
      ?>
      <tr class="<?= $row_class ?>">
        <td>#<?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['user_name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= ucfirst($row['service_type']) ?></td>
        <td><?= $row['guests'] ?></td>
        <td><?= $items_str ?></td>
        <td><?= htmlspecialchars($row['stage_type']) ?></td>
        <td><?= $row['stage_size'] ?></td>
        <td>₹<?= number_format($row['total_amount']) ?></td>
        <td><?= $row['payment_status'] ?></td>
        <td><?= $row['status'] ?></td>
        <td class="actions">
          <?php if ($row['status'] === 'Pending'): ?>
            <a href="?action=approve&id=<?= $row['id'] ?>" class="approve">✅ Approve</a>
            <a href="?action=reject&id=<?= $row['id'] ?>" class="reject">❌ Reject</a>
          <?php elseif ($row['status'] === 'Approved'): ?>
            <a href="worker_details.php?booking_id=<?= $row['id'] ?>" class="assign">👷 Assign Workers</a>
          <?php else: ?>
            <em style="font-size:12px;">No Actions</em>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
    <tr><td colspan="12" style="text-align:center;">No bookings found.</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
