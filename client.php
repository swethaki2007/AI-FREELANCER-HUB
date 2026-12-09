<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Client Dashboard</title>
<style>
body{background:linear-gradient(135deg,#C7DBFF 50%,#fef9ff 100%);font-family:Arial;margin:0;padding:0}
.nav{background:#1a365d;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center}
.nav b{font-size:18px;color:white}
.nav .links a{color:white;text-decoration:none;margin-left:20px;font-weight:bold;font-size:14px}
.nav .links a:hover{color:#ffd700}
.container{max-width:800px;margin:30px auto;padding:20px}
.card{background:white;padding:30px;border-radius:15px;box-shadow:0 4px 20px rgba(0,0,0,0.08)}
input,textarea,select{width:100%;padding:12px;margin:8px 0 15px 0;border:1px solid #ddd;border-radius:8px;box-sizing:border-box}
button{background:#2563eb;color:white;border:none;padding:13px 25px;border-radius:10px;margin-top:10px;border:1px solid #eee;cursor:pointer;font-weight:bold;font-size:15px}
button:hover{background:#1e40af}
</style>
</head>
<body>
<div class="nav">
<b>FreelanceHub - Client</b>
<div class="links">
<a href="index.php">Home</a>
<a href="client_profile.php">My Profile</a>
<a href="all_clients.php">All Clients</a>
<a href="client_register.php">Join as Client</a>
</div>
</div>

<div class="container">
<div class="card">
<h2>Post a New Project</h2>
<form method="POST">
<b>Project Title:</b><input type="text" name="title" required>
<b>Project Description:</b><textarea name="desc" required></textarea>
<b>Budget ($):</b><input type="number" name="budget" required>
<b>Category:</b>
<select name="category_id" required>
<option value="">Select Category</option>
<?php $cats=$conn->query("SELECT * FROM ai_categories"); while($c=$cats->fetch_assoc()){ echo "<option value='".$c['category_id']."'>".$c['name']."</option>"; } ?>
</select>
<b>Your Client ID (1-10):</b><input type="number" name="cid" required>
<button>Post Project</button>
</form>
<?php
if(isset($_POST['title'])){
$title=$_POST['title']; $d=$_POST['desc']; $b=$_POST['budget']; $c=$_POST['cid']; $cat=$_POST['category_id'];
mysqli_query($conn,"INSERT INTO ai_projects (title,description,budget,client_id,category_id,status) VALUES ('$title','$d','$b','$c','$cat','open')");
echo "<p style='color:green;'><b>Project Posted Successfully!</b></p>";
}
?>
</div>
</div>
</body>
</html>