<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gallery - Catraze Events</title>

  <!-- SimpleLightbox CSS -->
  <link href="https://cdn.jsdelivr.net/npm/simplelightbox@2.14.1/dist/simple-lightbox.min.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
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
    }

    .gallery-section {
      max-width: 1200px;
      margin: 50px auto;
      padding: 20px;
    }

    .gallery-section h1 {
      text-align: center;
      color: #f04e23;
      font-size: 2.5em;
      margin-bottom: 40px;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    .gallery-grid a img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      transition: transform 0.3s;
      display: block;
    }

    .gallery-grid a img:hover {
      transform: scale(1.05);
    }

    @media (max-width: 768px) {
      .gallery-grid a img {
        height: 200px;
      }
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

<div class="gallery-section">
  <h1>Event Gallery</h1>
  <div class="gallery-grid">
    <a href="90b8e2092a439e79a8644dfcf56089ca.jpg" title="Event 1">
      <img src="90b8e2092a439e79a8644dfcf56089ca.jpg" alt="Event 1">
    </a>
    <a href="d0aede739ca6be2200b3cc53e2081ca5.jpg" title="Event 2">
      <img src="d0aede739ca6be2200b3cc53e2081ca5.jpg" alt="Event 2">
    </a>
    <a href="11720372628dd7acde0dffcc21aeed7e.jpg" title="Event 3">
      <img src="11720372628dd7acde0dffcc21aeed7e.jpg" alt="Event 3">
    </a>
    <a href="bff51b31347d918691f45a3b9d1d8743.jpg" title="Event 4">
      <img src="bff51b31347d918691f45a3b9d1d8743.jpg" alt="Event 4">
    </a>
    <a href="d7c557281befb141e3fc581f1a737a2f.jpg" title="Event 5">
      <img src="d7c557281befb141e3fc581f1a737a2f.jpg" alt="Event 5">
    </a>
    <a href="df83e36b6a94faa85a97774dc29cbbe3.jpg" title="Event 6">
      <img src="df83e36b6a94faa85a97774dc29cbbe3.jpg" alt="Event 6">
    </a>
    <a href="photo-1653821355736-0c2598d0a63e.jpeg" title="Event 7">
      <img src="photo-1653821355736-0c2598d0a63e.jpeg" alt="Event 7">
    </a>
    <a href="b959babd86f7eda5a783611554e80da4.jpg" title="Event 8">
      <img src="b959babd86f7eda5a783611554e80da4.jpg" alt="Event 8">
    </a>
  </div>
</div>

<!-- SimpleLightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/simplelightbox@2.14.1/dist/simple-lightbox.min.js"></script>
<script>
  var lightbox = new SimpleLightbox('.gallery-grid a', {
    captions: true,
    captionsData: 'title',
    captionDelay: 250,
    allowSwipe: true,
    swipeTolerance: 50,
    close: true,
    nav: true,
    loop: true,
  });
</script>

</body>
</html>
