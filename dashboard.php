<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user'];
$user_name = $_SESSION['user_name'] ?? $user; 
include 'config.php';
$payments = $conn->query("SELECT * FROM ai_payments ORDER BY payment_id DESC LIMIT 5");
$total_pay = $conn->query("SELECT SUM(amount) as t FROM ai_payments")->fetch_assoc()['t'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard - AI Freelance Hub</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:linear-gradient(135deg,#1E3A8A,#3B82F6);min-height:100vh;display:flex}
.sidebar{width:230px;background:#fff;padding:25px}
.sidebar h2{color:#1E3A8A;margin-bottom:30px}
.sidebar a{display:block;padding:12px;color:#333;text-decoration:none;border-radius:10px;margin-bottom:5px}
.sidebar a.active,.sidebar a:hover{background:#1E3A8A;color:#fff}
.main{flex:1;padding:30px;color:#fff}
.top{display:flex;justify-content:space-between;align-items:center}
.cards{display:flex;gap:20px;margin-top:25px}
.card{background:#fff;color:#333;padding:20px;border-radius:15px;flex:1}
.card h3{color:#1E3A8A;font-size:28px}
.logout{background:#fff;color:#1E3A8A;padding:10px 18px;border-radius:20px;text-decoration:none;font-weight:bold}
</style>
</head>
<body>
<div class="sidebar">
<h2>AI Freelance Hub 💙</h2>
<a href="index.php" style="display:block; background:white; color:#1e6fd9; padding:10px; border-radius:10px; text-align:center; font-weight:bold; text-decoration:none; margin-bottom:15px;">
   Back to Home
</a>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="my-jobs.php">💼 My Jobs</a>
<a href="payments.php">💰 Payments</a>
<a href="messages.php">💬 Messages</a>
<a href="reviews.php">⭐ Reviews</a>
<a href="settings.php">⚙️ Settings</a>
<a href="logout.php">🚪 Logout</a>
</div>
<div class="main">
<div class="top">
<h1>Welcome back, <?php echo $user_name; ?>! 👋</h1>
<a class="logout" href="logout.php">Logout</a>
</div>
<p style="margin-top:8px;opacity:0.9">Here's what's happening today</p>
<div class="cards">
<div class="card"><p>Total Jobs</p><h3>12</h3></div>
<div class="card"><p>Earnings</p><h3>$1,250</h3></div>
<div class="card"><p>Rating</p><h3>4.9 ⭐</h3></div>
<div class="card"><p>Active Projects</p><h3>3</h3></div>
<div class="card"><p>Total Payments</p><h3>$<?php echo $total_pay; ?></h3></div>
</div>
<div class="card" style="margin-top:20px">
<h3>Recent Projects</h3><br>
<p>✅ Logo Design - Completed</p><br>
<p>🔥 Website Development - In Progress</p><br>
<p>⏳ App UI Design - Pending</p>
</div>
<div class="card" style="margin-top:20px">
<h3>💰 Recent Payments</h3><br>
<a href="add_payment.php" style="background:#1E3A8A; color:#fff; padding:10px 18px; border-radius:20px; text-decoration:none;">+ Add Payment</a>
<br><br>
<table width="100%" cellpadding="10" style="border-collapse:collapse; text-align:left;">
<tr><th>ID</th><th>Amount</th><th>Date</th><th>Method</th></tr>
<?php while($row = $payments->fetch_assoc()){ ?>
<tr style="border-bottom:1px solid #ddd;">
    <td>#<?php echo $row['payment_id']; ?></td>
    <td>$<?php echo $row['amount']; ?></td>
    <td><?php echo $row['payment_date']; ?></td>
    <td><?php echo $row['payment_method']; ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>
</body>
</html>