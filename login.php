<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

$email = $password = "";
$error = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashed, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed)) {
            // Admin login
            if ($role === 'admin') {
                $_SESSION["admin_id"] = $id;
                $_SESSION["admin_name"] = $name;
                $_SESSION["success"] = "✅ Login successful! Welcome back, Admin $name.";
                header("Location: admin_dashboard.php");
            } else {
                // Normal user login
                $_SESSION["user_id"] = $id;
                $_SESSION["user_name"] = $name;
                $_SESSION["success"] = "✅ Login successful! Welcome back, $name.";
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "❌ Incorrect password.";
        }
    } else {
        $error = "❌ Account not found. Please register.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Catraze</title>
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

.login-card {
    width: 420px;
    max-width: 90%;
    background: rgba(255,255,255,0.97);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
    animation: floatUp 1.5s ease, floating 4s ease-in-out infinite;
}
@keyframes floatUp { from { transform: translateY(50px); opacity:0; } to { transform: translateY(0); opacity:1; } }
@keyframes floating { 0%{transform:translateY(0);}50%{transform:translateY(-10px);}100%{transform:translateY(0);} }

h2 {
    margin-bottom: 25px;
    color: #009933;
    font-weight: 700;
}

.input-box { margin-bottom: 20px; text-align: left; }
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

.msg {
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: bold;
    font-size: 14px;
    text-align: center;
}
.success { background: #DFF2BF; color: #4F8A10; }
.error { background: #FFD2D2; color: #D8000C; }

.register-link { margin-top: 15px; font-size: 14px; }
.register-link a { color: #009933; font-weight: bold; text-decoration: none; }
.register-link a:hover { text-decoration: underline; }

@media (max-width: 480px) { .login-card { padding: 30px 20px; } }
</style>
</head>
<body>

<div class="login-card">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="msg error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-box">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
        </div>
        <div class="input-box">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <p class="register-link">
        Don't have an account? <a href="register.php">Create Account</a>
    </p>
</div>

</body>
</html>
