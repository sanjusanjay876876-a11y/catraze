<?php
require 'db.php';

$name = $email = $password = $confirm_password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $password = $_POST["password"];
  $confirm_password = $_POST["confirm_password"];

  if ($password !== $confirm_password) {
    $error = "Passwords do not match.";
  } else {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed);

    if ($stmt->execute()) {
      header("Location: admin_login.php");
      exit();
    } else {
      $error = "Registration failed. Email may already exist.";
    }

    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Register - Catraze</title>
  <style>
    body { font-family: Arial; background: #f2f2f2; padding: 30px; }
    form { max-width: 400px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
    h2 { text-align: center; color: #f04e23; }
    input { width: 100%; padding: 10px; margin: 10px 0; }
    button { width: 100%; padding: 10px; background: #f04e23; color: white; border: none; }
    .error { color: red; text-align: center; }
  </style>
</head>
<body>

<h2>Admin Registration</h2>

<form method="POST">
  <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <input type="password" name="confirm_password" placeholder="Confirm Password" required>
  <button type="submit">Register</button>
</form>

</body>
</html>
