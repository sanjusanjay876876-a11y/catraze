<?php
require 'db.php';
session_start();

// Fetch all active designs (stages) with pricing
$designs = [];
$query = "
    SELECT d.id, d.name, d.description, d.image, p.min_capacity, p.max_capacity, p.price
    FROM venue_designs d
    LEFT JOIN venue_design_pricing p ON d.id = p.design_id
    WHERE d.status='active'
    ORDER BY d.id ASC, p.min_capacity ASC
";
$result = $conn->query($query);

// Organize designs with pricing
while($row = $result->fetch_assoc()){
    $id = $row['id'];
    if(!isset($designs[$id])){
        $designs[$id] = [
            'id' => $id,
            'name' => $row['name'],
            'description' => $row['description'],
            'image' => $row['image'],
            'pricing' => []
        ];
    }
    if($row['price'] !== null){
        $designs[$id]['pricing'][] = [
            'min' => $row['min_capacity'],
            'max' => $row['max_capacity'],
            'price' => $row['price']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stage Decoration - Catraze Events</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background-color: #f7f7f7;
}

/* Nav */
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
nav ul li { margin: 0 15px; }
nav ul li a { color: #fff; text-decoration: none; font-weight: bold; }
nav ul li a:hover { color: #f04e23; }

/* Container */
.container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

/* Grid layout for cards */
.stage-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    justify-items: center;
}

/* Card styling */
.stage-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    width: 100%;
    max-width: 300px;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s, box-shadow 0.3s, border 0.3s;
    border: 2px solid transparent;
    cursor: pointer;
}

.stage-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.stage-card.selected { border-color: #f04e23; }

/* Image styling */
.stage-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

/* Card content */
.stage-card-content {
    padding: 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.stage-card-content h3 { margin: 0 0 10px 0; color: #f04e23; }
.stage-card-content p { margin: 0 0 15px 0; font-size: 14px; color: #555; }

/* Booking form inside card */
.booking-box {
    max-width: 350px;
    width: 100%;
    background: #fff;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    margin: 20px auto;
    text-align: center;
}
.booking-box label {
    font-weight: bold;
    display: block;
    margin-bottom: 10px;
}
.booking-box input {
    padding: 10px;
    width: 100%;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
.total-price {
    font-size: 16px;
    font-weight: bold;
    color: #f04e23;
    margin-top: 10px;
}
.book-now {
    display: block;
    width: 100%;
    padding: 12px;
    background: #f04e23;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}
.book-now:hover { background: #c43c18; }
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
    <?php if(isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php" style="color:#f04e23;font-weight:bold;">Logout</a></li>
    <?php else: ?>
        <li><a href="login.php" style="color:#f04e23;font-weight:bold;">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>

<div class="container">
    <h1 style="text-align:center;color:#f04e23;margin-bottom:30px;">Choose Your Stage Design</h1>

    <form action="booking.php" method="POST">
        <div class="stage-grid">
            <?php foreach($designs as $d): ?>
            <div class="stage-card" data-id="<?php echo $d['id']; ?>">
                <img src="uploads/<?php echo htmlspecialchars($d['image']); ?>" alt="<?php echo htmlspecialchars($d['name']); ?>">
                <div class="stage-card-content">
                    <h3><?php echo htmlspecialchars($d['name']); ?></h3>
                    <p><?php echo htmlspecialchars($d['description']); ?></p>
                    <input type="radio" name="design_id" value="<?php echo $d['id']; ?>" style="display:none;" required>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="booking-box">
            <label for="attendees">Expected Number of People</label>
            <input type="number" id="attendees" name="attendees" min="1" required placeholder="Enter number of guests">

            <div class="total-price" id="priceDisplay">Total Price: ₹0</div>
            <input type="hidden" name="totalPrice" id="totalPrice" value="0">

            <button type="submit" class="book-now">Book Now</button>
        </div>
    </form>
</div>

<script>
const designs = <?php echo json_encode($designs); ?>;
const attendeesInput = document.getElementById("attendees");
const priceDisplay = document.getElementById("priceDisplay");
const totalPriceInput = document.getElementById("totalPrice");
const stageCards = document.querySelectorAll('.stage-card');

let selectedDesignId = null;

// Card click selects radio
stageCards.forEach(card => {
    card.addEventListener('click', () => {
        stageCards.forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        card.querySelector('input[type=radio]').checked = true;
        selectedDesignId = card.dataset.id;
        calculatePrice();
    });
});

function calculatePrice() {
    const attendees = parseInt(attendeesInput.value);
    if(!selectedDesignId || isNaN(attendees) || attendees < 1){
        priceDisplay.textContent = "Total Price: ₹0";
        totalPriceInput.value = 0;
        return;
    }

    const design = designs[selectedDesignId];
    let price = 0;

    // Find matching pricing tier
    for(const tier of design.pricing){
        if(attendees >= tier.min && (!tier.max || attendees <= tier.max)){
            price = tier.price;
            break;
        }
    }

    // Fallback if no tier matches
    if(price === 0 && design.pricing.length > 0){
        price = design.pricing[design.pricing.length - 1].price;
    }

    priceDisplay.textContent = "Total Price: ₹" + price;
    totalPriceInput.value = price;
}

attendeesInput.addEventListener("input", calculatePrice);
</script>

</body>
</html>
