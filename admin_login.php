<?php
require 'db.php';
session_start();

$email = $password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"]);
  $password = $_POST["password"];

  // Prepare and execute query
  $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $name, $hashed_password, $role);
    $stmt->fetch();

    if ($role === 'admin') {
      if (password_verify($password, $hashed_password)) {
        // Successful login
        $_SESSION["admin_id"] = $id;
        $_SESSION["admin_name"] = $name;
        header("Location: admin_dashboard.php");
        exit();
      } else {
        $error = "Incorrect password.";
      }
    } else {
      $error = "Access denied. You are not an admin.";
    }
  } else {
    $error = "No admin account found with this email.";
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Login - Catraze</title>
  <style>
    body {
      font-family: Arial;
      background: #f2f2f2;
      padding: 30px;
    }

    form {
      max-width: 400px;
      margin: auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    h2 {
      text-align: center;
      color: #f04e23;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
    }

    button {
      width: 100%;
      padding: 10px;
      background: #f04e23;
      color: white;
      border: none;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }

    .error {
      color: red;
      text-align: center;
    }
  </style>
</head>
<body>

<h2>Admin Login</h2>

<form method="POST">
  <?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>
  <input type="email" name="email" placeholder="Admin Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
</form>



</body>
</html>
