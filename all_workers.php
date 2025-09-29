<?php
require 'db.php';
session_start();

// ✅ Only admin can access
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Fetch all permanent workers with assignment count and total salary paid
$query = "
    SELECT w.id, w.worker_name, w.phone, w.role,
           COUNT(bw.id) AS total_assignments,
           IFNULL(SUM(wp.amount),0) AS total_paid
    FROM permanent_workers w
    LEFT JOIN booking_workers bw ON w.id = bw.worker_id
    LEFT JOIN worker_payments wp ON w.id = wp.worker_id
    GROUP BY w.id
    ORDER BY w.id ASC
";

$workers = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Permanent Workers</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px; }
        h2 { color:#f04e23; text-align:center; }
        .box { background:white; padding:20px; margin:20px auto; border-radius:10px; max-width:1000px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:12px; border-bottom:1px solid #ddd; text-align:center; }
        th { background:#f04e23; color:white; }
        tr:hover { background:#f9f9f9; }
        .btn { padding:6px 12px; border:none; border-radius:5px; cursor:pointer; text-decoration:none; }
        .add-btn { background:#28a745; color:white; }
        .view-btn { background:#007bff; color:white; }
    </style>
</head>
<body>

<h2>Permanent Workers - Catraze Events</h2>

<div class="box">
    <a href="add_worker.php" class="btn add-btn">➕ Add New Worker</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Total Assignments</th>
            <th>Total Salary Paid</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $workers->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['worker_name']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['role']) ?></td>
            <td><?= $row['total_assignments'] ?></td>
            <td>₹<?= $row['total_paid'] ?></td>
            <td>
                <a href="worker_payment_history.php?worker_id=<?= $row['id'] ?>" class="btn view-btn">📜 View History</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
