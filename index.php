<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home - Catraze Events</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f9f9f9;
    }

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

    .hero {
      background: url('homepage .jpg') center/cover no-repeat;
      height: 90vh;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      position: relative;
    }

    .hero h1 {
      font-size: 3em;
      margin: 0;
      text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    }

    .hero p {
      font-size: 1.5em;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
    }

    .btn {
      margin-top: 20px;
      padding: 12px 25px;
      background: #f04e23;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      text-decoration: none;
      transition: background 0.3s;
    }

    .btn:hover {
      background: #d43d1a;
    }

    /* Popup styles */
    .popup-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      display: flex;
      justify-content: center;
      align-items: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.4s;
      z-index: 1000;
    }

    .popup-overlay.active {
      opacity: 1;
      pointer-events: auto;
    }

    .popup {
      background: white;
      padding: 30px 40px;
      border-radius: 15px;
      text-align: center;
      max-width: 400px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
      transform: scale(0.8);
      transition: transform 0.4s;
      animation: popupBounce 0.5s forwards;
    }

    @keyframes popupBounce {
      0% { transform: scale(0.5); }
      60% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }

    .popup h2 {
      margin-top: 0;
      color: #f04e23;
      font-size: 24px;
    }

    .popup p {
      font-size: 16px;
      margin: 15px 0;
    }

    .popup button {
      background: #f04e23;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }

    .popup button:hover {
      background: #d43d1a;
    }

  </style>
</head>
<body>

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

<section class="hero">
  <h1>Welcome to Catraze</h1>
  <p>Your Trusted Event Partner</p>
  <a href="services.php" class="btn">Explore Services</a>
</section>

<!-- Popup HTML -->
<div id="popup" class="popup-overlay">
  <div class="popup">
    <h2>Welcome!</h2>
    <p>Check out our services to plan your perfect event.</p>
    <button id="closePopup">Close</button>
  </div>
</div>

<script>
  // Show popup 2 seconds after page load
  window.addEventListener('load', () => {
    setTimeout(() => {
      const popup = document.getElementById('popup');
      if(popup) popup.classList.add('active');
    }, 2000);
  });

  // Close popup on button click
  const closeBtn = document.getElementById('closePopup');
  if(closeBtn) {
    closeBtn.addEventListener('click', () => {
      document.getElementById('popup').classList.remove('active');
    });
  }
</script>

</body>
</html>
