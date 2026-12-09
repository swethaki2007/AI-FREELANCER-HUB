<?php
include 'config.php';
$total_pay = $conn->query("SELECT SUM(amount) as total FROM ai_payments")->fetch_assoc()['total'];
$payments = $conn->query("SELECT * FROM ai_payments ORDER BY payment_id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Payments - AI Freelance Hub</title>
<style>
body{font-family:Arial; margin:0; background:#C7D8FF; display:flex;}
.sidebar{width:220px; background:#fff; padding:20px; min-height:100vh;}
.sidebar a{display:block; padding:12px; text-decoration:none; color:#333; border-radius:10px; margin:5px 0;}
.sidebar a.active{background:#1E3A8A; color:#fff;}
.main{flex:1; padding:20px;}
.header{background:#1E3A8A; color:#fff; padding:20px; border-radius:15px;}
.card{background:#fff; padding:20px; border-radius:15px; margin-top:20px;}
table{width:100%; border-collapse:collapse; text-align:left;}
th,td{padding:12px; border-bottom:1px solid #ddd;}
.btn{background:#1E3A8A; color:#fff; padding:10px 18px; border-radius:20px; text-decoration:none;}
</style>
</head>
<body>
<div class="sidebar">
<h2>AI Freelance Hub 💙</h2><br>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="my_jobs.php">💼 My Jobs</a>
<a href="payments.php" class="active">💰 Payments</a>
<a href="messages.php">💬 Messages</a>
<a href="reviews.php">⭐ Reviews</a>
<a href="settings.php">⚙️ Settings</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">
<div class="header">
<h2>💰 All Payments</h2>
<p>Total Earnings: $<?php echo $total_pay; ?></p>
</div>

<div class="card">
<a href="add_payment.php" class="btn">+ Add Payment</a>
<br><br>
<table>
<tr><th>ID</th><th>Contract ID</th><th>Amount</th><th>Date</th><th>Method</th></tr>
<?php while($row = $payments->fetch_assoc()){ ?>
<tr>
    <td>#<?php echo $row['payment_id']; ?></td>
    <td><?php echo $row['contract_id']; ?></td>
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