<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About - Catraze Events</title>
  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f8f8;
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
      margin: 0;
      padding: 0;
    }

    nav ul li {
      margin: 0 20px;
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

    /* Hero Section */
    .hero {
      background: url('about.JPG') no-repeat center center/cover;
      height: 680px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      position: relative;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(0,0,0,0.6);
    }

    .hero h1 {
      font-size: 3.2em;
      z-index: 1;
      position: relative;
    }

    /* Sections */
    .section {
      max-width: 1100px;
      margin: 60px auto;
      padding: 0 20px;
    }

    .intro { text-align: center; margin-bottom: 40px; }
    .intro p { font-size: 1.2em; color: #555; max-width: 800px; margin: auto; }

    /* Card Grid */
    .card-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
    }

    .card {
      background-color: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      width: 300px;
      transition: transform 0.3s ease;
    }

    .card:hover { transform: translateY(-8px); }

    .card img { width: 100%; height: 180px; object-fit: cover; }

    .card-content { padding: 20px; }
    .card-content h3 { margin: 0 0 10px; color: #f04e23; }
    .card-content p { font-size: 0.95em; line-height: 1.6; color: #555; }

    /* Testimonial */
    .testimonial-section {
      display: flex;
      flex-direction: column;
      align-items: center; /* center everything in the section */
      margin: 60px 0;
    }

    .testimonial-container {
      display: flex;
      justify-content: center; /* center testimonial box */
      width: 100%;
    }

    .testimonial {
      max-width: 700px;
      width: 100%;
      margin: 0 auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      font-style: italic;
      text-align: center;
    }

    .testimonial::before {
      content: "❝";
      font-size: 2em;
      color: #f04e23;
      display: block;
      margin-bottom: 10px;
    }

    .testimonial-author {
      margin-top: 15px;
      font-weight: bold;
      color: #444;
      text-align: center;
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

    .go-back-arrow:hover::after { opacity: 1; transform: translateX(-50%) translateY(-5px); }
    .go-back-arrow:hover { background: #28a745; transform: scale(1.15); opacity: 1; }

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

    @keyframes bounceIn { 0% { transform: scale(0.5); opacity:0;} 60%{transform: scale(1.2);opacity:1;} 80%{transform:scale(0.9);} 100%{transform:scale(1);} }
    @keyframes pulse { 0% { box-shadow:0 0 5px rgba(40,167,69,0.6),0 0 10px rgba(40,167,69,0.4);} 50% { box-shadow:0 0 12px rgba(40,167,69,0.8),0 0 25px rgba(40,167,69,0.6);} 100% { box-shadow:0 0 5px rgba(40,167,69,0.6),0 0 10px rgba(40,167,69,0.4);} }
    @keyframes nudge {0%{transform:rotate(-45deg) translateX(0);}50%{transform:rotate(-45deg) translateX(-3px);}100%{transform:rotate(-45deg) translateX(0);}}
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
    <li><a href="user_bookings.php">My Bookings</a></li>
    <?php if(isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php" style="color:#f04e23; font-weight:bold;">Logout</a></li>
    <?php else: ?>
        <li><a href="login.php" style="color:#f04e23; font-weight:bold;">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- Hero Image -->
<div class="hero">
  <h1>About Catraze</h1>
</div>

<!-- Intro Text -->
<section class="section intro">
  <p>Catraze Events is your go-to destination for stress-free, unforgettable events in Kerala. From concept to execution, we craft beautiful, personalized moments that last a lifetime.</p>
</section>

<!-- Cards Section -->
<section class="section card-grid">
  <div class="card">
    <img src="bff51b31347d918691f45a3b9d1d8743.JPG" alt="Catraze Team">
    <div class="card-content">
      <h3>Our Story</h3>
      <p>Founded with passion, Catraze Events believes in turning moments into memories. We bring heart and hustle to every occasion.</p>
    </div>
  </div>
  <div class="card">
    <img src="Top 10 destination wedding.webp" alt="Wedding Setup">
    <div class="card-content">
      <h3>What We Do</h3>
      <p>We handle weddings, corporate functions, private parties, and everything in between — with precision, creativity, and care.</p>
    </div>
  </div>
  <div class="card">
    <img src="6 stunning.webp" alt="Event Management">
    <div class="card-content">
      <h3>Why Choose Us</h3>
      <p>We value trust, creativity, and professionalism — delivering seamless experiences tailored to your vision and budget.</p>
    </div>
  </div>
</section>

<!-- Testimonial -->
<section class="section testimonial-section">
  <h2 style="text-align:center;">Client Testimonial</h2>
  <div class="testimonial-container">
    <div class="testimonial">
      “Catraze made our engagement celebration truly unforgettable. From the decor to the catering, everything was perfect. Their team went above and beyond!”
      <div class="testimonial-author">– Ananya & Rohan</div>
    </div>
  </div>
</section>

</body>
</html>
