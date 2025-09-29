<?php
require 'db.php';
session_start();

// Only admin can access
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $contact = trim($_POST["contact"]);
    $role = trim($_POST["role"]);

    if ($name && $contact && $role) {
        $stmt = $conn->prepare("INSERT INTO permanent_workers (name, contact, role) VALUES (?,?,?)");
        $stmt->bind_param("sss", $name, $contact, $role);

        if ($stmt->execute()) {
            $message = "✅ Worker added successfully!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
    } else {
        $message = "⚠ Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Worker - Admin</title>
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
    <h2>Add Worker</h2>
    <form method="POST">
      <input type="text" name="name" placeholder="Worker Name" required>
      <input type="text" name="contact" placeholder="Contact Number" required>
      <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="Catering">Catering</option>
        <option value="Stage">Stage</option>
        <option value="Both">Both</option>
      </select>
      <button type="submit">Add Worker</button>
    </form>
    <div class="msg"><?= $message ?></div>
  </div>
</body>
</html>
