<?php
require 'db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Add Worker
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_worker'])) {
    $name = trim($_POST['worker_name']);
    $role = $_POST['role'];
    $contact = trim($_POST['contact']);
    $salary = 700;

    $stmt = $conn->prepare("INSERT INTO permanent_workers (worker_name, role, contact, salary_per_day) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $role, $contact, $salary);
    $stmt->execute();
    $stmt->close();

    header("Location: permanent_workers.php");
    exit();
}

// Handle Delete Worker
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $wid = intval($_GET['delete']);
    $conn->query("DELETE FROM permanent_workers WHERE id = $wid");
    header("Location: permanent_workers.php");
    exit();
}

// Fetch permanent workers
$workers = $conn->query("SELECT * FROM permanent_workers ORDER BY role ASC, worker_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Permanent Workers - Admin</title>
    <style>
        body { font-family: Arial; padding:20px; background:#f4f4f4; }
        h2 { color:#f04e23; text-align:center; }
        .box { background:white; padding:20px; margin:20px auto; border-radius:10px; max-width:600px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        input, select { width:95%; padding:8px; margin:5px 0; }
        button { padding:10px; background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer; width:100%; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:10px; border-bottom:1px solid #ddd; text-align:center; }
        th { background:#f04e23; color:white; }
    </style>
</head>
<body>
<h2>Manage Permanent Workers</h2>

<div class="box">
    <h3>Add New Worker</h3>
    <form method="POST">
        <input type="text" name="worker_name" placeholder="Worker Name" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="Catering">Catering</option>
            <option value="Stage">Stage</option>
        </select>
        <input type="text" name="contact" placeholder="Contact Number" required>
        <button type="submit" name="add_worker">➕ Add Worker</button>
    </form>
</div>

<div class="box">
    <h3>Existing Permanent Workers</h3>
    <?php if ($workers->num_rows > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Contact</th>
            <th>Salary/Day</th>
            <th>Actions</th>
        </tr>
        <?php while($w = $workers->fetch_assoc()): ?>
        <tr>
            <td><?= $w['id'] ?></td>
            <td><?= htmlspecialchars($w['worker_name']) ?></td>
            <td><?= $w['role'] ?></td>
            <td><?= htmlspecialchars($w['contact']) ?></td>
            <td>₹<?= $w['salary_per_day'] ?></td>
            <td>
                <a href="?delete=<?= $w['id'] ?>" style="color:red;" onclick="return confirm('Delete this worker?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
    <p>No permanent workers added yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
