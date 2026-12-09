<?php include 'config.php'; ?>
<?php

if(isset($_POST['add_message'])){
    $sender_id = $_POST['sender_id'];
    $receiver_id = $_POST['receiver_id'];
    $message = $_POST['message'];
    mysqli_query($conn, "INSERT INTO ai_messages (sender_id, receiver_id, message) VALUES ('$sender_id', '$receiver_id', '$message')");
    echo "<script>alert('Message Sent Successfully!'); window.location='messages.php';</script>";
}

$users = mysqli_query($conn, "SELECT * FROM ai_users");
$result = mysqli_query($conn, "SELECT ai_messages.*, ai_users.name as sender_name FROM ai_messages JOIN ai_users ON ai_messages.sender_id = ai_users.user_id ORDER BY message_id DESC");
$count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Messages</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#C7D8FF;margin:0;padding:20px}
.container{max-width:800px;margin:0 auto}
.back{color:#2563eb;text-decoration:none;font-weight:600}
.header{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:white;padding:25px;border-radius:16px;margin-bottom:15px}
.header h1{margin:0;font-size:28px}
.header p{margin:5px 0;opacity:0.9}
.msg{background:white;padding:20px;border-radius:16px;margin-bottom:15px;display:flex;flex-direction:column}
.msg h3{margin:0;color:#000000}
.msg p{margin:5px 0;color:#000000;font-size:14px}
.badge{padding:6px 12px;border-radius:20px;font-size:12px;font-weight:bold;width:fit-content}
.unread{background:#dbeafe;color:#1e40af}
.read{background:#f1f5f9;color:#475569}
input,select,textarea{width:100%;padding:10px;margin-bottom:10px;border-radius:8px;border:1px solid #ddd;box-sizing:border-box}
button{background:#2563eb;color:white;border:none;padding:12px 20px;border-radius:8px;cursor:pointer;font-weight:600;width:100%}
</style>
</head>
<body>
<div class="container">
<a class="back" href="dashboard.php">Back to Dashboard</a>
<div class="header">
<h1>Messages</h1>
<p>You have <?php echo $count; ?> new messages</p>
</div>

<div class="msg">
<h3>Add New Message</h3><br>
<form method="POST">
<label>From:</label>
<select name="sender_id" required>
<option value="">-- Select Sender --</option>
<?php mysqli_data_seek($users,0); while($u = mysqli_fetch_assoc($users)){ ?>
<option value="<?php echo $u['user_id']; ?>"><?php echo $u['name']; ?></option>
<?php } ?>
</select>
<label>To:</label>
<select name="receiver_id" required>
<option value="">-- Select Receiver --</option>
<?php $users2 = mysqli_query($conn, "SELECT * FROM ai_users"); while($u2 = mysqli_fetch_assoc($users2)){ ?>
<option value="<?php echo $u2['user_id']; ?>"><?php echo $u2['name']; ?></option>
<?php } ?>
</select>
<textarea name="message" placeholder="Type your message..." required></textarea>
<button type="submit" name="add_message">Send Message</button>
</form>
</div>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<div class="msg">
<h3><?php echo $row['sender_name']; ?></h3>
<p><?php echo $row['message']; ?></p>
<small><?php echo $row['sent_at']; ?></small><br>
<span class="badge unread">New</span>
</div>
<?php } ?>

</div>
</body>
</html>