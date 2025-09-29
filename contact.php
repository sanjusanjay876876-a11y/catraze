<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Catraze Events</title>

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      color: #333;
    }

    nav {
      background-color: #111;
      padding: 15px 0;
    }

    nav ul {
      display: flex;
      list-style: none;
      justify-content: center;
      margin: 0;
      padding: 0;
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

    .container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      max-width: 1100px;
      margin: 50px auto;
      padding: 20px;
    }

    .contact-container, .admin-details {
      flex: 1 1 400px;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    h2 {
      text-align: center;
      color: #f04e23;
      margin-bottom: 20px;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      background-color: #f04e23;
      color: white;
      padding: 12px;
      border: none;
      width: 100%;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .admin-details .detail {
      margin: 15px 0;
    }

    .admin-details .detail p {
      margin: 5px 0 0 0;
    }

    .admin-details .label {
      font-weight: bold;
      color: #f04e23;
    }

    /* Toast */
    .toast {
      position: fixed;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #28a745;
      color: white;
      padding: 15px 25px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.5s ease;
      z-index: 1000;
    }

    .toast.show {
      opacity: 1;
      pointer-events: auto;
    }

    /* Go Back Arrow */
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
    }

    .arrow-left {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-top: 2px solid white;
      border-left: 2px solid white;
      transform: rotate(-45deg);
      margin-left: 3px;
    }

    @media(max-width:768px){
      .container { flex-direction: column; }
    }

  </style>
</head>
<body>

<!-- Floating Go Home Arrow -->
<a href="index.php" class="go-back-arrow" data-tooltip="Go Home">
  <span class="arrow-left"></span>
</a>

<!-- Navigation -->
<nav>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="venues.php">Venues</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="contact.php">Contact</a></li>
    <?php if(isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php" style="color:#f04e23; font-weight:bold;">Logout</a></li>
    <?php else: ?>
        <li><a href="login.php" style="color:#f04e23; font-weight:bold;">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>

<div class="container">
  <!-- Contact Form -->
  <div class="contact-container">
    <h2>Contact Us</h2>
    <form id="contactForm">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>

  <!-- Admin Contact Details -->
  <div class="admin-details">
    <h2>Contact Details</h2>
    <div class="detail">
      <span class="label">Address:</span>
      <p>Catraze Events<br>Peermade Kuttikkanam<br>Kerala, India</p>
    </div>
    <div class="detail">
      <span class="label">Phone:</span>
      <p>+91 98765 43210</p>
    </div>
    <div class="detail">
      <span class="label">Email:</span>
      <p>akhil@catraze.com</p>
    </div>
  </div>
</div>

<!-- Toast -->
<div id="toast" class="toast">Message sent successfully!</div>

<script>
  const form = document.getElementById('contactForm');
  const toast = document.getElementById('toast');

  form.addEventListener('submit', function(e){
    e.preventDefault();
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
    form.reset();
  });
</script>

</body>
</html>
