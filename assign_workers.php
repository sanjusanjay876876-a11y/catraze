<?php
require 'db.php';
session_start();

// Only admin
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$booking_id = intval($_GET['booking_id'] ?? 0);
$salary_per_day = 700;

// --- Fetch Booking ---
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id=? AND status='approved'");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$booking) die("Booking not found or not approved.");

// --- Handle Add Permanent Worker ---
if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['add_permanent_worker'])){
    $name = trim($_POST['worker_name']);
    $contact = trim($_POST['contact']);
    if($name && $contact){
        if(!$conn->query("INSERT INTO permanent_workers (worker_name, contact) VALUES ('$name','$contact')")){
            die("Error adding permanent worker: " . $conn->error);
        }
    }
    header("Location: assign_workers.php?booking_id=$booking_id");
    exit();
}

// --- Handle Assign Workers ---
if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['assign_workers'])){
    $selected_workers = $_POST['worker'] ?? [];
    $roles = $_POST['role_assign'] ?? [];
    $salaries = $_POST['salary_assign'] ?? [];

    foreach($selected_workers as $index=>$worker_id){
        $worker_id = intval($worker_id);
        $role = $roles[$index];
        $salary = intval($salaries[$index]);

        // Fetch worker info
        $stmt = $conn->prepare("SELECT worker_name, contact FROM permanent_workers WHERE id=?");
        $stmt->bind_param("i",$worker_id);
        if(!$stmt->execute()){
            die("Error fetching worker info: ".$stmt->error);
        }
        $stmt->bind_result($worker_name, $contact);
        $stmt->fetch();
        $stmt->close();

        // Insert assigned worker
        $stmt = $conn->prepare("INSERT INTO workers (booking_id, worker_id, worker_name, role, contact, salary_per_day, total_salary) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("iisssii",$booking_id,$worker_id,$worker_name,$role,$contact,$salary,$salary);
        if(!$stmt->execute()){
            die("Error inserting worker: ".$stmt->error);
        }
        $stmt->close();
    }
    header("Location: assign_workers.php?booking_id=$booking_id");
    exit();
}

// --- Handle Edit Assigned Worker ---
foreach($_POST as $key=>$value){
    if(str_starts_with($key,'update_worker')){
        $worker_id = intval(str_replace('update_worker[','',str_replace(']','',$key)));
        $new_role = $_POST['edit_role'][$worker_id];
        $new_salary = intval($_POST['edit_salary'][$worker_id]);
        $total_salary = $new_salary; // per day

        $stmt = $conn->prepare("UPDATE workers SET role=?, salary_per_day=?, total_salary=? WHERE id=?");
        $stmt->bind_param("siii",$new_role,$new_salary,$total_salary,$worker_id);
        if(!$stmt->execute()){
            die("Error updating worker: ".$stmt->error);
        }
        $stmt->close();
        header("Location: assign_workers.php?booking_id=$booking_id");
        exit();
    }
}

// --- Fetch Assigned Workers ---
$workers = $conn->query("SELECT * FROM workers WHERE booking_id=$booking_id ORDER BY id ASC");
$workers_array = [];
$total_workers = 0; $total_salary=0;

while($w = $workers->fetch_assoc()){
    $workers_array[] = $w;
    $total_workers++;
    $total_salary += $w['total_salary'];
}

// --- Available Permanent Workers ---
$assigned_ids = array_map(fn($w)=>$w['worker_id'],$workers_array);
if(count($assigned_ids)>0){
    $ids_str = implode(',',$assigned_ids);
    $permanent_workers = $conn->query("SELECT * FROM permanent_workers WHERE id NOT IN ($ids_str) ORDER BY worker_name ASC");
}else{
    $permanent_workers = $conn->query("SELECT * FROM permanent_workers ORDER BY worker_name ASC");
}
$available_count = $permanent_workers->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Workers - Booking #<?= $booking_id ?></title>
<style>
body{font-family:Arial;padding:20px;background:#f4f4f4;}
h2,h3{color:#f04e23;text-align:center;}
.box{background:white;padding:20px;margin:20px auto;border-radius:10px;max-width:950px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:center;}
th{background:#f04e23;color:white;}
select,input[type="number"],input[type="text"]{width:90%;padding:5px;}
button{padding:10px;background:#28a745;color:white;border:none;border-radius:5px;cursor:pointer;width:100%;margin-top:10px;}
button:hover{background:#218838;}
</style>
</head>
<body>

<h2>Assign Workers for Booking #<?= $booking_id ?></h2>

<!-- Workers Summary and Inline Edit -->
<div class="box">
<h3>Workers Summary</h3>
<p>Total Workers Assigned: <?= $total_workers ?> | Total Salary: ₹<?= $total_salary ?></p>
<?php if($total_workers>0): ?>
<form method="POST">
<table>
<tr><th>ID</th><th>Name</th><th>Role</th><th>Salary/Day</th><th>Total Salary</th><th>Action</th></tr>
<?php foreach($workers_array as $w): ?>
<tr>
<td><?= $w['id'] ?></td>
<td><?= htmlspecialchars($w['worker_name']) ?></td>
<td>
<select name="edit_role[<?= $w['id'] ?>]">
<option value="Catering" <?= $w['role']=='Catering'?'selected':'' ?>>Catering</option>
<option value="Stage" <?= $w['role']=='Stage'?'selected':'' ?>>Stage</option>
<option value="Both" <?= $w['role']=='Both'?'selected':'' ?>>Both</option>
</select>
</td>
<td><input type="number" name="edit_salary[<?= $w['id'] ?>]" value="<?= $w['salary_per_day'] ?>" min="1" required></td>
<td>₹<?= $w['total_salary'] ?></td>
<td><button type="submit" name="update_worker[<?= $w['id'] ?>]">💾 Save</button></td>
</tr>
<?php endforeach; ?>
</table>
</form>
<?php else: ?>
<p style="text-align:center;color:red;">❌ No workers assigned yet.</p>
<?php endif; ?>
</div>

<!-- Add Permanent Worker -->
<div class="box">
<h3>Add Permanent Worker</h3>
<form method="POST">
<input type="text" name="worker_name" placeholder="Worker Name" required>
<input type="text" name="contact" placeholder="Contact Number" required>
<button type="submit" name="add_permanent_worker">Add Worker</button>
</form>
</div>

<!-- Assign Permanent Workers -->
<div class="box">
<h3>Available Permanent Workers for Assignment: <?= $available_count ?></h3>
<?php if($available_count>0): ?>
<form method="POST">
<table>
<tr><th>Select</th><th>Name</th><th>Role</th><th>Salary/Day</th></tr>
<?php
$permanent_workers->data_seek(0);
while($w=$permanent_workers->fetch_assoc()): ?>
<tr>
<td><input type="checkbox" name="worker[]" value="<?= $w['id'] ?>"></td>
<td><?= htmlspecialchars($w['worker_name']) ?></td>
<td>
<select name="role_assign[]">
<option value="Catering">Catering</option>
<option value="Stage">Stage</option>
<option value="Both">Both</option>
</select>
</td>
<td><input type="number" name="salary_assign[]" value="<?= $salary_per_day ?>" min="1" required></td>
</tr>
<?php endwhile; ?>
</table>
<button type="submit" name="assign_workers">Assign Selected Workers</button>
</form>
<?php else: ?>
<p style="color:red;">No available permanent workers left.</p>
<?php endif; ?>
</div>

</body>
</html>
