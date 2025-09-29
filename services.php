<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Services - Catraze</title>
  <style>
    * { box-sizing: border-box; }
    body{
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0 0 60px;
      min-height: 100vh;
      background: #f0f0f0; /* plain light background */
      color: #333;
    }

    /* Navigation */
    nav {
      background-color: #111;
      padding: 15px 0;
    }
    nav ul {
      display: flex;
      list-style: none;
      justify-content: center;
      padding: 0;
      margin: 0;
      flex-wrap: wrap;
    }
    nav ul li {
      margin: 0 15px;
    }
    nav ul li a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
    }
    nav ul li a:hover {
      color: #f04e23;
    }

    .container { max-width: 900px; margin: 20px auto; padding: 0 12px; }

    /* Service boxes floating effect */
    .service-box {
      background: #fff;
      padding: 25px 20px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      margin: 25px auto;
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
    }
    .service-box:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    }
    .service-box h3 { color: #f04e23; margin-top: 0; }
    .service-box p { margin: 12px 0 18px; font-size: 15px; color: #555; }

    .btn {
      display: inline-block;
      padding: 10px 22px;
      margin: 8px;
      background: #f04e23;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.2s ease;
    }
    .btn:hover { background: #d53e1c; }

    .msg {
      padding: 10px;
      border-radius: 6px;
      margin: 12px auto;
      width: 100%;
      max-width: 800px;
      font-weight: bold;
      text-align: center;
    }
    .msg.success { background: #DFF2BF; color: #4F8A10; }
    .msg.error { background: #FFD2D2; color: #D8000C; }

    .footer { max-width: 1100px; margin: 30px auto 10px; text-align: center; color: #555; }

    @media (max-width: 600px) {
      nav ul { flex-direction: column; gap: 8px; }
    }

    /* Floating Go Home Arrow */
    .go-back-arrow {
      position: fixed;
      top: 10px;
      left: 15px;
      background: transparent;       
      border: 2px solid #28a745;     
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s ease;
      z-index: 1000;
      opacity: 0.95;                  
      animation: bounceIn 1s ease, pulse 2s infinite;
    }
    .go-back-arrow::after {
      content: attr(data-tooltip);
      position: absolute;
      top: -35px; 
      left: 50%;
      transform: translateX(-50%);
      background: #28a745; 
      color: #fff;
      padding: 5px 10px;
      font-size: 12px;
      border-radius: 4px;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s, transform 0.3s;
    }
    .go-back-arrow:hover::after {
      opacity: 1;
      transform: translateX(-50%) translateY(-5px);
    }
    .go-back-arrow:hover {
      background: #28a745;
      transform: scale(1.15);
      opacity: 1;                    
    }
    .arrow-left {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-top: 2px solid white;
      border-left: 2px solid white;
      transform: rotate(-45deg);
      margin-left: 3px;
      filter: drop-shadow(0 0 4px rgba(255,255,255,0.8));
      animation: nudge 1.5s infinite ease-in-out;
    }
    .go-back-arrow:hover .arrow-left {
      filter: drop-shadow(0 0 8px rgba(255,255,255,1));
      transform: rotate(-45deg) scale(1.1);
    }
    @keyframes bounceIn {
      0%   { transform: scale(0.5); opacity: 0; }
      60%  { transform: scale(1.2); opacity: 1; }
      80%  { transform: scale(0.9); }
      100% { transform: scale(1); }
    }
    @keyframes pulse {
      0%   { box-shadow: 0 0 5px rgba(40,167,69,0.6), 0 0 10px rgba(40,167,69,0.4); }
      50%  { box-shadow: 0 0 12px rgba(40,167,69,0.8), 0 0 25px rgba(40,167,69,0.6); }
      100% { box-shadow: 0 0 5px rgba(40,167,69,0.6), 0 0 10px rgba(40,167,69,0.4); }
    }
    @keyframes nudge {
      0%   { transform: rotate(-45deg) translateX(0); }
      50%  { transform: rotate(-45deg) translateX(-3px); }
      100% { transform: rotate(-45deg) translateX(0); }
    }
  </style>
</head>

<body>

<!-- Navigation -->
<nav>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="venues.php">Venues</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="user_bookings.php">My Bookings</a></li>

    <?php if(isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php" style="color:#f04e23; font-weight:bold;">Logout</a></li>
    <?php else: ?>
        <li><a href="login.php" style="color:#f04e23; font-weight:bold;">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- Floating Go Home Arrow -->
<a href="index.php" class="go-back-arrow" data-tooltip="Go Home">
  <span class="arrow-left"></span>
</a>

<div class="container">
    <?php if (!empty($_SESSION['success'])): ?>
      <div class="msg success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="msg error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <h2 style="text-align:center;color:#f04e23;margin-top:10px">Our Services</h2>

    <div class="service-box">
      <h3>Catering</h3>
      <p>Delicious menus and professional catering staff for every occasion.</p>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="catering.php" class="btn">View Catering Packages</a>
      <?php else: ?>
        <a href="login.php" class="btn">Login to View</a>
        <a href="register.php" class="btn">Register</a>
      <?php endif; ?>
    </div>

    <div class="service-box">
      <h3>Stage</h3>
      <p>Creative stage designs, lighting and decoration to match your theme.</p>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="stages.php" class="btn">View Stage Packages</a>
      <?php else: ?>
        <a href="login.php" class="btn">Login to View</a>
        <a href="register.php" class="btn">Register</a>
      <?php endif; ?>
    </div>
</div>

<div class="footer">
    <p>&copy; <?php echo date('Y'); ?> Catraze Events</p>
</div>

</body>
</html>
