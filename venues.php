<?php
require 'db.php';
session_start();

$query = "
  SELECT d.id, d.name, d.description, d.image, d.status, p.min_capacity, p.max_capacity, p.price
  FROM venue_designs d
  LEFT JOIN venue_design_pricing p ON d.id = p.design_id
  WHERE d.status = 'active'
  ORDER BY d.id DESC, p.min_capacity ASC
";
$result = $conn->query($query);

$venues = [];
while ($row = $result->fetch_assoc()) {
    $venues[$row['id']]['info'] = [
        'name' => $row['name'],
        'description' => $row['description'],
        'image' => $row['image']
    ];
    $venues[$row['id']]['pricing'][] = [
        'min' => $row['min_capacity'],
        'max' => $row['max_capacity'],
        'price' => $row['price']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Venue Designs - Catraze Events</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f7f7f7;
    margin: 0;
    padding: 0;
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

/* Hero section */
.hero {
    background: #333;
    color: #fff;
    padding: 60px 20px;
    text-align: center;
}

/* Container */
.venue-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

/* Grid layout */
.venue-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    justify-items: center;
}

/* Card styling */
.card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    width: 100%;
    max-width: 300px;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

/* Image styling */
.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
}

/* Card content */
.card-content {
    padding: 20px;
    text-align: center;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card-content h3 {
    margin: 0 0 10px 0;
    color: #f04e23;
}

.card-content p {
    margin: 0 0 15px 0;
    font-size: 14px;
    color: #555;
}

/* Pricing */
.pricing {
    font-size: 13px;
}

.pricing ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.pricing li {
    margin: 5px 0;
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

<!-- Hero Section -->
<div class="hero">
  <h1>Our Venue Design Options</h1>
  <p>Choose from our unique stage decoration designs with pricing based on venue size.</p>
</div>

<!-- Venue Grid -->
<div class="venue-container">
  <div class="venue-grid">
    <?php foreach ($venues as $id => $venue): ?>
      <div class="card">
        <img src="uploads/<?php echo htmlspecialchars($venue['info']['image']); ?>" alt="">
        <div class="card-content">
          <div>
            <h3><?php echo htmlspecialchars($venue['info']['name']); ?></h3>
            <p><?php echo htmlspecialchars($venue['info']['description']); ?></p>
          </div>
          <div class="pricing">
            <strong>Pricing:</strong>
            <ul>
              <?php foreach ($venue['pricing'] as $p): ?>
                <li>
                  <?php echo $p['min']; ?>–
                  <?php echo $p['max'] ? $p['max'] : "+"; ?> guests:
                  ₹<?php echo number_format($p['price'],2); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

</body>
</html>
