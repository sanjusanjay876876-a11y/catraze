<?php
require 'db.php';

$name = $email = $password = $confirm_password = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {
        $error = "❌ Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Role is set to 'user' by default
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param("sss", $name, $email, $hashed);

        if ($stmt->execute()) {
            $success = "✅ Registration successful! Redirecting to login...";
            header("refresh:2; url=login.php");
        } else {
            $error = "❌ Registration failed. Email may already exist.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Catraze</title>
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(-45deg, #ccffcc, #ffff99, #e6ffb3, #ffff66);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
}
@keyframes gradientBG { 0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;} }

.register-box {
    width: 420px;
    max-width: 90%;
    background: rgba(255, 255, 255, 0.97);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    animation: floatUp 1.5s ease, floating 4s ease-in-out infinite;
}
@keyframes floatUp { from { transform: translateY(50px); opacity:0; } to { transform: translateY(0); opacity:1; } }
@keyframes floating { 0%{transform:translateY(0);}50%{transform:translateY(-10px);}100%{transform:translateY(0);} }

h2 { text-align: center; margin-bottom: 25px; color: #009933; font-weight: 700; }

.input-box { margin-bottom: 20px; }
.input-box label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
.input-box input {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 12px;
    outline: none;
    font-size: 15px;
    box-sizing: border-box;
    transition: 0.3s;
}
.input-box input:focus { border-color: #009933; box-shadow: 0 0 8px rgba(0,153,51,0.3); }

button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(to right, #99ff99, #ffff66);
    color: #333;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}
button:hover { transform: scale(1.05); box-shadow: 0 6px 18px rgba(0,0,0,0.2); }

.error, .success {
    text-align: center;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 10px;
    font-weight: bold;
    font-size: 14px;
}
.success { background: #e0ffe0; color: #2e7d32; }
.error { background: #ffe0e0; color: #d32f2f; }

.login-link { margin-top: 15px; text-align: center; font-size: 14px; }
.login-link a { color: #009933; font-weight: bold; text-decoration: none; }
.login-link a:hover { text-decoration: underline; }

@media (max-width: 480px) { .register-box { padding: 30px 20px; } }
</style>
</head>
<body>

<div class="register-box">
    <h2>✨ Create Account</h2>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-box">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your full name" required>
        </div>
        <div class="input-box">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
        </div>
        <div class="input-box">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>
        <div class="input-box">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter your password" required>
        </div>
        <button type="submit">Register</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>
