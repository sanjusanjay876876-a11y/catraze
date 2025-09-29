<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Catering + Stage - Catraze Events</title>
  <style>
    body { margin:0; font-family: Arial, sans-serif; background:#f9f9f9; }
    nav { background:#111; padding:15px; text-align:center; }
    nav a { color:white; text-decoration:none; margin:0 15px; font-weight:bold; }

    /* Intro Section */
    .intro-section {
      display:flex; max-width:1100px; margin:50px auto; padding:20px;
      background:white; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);
      align-items:center;
      gap:20px;
    }
    .intro-section img, .intro-section video { width:45%; border-radius:8px; }
    .intro-text { flex:1; }
    .intro-text h1 { color:#f04e23; margin-bottom:15px; }
    .intro-text p { line-height:1.6; text-align:justify; }

    /* Menu Section */
    .menu-section { max-width:1100px; margin:50px auto; padding:20px; }
    .menu-section h2 { text-align:center; color:#f04e23; margin-bottom:25px; }
    .menu-grid {
      display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
      gap:25px;
    }
    .card {
      background:white; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);
      padding:20px; transition:transform 0.2s;
    }
    .card:hover { transform:translateY(-5px); }
    .card img { width:100%; border-radius:8px; margin-bottom:15px; }
    .card h3 { color:#f04e23; text-align:center; margin-bottom:15px; }
    .items-list label { display:block; margin:6px 0; font-size:0.95em; color:#444; cursor:pointer; }
    .nested-options { margin:8px 0 8px 15px; padding:8px; background:#f8f8f8; border-radius:6px; display:none; }
    .nested-options label { margin:4px 0; font-size:0.9em; color:#333; }

    /* Stage Section */
    .stage-section { max-width:500px; margin:50px auto; padding:20px; background:white; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    .stage-section label { font-weight:bold; display:block; margin:10px 0 5px; }
    .stage-section input, .stage-section select { width:100%; padding:10px; margin-bottom:15px; }
    .total-price { text-align:center; font-size:22px; font-weight:bold; color:#28a745; margin-top:20px; }
    .book-now {
      display:block; width:250px; margin:30px auto; text-align:center;
      padding:15px; background:#f04e23; color:#fff; font-size:18px;
      font-weight:bold; border-radius:6px; text-decoration:none;
    }
    .book-now:hover { background:#c43c18; }
  </style>
</head>
<body>

<nav>
  <a href="index.php">Home</a>
  <a href="about.php">About</a>
  <a href="services.php">Services</a>
  <a href="venues.php">Venues</a>
  <a href="gallery.php">Gallery</a>
  <a href="contact.php">Contact</a>
  <?php if(isset($_SESSION["user_id"])): ?>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
  <?php endif; ?>
</nav>

<!-- Intro Section -->
<div class="intro-section">
  <div class="intro-text">
    <h1>Catering + Stage Services</h1>
    <p>Catraze provides complete <strong>Catering + Stage Decoration</strong> services. From delicious menus to eye-catching stage setups, our combo services handle everything so you can enjoy your special day without worry.</p>
  </div>
  <video autoplay muted loop playsinline>
    <source src="catering.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

<!-- Catering Menu -->
<div class="menu-section">
  <h2>Select Your Menu Items</h2>
  <div class="menu-grid">

    <!-- Traditional Kerala Sadhya -->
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

    <!-- Kerala-Style Biriyani -->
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
      <label><input type="checkbox" class="food" data-price="200" data-name="Fish Curry"> Fish Curry (₹200)</label>
      <label><input type="checkbox" class="food" data-price="300" data-name="Prawns Masala"> Prawns Masala (₹300)</label>
      <label><input type="checkbox" class="food" data-price="350" data-name="Crab Roast"> Crab Roast (₹350)</label>
    </div>

    <!-- Desserts -->
    <div class="card">
      <img src="Delicious Desserts.jpg" alt="Desserts">
      <h3>Desserts</h3>
      <label><input type="checkbox" class="food" data-price="100" data-name="Ice Cream"> Ice Cream (₹100)</label>
      <label><input type="checkbox" class="food" data-price="150" data-name="Gulab Jamun"> Gulab Jamun (₹150)</label>
      <label><input type="checkbox" class="food" data-price="180" data-name="Fruit Salad"> Fruit Salad (₹180)</label>
      <label><input type="checkbox" class="food" data-price="120" data-name="Payasam Dessert"> Payasam (₹120)</label>
    </div>

    <!-- Drinks -->
    <div class="card">
      <img src="drinks.jpg" alt="Drinks">
      <h3>Drinks & Beverages</h3>
      <label><input type="checkbox" class="food" data-price="50" data-name="Lemon Juice"> Lemon Juice (₹50)</label>
      <label><input type="checkbox" class="food" data-price="60" data-name="Soft Drinks"> Soft Drinks (₹60)</label>
      <label><input type="checkbox" class="food" data-price="80" data-name="Fresh Lime Soda"> Fresh Lime Soda (₹80)</label>
      <label><input type="checkbox" class="food" data-price="100" data-name="Mocktails"> Mocktails (₹100)</label>
    </div>

  </div>
</div>

<!-- Stage Section -->
<div class="stage-section">
  <h2>Stage Selection</h2>
  <label for="stageType">Select Stage Type</label>
  <select id="stageType">
    <option value="">-- Select Stage Type --</option>
    <option value="wedding">Wedding Stage</option>
    <option value="reception">Reception Stage</option>
    <option value="corporate">Corporate Stage</option>
    <option value="concert">Concert Stage</option>
    <option value="birthday">Birthday/Party Stage</option>
    <option value="cultural">Cultural/Festival Stage</option>
    <option value="other">Other (₹10 per sq. ft.)</option>
  </select>

  <label for="squareFeet">Enter Stage Size (in sq. ft.)</label>
  <input type="number" id="squareFeet" min="50" max="2000" placeholder="Enter square feet">

  <div class="total-price">Total Catering: ₹<span id="totalCatering">0</span></div>
  <div class="total-price">Total Stage: ₹<span id="totalStage">0</span></div>
  <div class="total-price">Grand Total: ₹<span id="grandTotal">0</span></div>
</div>

<a id="bookNowBtn" href="booking.php?service=both" class="book-now">Book Now</a>

<script>
let totalCatering = 0;
const totalCateringEl = document.getElementById('totalCatering');
const totalStageEl = document.getElementById('totalStage');
const grandTotalEl = document.getElementById('grandTotal');
const bookNowBtn = document.getElementById('bookNowBtn');

// Update booking link
function updateBookNowLink() {
  const selectedItems = [];
  document.querySelectorAll('.food:checked').forEach(cb => selectedItems.push(cb.dataset.name));
  const stageTotal = parseInt(totalStageEl.textContent)||0;
  const grandTotal = totalCatering + stageTotal;
  grandTotalEl.textContent = grandTotal;
  bookNowBtn.href = `booking.php?service=both&amount=${grandTotal}&items=${encodeURIComponent(JSON.stringify(selectedItems))}&stageType=${document.getElementById('stageType').value}&stageSize=${document.getElementById('squareFeet').value}`;
}

// Catering checkboxes
document.querySelectorAll('.food').forEach(cb=>{
  cb.addEventListener('change', function(){
    const price = parseInt(this.dataset.price)||0;
    if(this.checked) totalCatering += price; else totalCatering -= price;
    totalCateringEl.textContent = totalCatering;
    updateBookNowLink();
  });
});

// Nested options toggling
document.querySelectorAll('.parent').forEach(parent=>{
  parent.addEventListener('change', function(){
    const target = document.getElementById(this.dataset.target);
    if(this.checked){ target.style.display='block'; }
    else{
      target.querySelectorAll('.food:checked').forEach(cb=>{
        cb.checked=false;
        totalCatering -= parseInt(cb.dataset.price)||0;
      });
      target.style.display='none';
    }
    totalCateringEl.textContent = totalCatering;
    updateBookNowLink();
  });
});

// Stage calculation
const stageTypeSelect = document.getElementById('stageType');
const squareFeetInput = document.getElementById('squareFeet');

function calculateStagePrice(){
  const sqFt = parseInt(squareFeetInput.value)||0;
  let pricePerSqFt = 10;
  const type = stageTypeSelect.value;
  if(type==="wedding") pricePerSqFt=15;
  else if(type==="reception") pricePerSqFt=14;
  else if(type==="corporate") pricePerSqFt=15;
  else if(type==="concert") pricePerSqFt=14;
  else if(type==="birthday") pricePerSqFt=13;
  else if(type==="cultural") pricePerSqFt=6;
  const total = sqFt*pricePerSqFt;
  totalStageEl.textContent = total;
  updateBookNowLink();
}

stageTypeSelect.addEventListener('change', calculateStagePrice);
squareFeetInput.addEventListener('input', calculateStagePrice);
</script>

</body>
</html>



