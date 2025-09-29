<?php // No includes or footer used ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Catering Services - Catraze Events</title>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; background-color: #f9f9f9; }
    nav { background-color: #111; padding: 15px 0; }
    nav ul { display: flex; list-style: none; justify-content: center; margin: 0; padding: 0; }
    nav ul li { margin: 0 15px; }
    nav ul li a { color: #fff; text-decoration: none; font-weight: bold; }

    .section { max-width: 1100px; margin: 50px auto; padding: 20px; }
    .hero { display: flex; align-items: center; gap: 30px; }
    .hero img { width: 50%; border-radius: 10px; }
    .hero-text h1 { color: #f04e23; font-size: 2.2em; margin-bottom: 15px; }
    .hero-text p { font-size: 1.1em; line-height: 1.6; color: #333; }

    .menu-grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px; margin-top: 30px;
    }
    .card {
      background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 20px; transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-5px); }
    .card img { width: 100%; border-radius: 8px; margin-bottom: 15px; }
    .card h3 { margin: 10px 0 15px; color: #f04e23; text-align: center; }

    .items-list label {
      display: block;
      margin: 6px 0;
      font-size: 0.95em;
      color: #444;
      cursor: pointer;
    }
    .nested-options {
      margin: 8px 0 8px 15px;
      padding: 8px;
      background: #f8f8f8;
      border-radius: 6px;
      display: none;
    }
    .nested-options label {
      margin: 4px 0;
      font-size: 0.9em;
      color: #333;
    }

    .total-price {
      text-align: center;
      font-size: 22px;
      font-weight: bold;
      color: #28a745;
      margin-top: 30px;
    }

    .book-btn {
      display: block; text-align: center; margin: 25px auto;
      padding: 12px 25px; background: #f04e23; color: #fff;
      font-size: 18px; border-radius: 6px; text-decoration: none;
      width: 220px;
    }
    .book-btn:hover { background: #d43c1a; }
  </style>
</head>

<body>

<!-- Navbar -->
<nav>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="venues.php">Venues</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="login.php">Login</a></li>
  </ul>
</nav>

<!-- Hero Section -->
<div class="section hero">
  <div class="hero-text">
    <h1>Unforgettable Events Through Delicious Catering Service</h1>
    <p>
      At Catraze, we elevate every event to a gourmet experience with expertly crafted menus and exceptional service.
      From intimate gatherings to grand celebrations, we cater to your every need, leaving a lasting impression.
    </p>
  </div>
  <img src="oasis-latest.webp" alt="Catering Service">
</div>

<!-- Menu Options -->
<div class="section">
  <h2 style="text-align:center; color:#f04e23;">Select Your Menu Items</h2>
  <div class="menu-grid">

    <!-- Kerala Sadhya -->
    <div class="card">
      <img src="Traditional-Kerala-Sadhya.webp" alt="Kerala Sadhya">
      <h3>Traditional Kerala Sadhya</h3>
      <div class="items-list">
        <label><input type="checkbox" class="food" data-price="350" data-name="Full Meals"> Full Meals (₹350)</label>
        
        <label><input type="checkbox" class="parent" data-target="thoran-options"> Thoran (Click to Choose)</label>
        <div id="thoran-options" class="nested-options">
          <label><input type="checkbox" class="food" data-price="70" data-name="Cabbage Thoran"> Cabbage Thoran (₹70)</label>
          <label><input type="checkbox" class="food" data-price="80" data-name="Beans Thoran"> Beans Thoran (₹80)</label>
          <label><input type="checkbox" class="food" data-price="75" data-name="Carrot Thoran"> Carrot Thoran (₹75)</label>
          <label><input type="checkbox" class="food" data-price="90" data-name="Mixed Veg Thoran"> Mixed Veg Thoran (₹90)</label>
        </div>

        <label><input type="checkbox" class="food" data-price="80" data-name="Avial"> Avial (₹80)</label>

        <label><input type="checkbox" class="parent" data-target="payasam-options"> Payasam (Click to Choose)</label>
        <div id="payasam-options" class="nested-options">
          <label><input type="checkbox" class="food" data-price="100" data-name="Palada Payasam"> Palada Payasam (₹100)</label>
          <label><input type="checkbox" class="food" data-price="120" data-name="Ada Pradhaman"> Ada Pradhaman (₹120)</label>
          <label><input type="checkbox" class="food" data-price="90" data-name="Parippu Payasam"> Parippu Payasam (₹90)</label>
        </div>
      </div>
    </div>

    <!-- Biriyani -->
    <div class="card">
      <img src="Kerala-Style-Biriyani.webp" alt="Biriyani">
      <h3>Kerala-Style Biriyani</h3>
      <div class="items-list">
        <label><input type="checkbox" class="parent" data-target="biriyani-options"> Choose Biriyani Types</label>
        <div id="biriyani-options" class="nested-options">
          <label><input type="checkbox" class="food" data-price="180" data-name="Chicken Biriyani"> Chicken Biriyani (₹180)</label>
          <label><input type="checkbox" class="food" data-price="220" data-name="Mutton Biriyani"> Mutton Biriyani (₹220)</label>
          <label><input type="checkbox" class="food" data-price="200" data-name="Beef Biriyani"> Beef Biriyani (₹200)</label>
          <label><input type="checkbox" class="food" data-price="150" data-name="Veg Biriyani"> Veg Biriyani (₹150)</label>
          <label><input type="checkbox" class="food" data-price="250" data-name="Fish Biriyani"> Fish Biriyani (₹250)</label>
        </div>
      </div>
    </div>

    <!-- Seafood -->
    <div class="card">
      <img src="Seafood-Delicacies.webp" alt="Seafood">
      <h3>Seafood Specials</h3>
      <div class="items-list">
        <label><input type="checkbox" class="food" data-price="200" data-name="Fish Curry"> Fish Curry (₹200)</label>
        <label><input type="checkbox" class="food" data-price="300" data-name="Prawns Masala"> Prawns Masala (₹300)</label>
        <label><input type="checkbox" class="food" data-price="350" data-name="Crab Roast"> Crab Roast (₹350)</label>
      </div>
    </div>

    <!-- Desserts -->
    <div class="card">
      <img src="Delicious Desserts.jpg" alt="Desserts">
      <h3>Desserts</h3>
      <div class="items-list">
        <label><input type="checkbox" class="food" data-price="100" data-name="Ice Cream"> Ice Cream (₹100)</label>
        <label><input type="checkbox" class="food" data-price="150" data-name="Gulab Jamun"> Gulab Jamun (₹150)</label>
        <label><input type="checkbox" class="food" data-price="180" data-name="Fruit Salad"> Fruit Salad (₹180)</label>
        <label><input type="checkbox" class="food" data-price="120" data-name="Payasam Dessert"> Payasam (₹120)</label>
      </div>
    </div>

    <!-- Drinks -->
    <div class="card">
      <img src="drinks.jpg" alt="Drinks">
      <h3>Drinks & Beverages</h3>
      <div class="items-list">
        <label><input type="checkbox" class="food" data-price="50" data-name="Lemon Juice"> Lemon Juice (₹50)</label>
        <label><input type="checkbox" class="food" data-price="60" data-name="Soft Drinks"> Soft Drinks (₹60)</label>
        <label><input type="checkbox" class="food" data-price="80" data-name="Fresh Lime Soda"> Fresh Lime Soda (₹80)</label>
        <label><input type="checkbox" class="food" data-price="100" data-name="Mocktails"> Mocktails (₹100)</label>
      </div>
    </div>

  </div>

  <!-- Total Price -->
  <div class="total-price">
    Total Price: ₹<span id="totalPrice">0</span>
  </div>

  <!-- Book Now -->
  <a id="bookNowBtn" href="booking.php?service=catering" class="book-btn">Book Now</a>
</div>

<script>
let total = 0;
const totalPriceEl = document.getElementById('totalPrice');
const bookNowBtn = document.getElementById('bookNowBtn');

function updateBookNowLink() {
    const selectedItems = [];
    document.querySelectorAll('.food:checked').forEach(cb => {
        selectedItems.push(cb.getAttribute('data-name'));
    });

    const itemsParam = encodeURIComponent(JSON.stringify(selectedItems));
    bookNowBtn.href = `booking.php?service=catering&amount=${total}&items=${itemsParam}`;
}

// Handle normal food checkboxes
document.querySelectorAll('.food').forEach(cb => {
  cb.addEventListener('change', function() {
    const price = parseInt(this.getAttribute('data-price')) || 0;
    if (this.checked) total += price;
    else total -= price;
    totalPriceEl.textContent = total;
    updateBookNowLink();
  });
});

// Handle expandable parents
document.querySelectorAll('.parent').forEach(parent => {
  parent.addEventListener('change', function() {
    const targetId = this.getAttribute('data-target');
    const targetDiv = document.getElementById(targetId);

    if (this.checked) {
      targetDiv.style.display = "block";
    } else {
      targetDiv.querySelectorAll('.food').forEach(cb => {
        if (cb.checked) {
          cb.checked = false;
          total -= parseInt(cb.getAttribute('data-price')) || 0;
        }
      });
      targetDiv.style.display = "none";
    }
    totalPriceEl.textContent = total;
    updateBookNowLink();
  });
});
</script>

</body>
</html>
