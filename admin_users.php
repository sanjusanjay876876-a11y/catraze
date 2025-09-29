<?php
require 'db.php';
session_start();

// Restrict access to logged-in admins only
if (!isset($_SESSION["admin_id"])) {
  header("Location: admin_login.php");
  exit();
}

// Handle user deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
  $delete_id = intval($_GET['delete']);
  $conn->query("DELETE FROM users WHERE id = $delete_id");
  header("Location: admin_users.php");
  exit();
}

// Handle search
$search = "";
if (isset($_GET["search"])) {
  $search = trim($_GET["search"]);
  $stmt = $conn->prepare("SELECT u.*, 
        (SELECT COUNT(*) FROM bookings WHERE bookings.user_id = u.id) AS booking_count 
        FROM users u 
        WHERE u.name LIKE CONCAT('%', ?, '%') OR u.email LIKE CONCAT('%', ?, '%') 
        ORDER BY u.created_at DESC");
  $stmt->bind_param("ss", $search, $search);
  $stmt->execute();
  $result = $stmt->get_result();
} elseif (isset($_GET['nobookings'])) {
  $result = $conn->query("SELECT u.*, 
    (SELECT COUNT(*) FROM bookings WHERE bookings.user_id = u.id) AS booking_count 
    FROM users u 
    HAVING booking_count = 0
    ORDER BY u.created_at DESC");
} else {
  $result = $conn->query("SELECT u.*, 
    (SELECT COUNT(*) FROM bookings WHERE bookings.user_id = u.id) AS booking_count 
    FROM users u 
    ORDER BY u.created_at DESC");
}

// Count total users
$total_users_result = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_users = $total_users_result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Registered Users</title>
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

    /* Form */
    form {
      text-align: center;
      margin-top: 20px;
    }
    input[type="text"] {
      padding: 8px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    input[type="submit"] {
      padding: 8px 15px;
      border: none;
      border-radius: 4px;
      background: #b85c38;
      color: white;
      cursor: pointer;
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 30px;
      border-radius: 6px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    th {
      background-color: #b85c38;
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
      background: #fff4e1;
    }
    tr:hover td {
      background: #f5e0c6;
    }

    /* Actions column */
    .actions {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .actions a button {
      padding: 6px 8px;
      font-size: 12px;
      text-align: center;
      border-radius: 4px;
      border: none;
      display: block;
      width: 100%;
      cursor: pointer;
      white-space: nowrap;
    }
    .actions .view-btn { background: #007bff; color: #fff; }
    .actions .delete-btn { background: #dc3545; color: #fff; }
    .actions .view-btn:hover { background: #0056b3; }
    .actions .delete-btn:hover { background: #a71d2a; }

    /* Go back arrow */
    .go-back-arrow {
      position: fixed;
      top: 10px;
      left: 15px;
      background: transparent;       
      border: 2px solid #b85c38;     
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
    .go-back-arrow::after {
      content: attr(data-tooltip);
      position: absolute;
      top: -35px; 
      left: 50%;
      transform: translateX(-50%);
      background: #b85c38; 
      color: #fff;
      padding: 5px 10px;
      font-size: 12px;
      border-radius: 4px;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s, transform 0.3s;
    }
    .go-back-arrow:hover::after {
      opacity: 1;
      transform: translateX(-50%) translateY(-5px);
    }
    .go-back-arrow:hover {
      background: #b85c38;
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
      0%   { box-shadow: 0 0 5px rgba(184,92,56,0.6), 0 0 10px rgba(184,92,56,0.4); }
      50%  { box-shadow: 0 0 12px rgba(184,92,56,0.8), 0 0 25px rgba(184,92,56,0.6); }
      100% { box-shadow: 0 0 5px rgba(184,92,56,0.6), 0 0 10px rgba(184,92,56,0.4); }
    }
    @keyframes nudge {
      0%   { transform: rotate(-45deg) translateX(0); }
      50%  { transform: rotate(-45deg) translateX(-3px); }
      100% { transform: rotate(-45deg) translateX(0); }
    }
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
  <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">
  <!-- Banner -->
  <div class="banner">
    <h1>Registered Users</h1>
    <p>Total Users: <?= $total_users ?></p>
  </div>

  <!-- Search form -->
  <form method="GET">
    <input type="text" name="search" placeholder="Search by name or email..." value="<?= htmlspecialchars($search) ?>">
    <input type="submit" value="Search">
  </form>

  <!-- Users table -->
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Mobile</th>
      <th>Bookings</th>
      <th>Registered On</th>
      <th>Actions</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['mobile']) ?></td>
        <td style="color:<?= $row['booking_count'] > 0 ? 'green' : 'red'; ?>;">
          <?= $row['booking_count'] ?>
        </td>
        <td><?= $row['created_at'] ?></td>
        <td class="actions">
          <a href="admin_user_bookings.php?id=<?= $row['id'] ?>">
            <button type="button" class="view-btn">View Bookings</button>
          </a>
          <a href="admin_users.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?');">
            <button type="button" class="delete-btn">Delete</button>
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="7" style="text-align:center;">No users found.</td></tr>
    <?php endif; ?>
  </table>

  <p style="text-align:center; margin-top:10px;">
    <a href="admin_users.php?nobookings=1">👥 Show users with no bookings</a>
  </p>

</div>

<!-- Floating Go Back Arrow -->
<a href="admin_dashboard.php" class="go-back-arrow" data-tooltip="Go to Dashboard">
  <span class="arrow-left"></span>
</a>

</body>
</html>
