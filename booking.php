<?php
require 'db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || !$_SESSION['user_id']) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$service   = $_GET['service'] ?? '';
$amount    = floatval($_GET['amount'] ?? 0); // per guest catering price
$items     = $_GET['items'] ?? '[]';
$stageType = $_GET['stageType'] ?? '';
$stageSize = floatval($_GET['stageSize'] ?? 0);

$error = $success = "";
$selected_items = json_decode($items, true) ?? [];

// Sanitize input
function clean($data) {
    return htmlspecialchars(trim($data));
}

// Server-side total calculation
function calculate_total($service, $amount, $guests, $stageSize) {
    $cateringTotal = ($service === "catering" || $service === "both") ? $amount * $guests : 0;
    $stageTotal    = ($service === "stage" || $service === "both") ? $stageSize * 10 : 0;
    return $cateringTotal + $stageTotal;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_name      = clean($_POST["user_name"] ?? '');
    $contact_no     = clean($_POST["contact_number"] ?? '');
    $event_date     = $_POST["event_date"] ?? '';
    $guests         = abs(intval($_POST["guests"] ?? 1));
    $venue          = clean($_POST["venue"] ?? '');
    $message        = clean($_POST["message"] ?? '');
    $service_type   = $_POST["service_type"] ?? '';
    $items_selected = $_POST["items_selected"] ?? '[]';
    $stage_type     = clean($_POST["stage_type"] ?? '');
    $stage_size     = abs(floatval($_POST["stage_size"] ?? 0));

    // Recalculate total
    $total_amount = calculate_total($service_type, $amount, $guests, $stage_size);

    if (empty($user_name) || empty($contact_no) || empty($event_date) || empty($venue)) {
        $error = "Please fill all required fields.";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $contact_no)) {
        $error = "Please enter a valid contact number (10-15 digits).";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings 
            (user_id, service_type, user_name, contact_number, event_date, guests, venue, message, total_amount, items, stage_type, stage_size, status, payment_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 'Unpaid')");
        $stmt->bind_param(
            "isssiissdssi",
            $user_id, $service_type, $user_name, $contact_no, $event_date, $guests,
            $venue, $message, $total_amount, $items_selected, $stage_type, $stage_size
        );
        if ($stmt->execute()) $success = "Booking submitted successfully!";
        else $error = "Error submitting booking. Please try again.";
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Service - Catraze</title>
<style>
body { font-family: Arial; background: #f4f4f4; padding: 30px; }
form { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
h2 { text-align: center; color: #f04e23; }
input, textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
button { width: 100%; padding: 10px; background: #f04e23; color: white; border: none; font-size: 16px; border-radius: 5px; cursor: pointer; }
.msg { text-align: center; font-weight: bold; }
.success { color: green; }
.error { color: red; }
.readonly-box { background: #eee; padding: 10px; border-radius: 4px; font-weight: bold; }
.items-box { background: #f0f0f0; padding: 10px; border-radius: 5px; margin: 10px 0; }
</style>
</head>
<body>

<h2>Book a Service</h2>

<?php if ($success): ?><div class="msg success"><?= htmlspecialchars($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="msg error"><?= htmlspecialchars($error); ?></div><?php endif; ?>

<form method="POST" autocomplete="off" id="bookingForm">
    <label>Your Name:</label>
    <input type="text" name="user_name" required maxlength="100">

    <label>Contact Number:</label>
    <input type="text" name="contact_number" required pattern="[0-9]{10,15}" maxlength="15">

    <label>Selected Service:</label>
    <div class="readonly-box"><?= ucfirst(clean($service)); ?></div>
    <input type="hidden" name="service_type" value="<?= clean($service); ?>">

    <?php if (!empty($selected_items)): ?>
    <label>Selected Items:</label>
    <div class="items-box"><ul>
        <?php foreach ($selected_items as $item): ?><li><?= htmlspecialchars($item); ?></li><?php endforeach; ?>
    </ul></div>
    <input type="hidden" name="items_selected" value='<?= htmlspecialchars(json_encode($selected_items)); ?>'>
    <?php endif; ?>

    <?php if ($service === "catering" || $service === "both"): ?>
    <label>Number of Guests:</label>
    <input type="number" name="guests" min="1" value="1" id="guestsInput">
    <?php endif; ?>

    <?php if ($service === "stage" || $service === "both"): ?>
    <label>Stage Type:</label>
    <div class="readonly-box"><?= ucfirst(clean($stageType)); ?></div>
    <input type="hidden" name="stage_type" value="<?= clean($stageType); ?>">

    <label>Stage Size (sq. ft.):</label>
    <div class="readonly-box"><?= $stageSize; ?></div>
    <input type="hidden" name="stage_size" value="<?= $stageSize; ?>">
    <?php endif; ?>

    <label>Event Date:</label>
    <input type="date" name="event_date" required>

    <label>Venue Address:</label>
    <textarea name="venue" rows="3" required></textarea>

    <label>Special Instructions (optional):</label>
    <textarea name="message" rows="3"></textarea>

    <label>Total Amount:</label>
    <div class="readonly-box" id="totalAmountBox">₹<?= number_format(calculate_total($service, $amount, 1, $stageSize)); ?></div>
    <input type="hidden" name="total_amount" id="totalAmountInput" value="<?= calculate_total($service, $amount, 1, $stageSize); ?>">

    <button type="submit">Submit Booking</button>
</form>

<script>
const guestsInput = document.getElementById('guestsInput');
const totalBox = document.getElementById('totalAmountBox');
const totalInput = document.getElementById('totalAmountInput');

const perGuestAmount = <?= json_encode($amount); ?>;
const stageSize = <?= json_encode($stageSize); ?>;
const service = <?= json_encode($service); ?>;

function updateTotal() {
    let guests = 1;
    if (guestsInput && (service === "catering" || service === "both")) {
        guests = parseInt(guestsInput.value) || 1;
    }
    let cateringTotal = (service === "catering" || service === "both") ? perGuestAmount * guests : 0;
    let stageTotal = (service === "stage" || service === "both") ? stageSize * 10 : 0;
    let total = cateringTotal + stageTotal;

    totalBox.textContent = '₹' + total.toLocaleString();
    totalInput.value = total;
}

// Initial total update
updateTotal();

// Update dynamically when guests change
guestsInput?.addEventListener('input', updateTotal);
</script>

</body>
</html>
