<?php
require 'db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Default salary per worker
$salary_per_worker = 700;

// -------------------- Get booking ID --------------------
$booking_id = $_GET['booking_id'] ?? null;

if (!$booking_id || !is_numeric($booking_id)) {
    echo "<p style='color:red; text-align:center; font-size:16px;'>⚠ No booking selected. Please go back to the dashboard and select a booking.</p>";
    exit;
}

$booking_id = intval($booking_id);

// -------------------- Fetch booking --------------------
$booking_stmt = $conn->prepare("SELECT b.*, u.name AS user_name 
                                FROM bookings b 
                                JOIN users u ON b.user_id = u.id 
                                WHERE b.id = ?");
$booking_stmt->bind_param("i", $booking_id);
$booking_stmt->execute();
$booking = $booking_stmt->get_result()->fetch_assoc();
$booking_stmt->close();

if (!$booking) {
    die("<p style='color:red; text-align:center;'>⚠ Booking not found.</p>");
}

// -------------------- Handle Add Worker --------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_worker'])) {
    $name = trim($_POST['worker_name']);
    $role = trim($_POST['worker_role']);
    $contact = trim($_POST['worker_contact']);
    $salary = intval($_POST['salary']);

    if (!empty($name) && !empty($role) && !empty($contact) && $salary > 0) {
        $stmt = $conn->prepare("INSERT INTO workers (booking_id, worker_name, role, contact, salary) 
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssi", $booking_id, $name, $role, $contact, $salary);
        $stmt->execute();
        $stmt->close();

        $success = "✅ Worker assigned successfully.";
    } else {
        $error = "⚠ Please fill all fields correctly.";
    }
}

// -------------------- Fetch assigned workers --------------------
$workers = $conn->query("SELECT * FROM workers WHERE booking_id = $booking_id");

// -------------------- Permanent worker suggestion --------------------
$permanent_workers = [
    ['name' => 'Chef', 'role' => 'Catering', 'salary' => $salary_per_worker],
    ['name' => 'Waiter', 'role' => 'Catering', 'salary' => $salary_per_worker],
    ['name' => 'Stage Decorator', 'role' => 'Stage', 'salary' => $salary_per_worker]
];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Assign Workers - Catraze</title>
<style>
body { font-family: Arial; background: #f4f4f4; padding: 20px; }
h2, h3 { text-align: center; color: #f04e23; }
form { max-width: 500px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
input, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
button { background: #f04e23; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
button:hover { background: #d43f1f; }
.msg { text-align: center; font-weight: bold; margin: 10px; }
.success { color: green; }
.error { color: red; }
table { width: 100%; margin-top: 20px; border-collapse: collapse; background: white; box-shadow: 0 0 8px rgba(0,0,0,0.05); }
th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: center; }
th { background: #f04e23; color: white; }
.delete-btn { background: red; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; }
.delete-btn:hover { background: darkred; }
</style>
</head>
<body>

<a href="admin_dashboard.php" style="display:inline-block; margin-bottom:15px; text-decoration:none; background:#28a745; color:white; padding:8px 15px; border-radius:6px;">⬅ Back to Dashboard</a>

<h2>Assign Workers for Booking #<?php echo $booking['id']; ?></h2>
<h3>User: <?php echo htmlspecialchars($booking['user_name']); ?> | Service: <?php echo ucfirst($booking['service_type']); ?></h3>

<?php if (!empty($success)) echo "<div class='msg success'>{$success}</div>"; ?>
<?php if (!empty($error)) echo "<div class='msg error'>{$error}</div>"; ?>

<h3>Add New Worker</h3>
<form method="POST">
    <input type="text" name="worker_name" placeholder="Worker Name" required>
    <input type="text" name="worker_role" placeholder="Role (e.g., Chef, Decorator)" required>
    <input type="text" name="worker_contact" placeholder="Contact Number" required>
    <input type="number" name="salary" placeholder="Salary (₹)" required min="1" value="<?php echo $salary_per_worker; ?>">
    <button type="submit" name="add_worker">➕ Add Worker</button>
</form>

<h3>Suggested Permanent Workers</h3>
<table>
<tr>
    <th>Name</th>
    <th>Role</th>
    <th>Salary</th>
    <th>Action</th>
</tr>
<?php foreach ($permanent_workers as $pw): ?>
<tr>
    <td><?php echo $pw['name']; ?></td>
    <td><?php echo $pw['role']; ?></td>
    <td>₹<?php echo $pw['salary']; ?></td>
    <td>
        <form method="POST" style="margin:0;">
            <input type="hidden" name="worker_name" value="<?php echo $pw['name']; ?>">
            <input type="hidden" name="worker_role" value="<?php echo $pw['role']; ?>">
            <input type="hidden" name="worker_contact" value="Permanent">
            <input type="hidden" name="salary" value="<?php echo $pw['salary']; ?>">
            <button type="submit" name="add_worker">Assign</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h3>Assigned Workers</h3>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Role</th>
    <th>Contact</th>
    <th>Salary</th>
    <th>Action</th>
</tr>
<?php if ($workers->num_rows > 0): ?>
    <?php while ($w = $workers->fetch_assoc()): ?>
    <tr>
        <td><?php echo $w['id']; ?></td>
        <td><?php echo htmlspecialchars($w['worker_name']); ?></td>
        <td><?php echo htmlspecialchars($w['role']); ?></td>
        <td><?php echo htmlspecialchars($w['contact']); ?></td>
        <td>₹<?php echo $w['salary']; ?></td>
        <td>
            <a href="admin_workers.php?booking_id=<?php echo $booking_id; ?>&delete=<?php echo $w['id']; ?>" class="delete-btn" onclick="return confirm('Delete this worker?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6">No workers assigned yet.</td></tr>
<?php endif; ?>
</table>

</body>
</html>
