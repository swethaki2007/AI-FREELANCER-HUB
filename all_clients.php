<?php
include 'config.php';
$result = $conn->query("SELECT * FROM ai_clients ORDER BY client_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Clients</title>
<style>
body{font-family:Arial;background:#C7D8FF;margin:0}
.nav{background:#1a365d;color:white;padding:15px 30px;display:flex;justify-content:space-between}
.nav a{color:white;text-decoration:none;margin-left:15px;font-weight:bold}
.title{text-align:center;margin-top:30px}
.title h1{color:#1a365d;margin:0}
.title p{color:#666}
.grid{max-width:1100px;margin:30px auto;display:grid;grid-template-columns:repeat(4,1fr);gap:20px;padding:0 20px}
.card{background:white;padding:25px 15px;border-radius:15px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.08)}
.avatar{width:60px;height:60px;background:#2563eb;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:bold;margin:0 auto 10px}
.card h3{margin:5px 0;font-size:16px;color:#222}
.card p{margin:3px 0;font-size:13px;color:#777}
.badge{background:#fff7cc;color:#b7791f;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:bold;display:inline-block;margin:8px 0}
.btn{display:block;background:#2563eb;color:white;text-decoration:none;padding:10px;border-radius:10px;font-weight:bold;margin-top:10px}
.btn:hover{background:#1e40af}
</style>
</head>
<body>
<div class="nav">
<b>FreelanceHub</b>
<div>
<a href="index.php">Home</a>
<a href="freelancers.php">All Freelancers</a>
<a href="all_clients.php">All Clients</a>
<a href="client_register.php">Join as Client</a>
</div>
</div>

<div class="title">
<h1>All Clients</h1>
<p>Find the best clients for your work</p>
</div>

<div class="grid">
<?php while($row = $result->fetch_assoc()){ ?>
<div class="card">
<div class="avatar"><?php echo strtoupper(substr($row['name'],0,1)); ?></div>
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['email']; ?></p>
<p><?php echo $row['company']; ?> - <?php echo $row['country']; ?></p>
<span class="badge">Client</span>
<a class="btn" href="client_profile.php?id=<?php echo $row['client_id']; ?>">View Projects</a>
</div>
<?php } ?>
</div>

</body>
</html>