<?php
require 'db.php';
session_start();

// Only admin can access
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Delete worker
if (isset($_GET['delete'])) {
    $worker_id = intval($_GET['delete']);
    $conn->query("DELETE FROM permanent_workers WHERE id = $worker_id");
    header("Location: view_workers.php");
    exit();
}

// Fetch all workers
$result = $conn->query("SELECT * FROM permanent_workers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Workers - Admin</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; }
    .container { width: 80%; margin: 30px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.2); }
    h2 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background: #111; color: white; }
    a.btn { padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 14px; }
    .edit { background: #007bff; color: white; }
    .delete { background: #dc3545; color: white; }
    .add { display: inline-block; margin-bottom: 15px; background: #28a745; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Permanent Workers</h2>
    <a href="add_worker.php" class="add">➕ Add New Worker</a>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['contact']) ?></td>
        <td><?= htmlspecialchars($row['role']) ?></td>
        <td>
          <a href="edit_worker.php?id=<?= $row['id'] ?>" class="btn edit">✏ Edit</a>
          <a href="view_workers.php?delete=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Are you sure you want to delete this worker?');">🗑 Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
