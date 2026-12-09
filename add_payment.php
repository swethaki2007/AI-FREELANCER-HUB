<?php
include 'config.php';

if(isset($_POST['add'])){
    $contract_id = $_POST['contract_id'];
    $amount = $_POST['amount'];
    $date = $_POST['payment_date'];
    $method = $_POST['payment_method'];

    $sql = "INSERT INTO ai_payments (contract_id, amount, payment_date, payment_method) VALUES ('$contract_id','$amount','$date','$method')";
    if($conn->query($sql)){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Payment</title>
<style>
body{font-family:Arial; background:#C7D8FF; margin:0;}
.header{background:#1E3A8A; color:#fff; padding:20px; text-align:center;}
.form-box{background:#fff; max-width:500px; margin:30px auto; padding:25px; border-radius:15px;}
input, select{width:100%; padding:12px; margin:10px 0; border:1px solid #ddd; border-radius:8px; box-sizing:border-box;}
button{background:#1E3A8A; color:#fff; padding:12px; width:100%; border:none; border-radius:20px; font-size:16px; cursor:pointer;}
a{color:#1E3A8A; text-decoration:none;}
</style>
</head>
<body>
<div class="header"><h2>💰 Add New Payment</h2></div>
<div class="form-box">
<form method="POST">
<label>Contract ID</label>
<input type="number" name="contract_id" placeholder="Ex: 1" required>

<label>Amount ($)</label>
<input type="number" step="0.01" name="amount" placeholder="Ex: 500" required>

<label>Payment Date</label>
<input type="date" name="payment_date" required>

<label>Payment Method</label>
<select name="payment_method" required>
<option value="Bank Transfer">Bank Transfer</option>
<option value="PayPal">PayPal</option>
<option value="Card">Card</option>
<option value="Cash">Cash</option>
</select>

<button type="submit" name="add">Add Payment</button>
</form>
<br>
<center><a href="dashboard.php">← Back to Dashboard</a></center>
</div>
</body>
</html>