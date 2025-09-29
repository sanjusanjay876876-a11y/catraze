<?php
require 'db.php';
session_start();

// ✅ Only admin can access
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Validate worker_id
if (!isset($_GET['worker_id']) || !is_numeric($_GET['worker_id'])) {
    die("Invalid Worker ID");
}
$worker_id = intval($_GET['worker_id']);

// ✅ Fetch worker details
$stmt = $conn->prepare("SELECT * FROM permanent_workers WHERE id = ?");
$stmt->bind_param("i", $worker_id);
$stmt->execute();
$worker = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$worker) {
    die("Worker not found.");
}

// ✅ Fetch worker payments
$stmt = $conn->prepare("
    SELECT wp.id, wp.amount, wp.payment_date, b.id AS booking_id
    FROM worker_payments wp
    LEFT JOIN bookings b ON wp.booking_id = b.id
    WHERE wp.worker_id = ?
    ORDER BY wp.payment_date DESC
");
$stmt->bind_param("i", $worker_id);
$stmt->execute();
$payments = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment History - <?= htmlspecialchars($worker['worker_name']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px; }
        h2 { color:#f04e23; text-align:center; }
        .box { background:white; padding:20px; margin:20px auto; border-radius:10px; max-width:800px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:12px; border-bottom:1px solid #ddd; text-align:center; }
        th { background:#f04e23; color:white; }
        tr:hover { background:#f9f9f9; }
        .btn { padding:8px 14px; border:none; border-radius:5px; cursor:pointer; text-decoration:none; }
        .back-btn { background:#007bff; color:white; }
    </style>
</head>
<body>

<h2>Payment History - <?= htmlspecialchars($worker['worker_name']) ?> (<?= htmlspecialchars($worker['role']) ?>)</h2>

<div class="box">
    <p><strong>Phone:</strong> <?= htmlspecialchars($worker['phone']) ?></p>

    <?php if ($payments->num_rows > 0): ?>
    <table>
        <tr>
            <th>Payment ID</th>
            <th>Booking ID</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
        <?php while($row = $payments->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td>#<?= $row['booking_id'] ?></td>
            <td>₹<?= $row['amount'] ?></td>
            <td><?= $row['payment_date'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p style="color:red; text-align:center;">❌ No payments found for this worker.</p>
    <?php endif; ?>

    <div style="text-align:center; margin-top:20px;">
        <a href="all_workers.php" class="btn back-btn">⬅ Back to Workers</a>
    </div>
</div>

</body>
</html>
