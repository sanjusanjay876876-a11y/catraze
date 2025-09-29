<?php
require 'db.php';
session_start();

// Only admin can access
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Ensure booking_id is provided
if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
    die("Invalid booking ID");
}
$booking_id = intval($_GET['booking_id']);

// Fetch booking worker summary
$booking_stmt = $conn->prepare("
    SELECT id, booking_id, catering_workers, stage_workers, total_workers, total_salary
    FROM booking_workers
    WHERE booking_id = ?
");
$booking_stmt->bind_param("i", $booking_id);
$booking_stmt->execute();
$booking_result = $booking_stmt->get_result();
$booking_workers = $booking_result->fetch_assoc();

// Fetch actual workers for this booking
$workers_stmt = $conn->prepare("
    SELECT w.id, w.worker_id, w.worker_name, w.role, w.contact, w.salary_per_day, w.total_salary
    FROM workers w
    WHERE w.booking_id = ?
");
$workers_stmt->bind_param("i", $booking_id);
$workers_stmt->execute();
$workers_result = $workers_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Worker Details - Booking #<?php echo $booking_id; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #eee; }
        .summary { margin-bottom: 20px; }
        .btn { display: inline-block; padding: 8px 15px; background: #007bff; color: #fff; text-decoration: none; border-radius: 5px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>Worker Summary for Booking #<?php echo $booking_id; ?></h2>

    <?php if ($booking_workers): ?>
        <div class="summary">
            <p><strong>Catering Workers:</strong> <?php echo $booking_workers['catering_workers']; ?></p>
            <p><strong>Stage Workers:</strong> <?php echo $booking_workers['stage_workers']; ?></p>
            <p><strong>Total Workers:</strong> <?php echo $booking_workers['total_workers']; ?></p>
            <p><strong>Total Salary:</strong> ₹<?php echo $booking_workers['total_salary']; ?></p>
        </div>
    <?php else: ?>
        <p>No summary found for this booking.</p>
    <?php endif; ?>

    <h2>Assigned Workers</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Worker ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Contact</th>
            <th>Salary / Day</th>
            <th>Total Salary</th>
        </tr>
        <?php if ($workers_result->num_rows > 0): ?>
            <?php while ($row = $workers_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['worker_id']; ?></td>
                    <td><?php echo $row['worker_name']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td>₹<?php echo $row['salary_per_day']; ?></td>
                    <td>₹<?php echo $row['total_salary']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No workers assigned yet.</td></tr>
        <?php endif; ?>
    </table>

    <a href="admin_dashboard.php" class="btn">← Back to Dashboard</a>
</body>
</html>
