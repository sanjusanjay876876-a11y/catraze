<?php
require 'db.php';
session_start();

// Admin check
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Get design ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid design ID");
}
$design_id = intval($_GET['id']);

// Fetch design info
$stmt = $conn->prepare("SELECT * FROM venue_designs WHERE id = ?");
$stmt->bind_param("i", $design_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) die("Design not found");
$design = $result->fetch_assoc();
$stmt->close();

// Fetch pricing
$pricing = [];
$res = $conn->query("SELECT * FROM venue_design_pricing WHERE design_id = $design_id ORDER BY min_capacity ASC");
while ($row = $res->fetch_assoc()) {
    $pricing[] = $row;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    // Handle image
    $image = $design['image'];
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $imageNew = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageNew);
        // Delete old image
        if ($image && file_exists($uploadDir . $image)) unlink($uploadDir . $image);
        $image = $imageNew;
    }

    // Update design
    $stmt = $conn->prepare("UPDATE venue_designs SET name=?, description=?, image=?, status=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $description, $image, $status, $design_id);
    $stmt->execute();
    $stmt->close();

    // Update existing pricing
    if (!empty($_POST['pricing_id'])) {
        foreach ($_POST['pricing_id'] as $i => $pid) {
            $min = $_POST['min_capacity'][$i];
            $max = $_POST['max_capacity'][$i] ?: NULL;
            $price = $_POST['price'][$i];
            $stmt2 = $conn->prepare("UPDATE venue_design_pricing SET min_capacity=?, max_capacity=?, price=? WHERE id=?");
            $stmt2->bind_param("iiid", $min, $max, $price, $pid);
            $stmt2->execute();
            $stmt2->close();
        }
    }

    // Add new pricing
    if (!empty($_POST['new_min_capacity'])) {
        foreach ($_POST['new_min_capacity'] as $i => $min) {
            $max = $_POST['new_max_capacity'][$i] ?: NULL;
            $price = $_POST['new_price'][$i];
            if ($min !== "" && $price !== "") {
                $stmt3 = $conn->prepare("INSERT INTO venue_design_pricing (design_id, min_capacity, max_capacity, price) VALUES (?, ?, ?, ?)");
                $stmt3->bind_param("iiid", $design_id, $min, $max, $price);
                $stmt3->execute();
                $stmt3->close();
            }
        }
    }

    // Delete selected pricing ranges
    if (!empty($_POST['delete_pricing'])) {
        foreach ($_POST['delete_pricing'] as $pid) {
            $pid = intval($pid);
            $conn->query("DELETE FROM venue_design_pricing WHERE id=$pid");
        }
    }

    header("Location: admin_venues.php?updated=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Venue Design - <?php echo htmlspecialchars($design['name']); ?></title>
<style>
body { font-family: Arial; background:#f4f4f9; margin:0; padding:20px; }
form { background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); max-width:800px; margin:auto; }
label { display:block; margin:10px 0 5px; font-weight:bold; }
input, textarea, select { width:100%; padding:8px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; }
img.thumb { width:120px; height:80px; object-fit:cover; border-radius:5px; margin-bottom:10px; }
.pricing-row { display:flex; gap:10px; margin-bottom:10px; align-items:center; }
.pricing-row input { flex:1; }
.add-btn { background:#28a745; color:#fff; padding:6px 10px; border:none; border-radius:5px; cursor:pointer; }
.remove-btn { background:#dc3545; color:#fff; border:none; border-radius:5px; padding:6px; cursor:pointer; }
button[type=submit] { background:#f04e23; color:#fff; padding:10px 15px; border:none; border-radius:5px; cursor:pointer; margin-top:10px; }
</style>
<script>
function addNewPricingRow() {
    const container = document.getElementById('new-pricing-container');
    const row = document.createElement('div');
    row.className = 'pricing-row';
    row.innerHTML = `
        <input type="number" name="new_min_capacity[]" placeholder="Min Capacity" required>
        <input type="number" name="new_max_capacity[]" placeholder="Max Capacity (blank = no limit)">
        <input type="number" name="new_price[]" step="0.01" placeholder="Price" required>
        <button type="button" class="remove-btn" onclick="this.parentElement.remove()">X</button>
    `;
    container.appendChild(row);
}
</script>
</head>
<body>

<h1>Edit Venue Design: <?php echo htmlspecialchars($design['name']); ?></h1>
<form method="POST" enctype="multipart/form-data">

    <label>Design Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($design['name']); ?>" required>

    <label>Description</label>
    <textarea name="description" rows="4"><?php echo htmlspecialchars($design['description']); ?></textarea>

    <label>Current Image</label>
    <?php if($design['image']): ?>
        <img src="uploads/<?php echo $design['image']; ?>" class="thumb" alt="Current Image">
    <?php endif; ?>
    <input type="file" name="image" accept="image/*">

    <label>Status</label>
    <select name="status">
        <option value="active" <?php if($design['status']=='active') echo 'selected'; ?>>Active</option>
        <option value="inactive" <?php if($design['status']=='inactive') echo 'selected'; ?>>Inactive</option>
    </select>

    <h3>Existing Pricing</h3>
    <?php foreach($pricing as $p): ?>
        <div class="pricing-row">
            <input type="hidden" name="pricing_id[]" value="<?php echo $p['id']; ?>">
            <input type="number" name="min_capacity[]" value="<?php echo $p['min_capacity']; ?>" placeholder="Min Capacity" required>
            <input type="number" name="max_capacity[]" value="<?php echo $p['max_capacity']; ?>" placeholder="Max Capacity (blank = no limit)">
            <input type="number" name="price[]" value="<?php echo $p['price']; ?>" step="0.01" placeholder="Price" required>
            <label><input type="checkbox" name="delete_pricing[]" value="<?php echo $p['id']; ?>"> Delete</label>
        </div>
    <?php endforeach; ?>

    <h3>Add New Pricing Ranges</h3>
    <div id="new-pricing-container"></div>
    <button type="button" class="add-btn" onclick="addNewPricingRow()">+ Add Range</button>

    <button type="submit">Save Changes</button>
</form>

</body>
</html>
