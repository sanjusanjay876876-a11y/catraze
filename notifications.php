<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Mark all notifications as read once page is opened
$conn->query("UPDATE notifications SET is_read = 1 WHERE user_id = $user_id");

// Fetch notifications
$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Count unread notifications (after marking → should be 0)
$unread_stmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = ? AND is_read = 0");
$unread_stmt->bind_param("i", $user_id);
$unread_stmt->execute();
$unread_result = $unread_stmt->get_result();
$unread = $unread_result->fetch_assoc()['unread_count'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Notifications - Catraze</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      background: #f4f4f4; 
      padding: 30px; 
    }

    h2 {
      text-align: center;
      color: #f04e23;
      margin-bottom: 25px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      position: relative;
    }

    /* Bell Icon */
    .bell {
      font-size: 32px;
      color: #f04e23;
      animation: ring 1.5s infinite;
      transform-origin: top center;
      display: inline-block;
      position: relative;
    }

    @keyframes ring {
      0% { transform: rotate(0); }
      10% { transform: rotate(15deg); }
      20% { transform: rotate(-15deg); }
      30% { transform: rotate(10deg); }
      40% { transform: rotate(-10deg); }
      50% { transform: rotate(5deg); }
      60% { transform: rotate(-5deg); }
      70%, 100% { transform: rotate(0); }
    }

    /* Red Unread Badge */
    .badge {
      position: absolute;
      top: -5px;
      right: -10px;
      background: red;
      color: white;
      font-size: 12px;
      font-weight: bold;
      padding: 4px 7px;
      border-radius: 50%;
      box-shadow: 0 0 8px rgba(0,0,0,0.2);
      animation: pulseBadge 1.2s infinite alternate;
    }

    @keyframes pulseBadge {
      from { transform: scale(1); }
      to { transform: scale(1.2); }
    }

    .notification {
      background: white;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-bottom: 15px;
      opacity: 0;                   
      transform: translateY(20px);  
      animation: fadeSlideIn 0.8s ease forwards;
    }
    .notification:nth-child(1) { 
      animation-delay: 0.2s; 
      border-left: 6px solid #28a745; 
      animation: fadeSlideIn 0.8s ease forwards, pulseGlow 1.5s infinite alternate;
    }
    .notification:nth-child(2) { animation-delay: 0.4s; }
    .notification:nth-child(3) { animation-delay: 0.6s; }

    @keyframes fadeSlideIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes pulseGlow {
      from { box-shadow: 0 0 8px rgba(40, 167, 69, 0.4); }
      to { box-shadow: 0 0 20px rgba(40, 167, 69, 0.9); }
    }

    .time { 
      font-size: 12px; 
      color: gray; 
      margin-top: 5px; 
      display: block;
    }
  </style>
</head>



<!-- Floating Go Back Arrow -->
<a href="javascript:history.back()" class="go-back-arrow" data-tooltip="Go Back">
  <span class="arrow-left"></span>
</a>
<style>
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



<body>

<h2>
  <span class="bell">🔔
    <?php if ($unread > 0): ?>
      <span class="badge"><?php echo $unread; ?></span>
    <?php endif; ?>
  </span> 
  Your Notifications
</h2>

<?php while ($row = $result->fetch_assoc()): ?>
  <div class="notification">
    <?php echo htmlspecialchars($row['message']); ?>
    <span class="time"><?php echo $row['created_at']; ?></span>
  </div>
<?php endwhile; ?>

</body>
</html>
