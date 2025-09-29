<?php
require 'db.php';
session_start();

// Restrict access to admin only
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    // Delete from venue_designs will automatically delete pricing (ON DELETE CASCADE)
    $conn->query("DELETE FROM venue_designs WHERE id = $delete_id");
    header("Location: admin_venues.php?deleted=1");
    exit();
}

// Handle New Design Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_design'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $image = null;

    // Image Upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
    }

    // Insert into venue_designs
    $stmt = $conn->prepare("INSERT INTO venue_designs (name, description, image, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $description, $image, $status);
    $stmt->execute();
    $design_id = $stmt->insert_id;

    // Insert Pricing Ranges
    if (!empty($_POST['min_capacity'])) {
        foreach ($_POST['min_capacity'] as $i => $min) {
            $max = $_POST['max_capacity'][$i] ?: NULL;
            $price = $_POST['price'][$i];
            if ($min !== "" && $price !== "") {
                $stmt2 = $conn->prepare("INSERT INTO venue_design_pricing (design_id, min_capacity, max_capacity, price) VALUES (?, ?, ?, ?)");
                $stmt2->bind_param("iiid", $design_id, $min, $max, $price);
                $stmt2->execute();
            }
        }
    }

    header("Location: admin_venues.php?success=1");
    exit();
}

// Fetch all designs with pricing
$query = "
  SELECT d.id, d.name, d.description, d.image, d.status, p.min_capacity, p.max_capacity, p.price
  FROM venue_designs d
  LEFT JOIN venue_design_pricing p ON d.id = p.design_id
  ORDER BY d.id DESC, p.min_capacity ASC
";
$result = $conn->query($query);

$designs = [];
while ($row = $result->fetch_assoc()) {
    $designs[$row['id']]['info'] = [
        'name' => $row['name'],
        'description' => $row['description'],
        'image' => $row['image'],
        'status' => $row['status']
    ];
    $designs[$row['id']]['pricing'][] = [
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
<title>Admin - Manage Venue Designs</title>
<style>
body { font-family: Arial, sans-serif; background:#f7f7f7; margin:0; padding:20px; }
h1 { color:#f04e23; text-align:center; margin-bottom:20px; }

/* Form styling */
form { background:#fff; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); max-width:700px; margin:auto; margin-bottom:40px; }
label { display:block; margin:10px 0 5px; font-weight:bold; }
input, textarea, select { width:100%; padding:8px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; }
button { cursor:pointer; border:none; border-radius:5px; }
button[type=submit] { background:#f04e23; color:#fff; padding:10px 15px; margin-top:10px; }
.add-btn { background:#28a745; color:#fff; padding:8px 12px; margin-bottom:10px; }
.remove-btn { background:#dc3545; color:#fff; padding:5px 8px; }

/* Pricing rows */
.pricing-row { display:flex; gap:10px; margin-bottom:10px; }
.pricing-row input { flex:1; }

/* Venue grid */
.venue-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(250px,1fr)); gap:25px; justify-items:center; }
.card { background:#fff; border-radius:20px; box-shadow:0 6px 20px rgba(0,0,0,0.15); overflow:hidden; width:100%; max-width:300px; display:flex; flex-direction:column; transition:0.3s; }
.card:hover { transform:translateY(-5px); box-shadow:0 10px 30px rgba(0,0,0,0.2); }
.card img { width:100%; height:220px; object-fit:cover; border-top-left-radius:20px; border-top-right-radius:20px; }
.card-content { padding:15px; text-align:center; flex:1; display:flex; flex-direction:column; justify-content:space-between; }
.card-content h3 { margin:0 0 10px 0; color:#f04e23; }
.card-content p { margin:0 0 10px 0; font-size:14px; color:#555; }
.pricing { font-size:13px; margin-bottom:10px; }
.pricing ul { list-style:none; padding:0; margin:0; }
.pricing li { margin:5px 0; }

/* Admin actions */
.admin-actions { display:flex; justify-content:center; gap:10px; margin-top:10px; }
.admin-actions a { text-decoration:none; padding:6px 12px; border-radius:5px; color:#fff; font-size:13px; }
.edit-btn { background:#007bff; }
.edit-btn:hover { background:#0056b3; }
.delete-btn { background:#dc3545; }
.delete-btn:hover { background:#b02a37; }
</style>
<script>
function addPricingRow() {
    const container = document.getElementById('pricing-container');
    const row = document.createElement('div');
    row.className = 'pricing-row';
    row.innerHTML = `
        <input type="number" name="min_capacity[]" placeholder="Min Capacity" required>
        <input type="number" name="max_capacity[]" placeholder="Max Capacity (blank = no limit)">
        <input type="number" name="price[]" step="0.01" placeholder="Price" required>
        <button type="button" class="remove-btn" onclick="this.parentElement.remove()">X</button>
    `;
    container.appendChild(row);
}
</script>
</head>
<body>

<h1>Add New Venue Design</h1>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="add_design" value="1">
    <label>Design Name</label>
    <input type="text" name="name" required>

    <label>Description</label>
    <textarea name="description" rows="4"></textarea>

    <label>Image</label>
    <input type="file" name="image" accept="image/*">

    <label>Status</label>
    <select name="status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>

    <h3>Pricing Ranges</h3>
    <div id="pricing-container">
        <div class="pricing-row">
            <input type="number" name="min_capacity[]" placeholder="Min Capacity" required>
            <input type="number" name="max_capacity[]" placeholder="Max Capacity (blank = no limit)">
            <input type="number" name="price[]" step="0.01" placeholder="Price" required>
        </div>
    </div>
    <button type="button" class="add-btn" onclick="addPricingRow()">+ Add Range</button>

    <button type="submit">Save Design</button>
</form>

<h1>Existing Venue Designs</h1>
<div class="venue-grid">
    <?php foreach ($designs as $id => $design): ?>
      <div class="card">
        <img src="uploads/<?php echo htmlspecialchars($design['info']['image']); ?>" alt="">
        <div class="card-content">
          <div>
            <h3><?php echo htmlspecialchars($design['info']['name']); ?></h3>
            <p><?php echo htmlspecialchars($design['info']['description']); ?></p>
          </div>
          <div class="pricing">
            <strong>Pricing:</strong>
            <ul>
              <?php foreach ($design['pricing'] as $p): ?>
                <li>
                  <?php echo $p['min']; ?>–<?php echo $p['max'] ? $p['max'] : "+"; ?> guests:
                  ₹<?php echo number_format($p['price'],2); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="admin-actions">
            <a href="edit_venue.php?id=<?php echo $id; ?>" class="edit-btn">Edit</a>
            <a href="admin_venues.php?delete=<?php echo $id; ?>" class="delete-btn" onclick="return confirm('Delete this design?')">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
</div>

</body>
</html>
