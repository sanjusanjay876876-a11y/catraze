<?php
require 'db.php';
session_start();

// Only admin
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Worker ID missing.");
}

$id = intval($_GET['id']);
$message = "";

// Fetch worker details
$stmt = $conn->prepare("SELECT * FROM permanent_workers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$worker = $result->fetch_assoc();

if (!$worker) {
    die("Worker not found.");
}

// Update worker
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $contact = trim($_POST["contact"]);
    $role = trim($_POST["role"]);

    $update = $conn->prepare("UPDATE permanent_workers SET name=?, contact=?, role=? WHERE id=?");
    $update->bind_param("sssi", $name, $contact, $role, $id);

    if ($update->execute()) {
        header("Location: view_workers.php");
        exit();
    } else {
        $message = "❌ Error: " . $update->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Worker - Admin</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; }
    .container { width: 400px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.2); }
    h2 { text-align: center; }
    form { display: flex; flex-direction: column; }
    input, select, button { margin: 8px 0; padding: 10px; font-size: 14px; }
    button { background: #111; color: white; border: none; cursor: pointer; border-radius: 5px; }
    button:hover { background: #333; }
    .msg { margin-top: 10px; text-align: center; font-weight: bold; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit Worker</h2>
    <form method="POST">
      <input type="text" name="name" value="<?= htmlspecialchars($worker['name']) ?>" required>
      <input type="text" name="contact" value="<?= htmlspecialchars($worker['contact']) ?>" required>
      <select name="role" required>
        <option value="Catering" <?= $worker['role']=="Catering"?"selected":"" ?>>Catering</option>
        <option value="Stage" <?= $worker['role']=="Stage"?"selected":"" ?>>Stage</option>
        <option value="Both" <?= $worker['role']=="Both"?"selected":"" ?>>Both</option>
      </select>
      <button type="submit">Update Worker</button>
    </form>
    <div class="msg"><?= $message ?></div>
  </div>
</body>
</html>
