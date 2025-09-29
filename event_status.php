<?php
require 'db.php';
session_start();

// Ensure customer is logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION["user_id"];
$name = $_SESSION["user_name"];

// Get all bookings for this user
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
    body { font-family: Arial, sans-serif; background-color: #f2f2f2; padding: 30px; }
    h2 { text-align: center; color: #f04e23; margin-bottom: 30px; }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
      text-align: left;
    }

    th {
      background-color: #f04e23;
      color: white;
    }

    .status-approved { color: green; font-weight: bold; }
    .status-rejected { color: red; font-weight: bold; }
    .status-pending  { color: orange; font-weight: bold; }
    .paid { color: green; }
    .unpaid { color: red; }
  </style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($name); ?> — Your Booking Status</h2>

<?php if ($result->num_rows > 0): ?>
<table>
  <tr>
    <th>ID</th>
    <th>Service</th>
    <th>Package</th>
    <th>Venue</th>
    <th>Event Date</th>
    <th>Guests</th>
    <th>Payment</th>
    <th>Status</th>
  </tr>

  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo ucfirst($row['service']); ?></td>
    <td><?php echo ucfirst($row['package']); ?></td>
    <td><?php echo htmlspecialchars($row['venue']); ?></td>
    <td><?php echo $row['event_date']; ?></td>
    <td><?php echo $row['guests']; ?></td>
    <td class="<?php echo $row['payment_status'] === 'Paid' ? 'paid' : 'unpaid'; ?>">
      <?php echo $row['payment_status']; ?>
    </td>
    <td class="status-<?php echo strtolower($row['status']); ?>">
      <?php echo $row['status']; ?>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php else: ?>
  <p style="text-align:center;">You have no bookings yet. <a href="services.php">Book a service</a></p>
<?php endif; ?>

</body>
</html>
