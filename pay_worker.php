<?php
require 'db.php';
session_start();

// ✅ Only admin can access
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Validate worker_id and booking_id
if (!isset($_GET['worker_id']) || !isset($_GET['booking_id'])) {
    die("Invalid request.");
}

$worker_id = intval($_GET['worker_id']);
$booking_id = intval($_GET['booking_id']);

// ✅ Fetch worker assignment details
$stmt = $conn->prepare("SELECT * FROM booking_workers WHERE worker_id = ? AND booking_id = ?");
$stmt->bind_param("ii", $worker_id, $booking_id);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$assignment) {
    die("Worker not assigned for this booking.");
}

$salary = $assignment['salary_per_day'];
$today = date("Y-m-d");

// ✅ Insert payment record (avoid duplicate payments)
$stmt = $conn->prepare("SELECT id FROM worker_payments WHERE worker_id = ? AND booking_id = ?");
$stmt->bind_param("ii", $worker_id, $booking_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO worker_payments (worker_id, booking_id, amount, payment_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iids", $worker_id, $booking_id, $salary, $today);
    $stmt->execute();
    $stmt->close();
}

header("Location: worker_details.php?booking_id=" . $booking_id);
exit();
