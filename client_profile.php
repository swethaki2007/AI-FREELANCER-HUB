<?php
session_start();
include 'config.php';
$client_id = $_SESSION['client_id'] ?? 1;
$client = $conn->query("SELECT * FROM ai_clients WHERE client_id = $client_id")->fetch_assoc();
$projects = $conn->query("SELECT * FROM ai_projects WHERE client_id = $client_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile - FreelanceHub</title>
<style>
body{font-family:Arial;background:#C7D8FF;margin:0}
.nav{background:#1a365d;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center}
.nav a{color:white;text-decoration:none;margin-left:15px;font-weight:bold}
.container{max-width:800px;margin:30px auto;padding:0 20px}
.profile-card{background:white;padding:30px;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.1);text-align:center}
.avatar{width:90px;height:90px;background:linear-gradient(135deg,#667eea,#764ba2);color:white;font-size:40px;line-height:90px;border-radius:50%;margin:0 auto 15px;font-weight:bold}
.profile-card h2{margin:5px 0}
.badge{background:#e6fffa;color:#234e52;padding:5px 15px;border-radius:20px;font-size:13px}
.info{display:flex;justify-content:space-around;margin-top:20px;text-align:left;background:#f7fafc;padding:15px;border-radius:10px}
.info b{color:#4a5568;font-size:13px}
.info p{margin:3px 0;font-weight:bold}
h3{margin-top:30px}
.project{background:white;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);margin-bottom:12px;display:flex;justify-content:space-between;align-items:center}
.project b{font-size:16px}
.status{background:#c6f6d5;color:#22543d;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:bold}
.price{color:#2b6cb0;font-weight:bold;font-size:18px}
</style>
</head>
<body>
<div class="nav"><b>FreelanceHub - Client</b><div><a href="index.php">Home</a><a href="client.php">Post Project</a><a href="client_profile.php">My Profile</a></div></div>

<div class="container">
  <div class="profile-card">
    <div class="avatar"><?php echo strtoupper(substr($client['name'],0,1)); ?></div>
    <h2><?php echo $client['name']; ?></h2>
    <span class="badge">✔ Verified Client • <?php echo $client['country']; ?></span>
    <div class="info">
      <div><b>EMAIL</b><p><?php echo $client['email']; ?></p></div>
      <div><b>COMPANY</b><p><?php echo $client['company']; ?></p></div>
      <div><b>JOINED</b><p><?php echo date('d M Y', strtotime($client['created_at'])); ?></p></div>
    </div>
  </div>

  <h3>My Projects (<?php echo $projects->num_rows; ?>)</h3>
  <?php while($p = $projects->fetch_assoc()){ ?>
  <div class="project">
    <div><b><?php echo $p['title']; ?></b><br><small><?php echo $p['category']; ?> • <?php echo $p['created_at']; ?></small></div>
    <div style="text-align:right"><div class="price">$<?php echo $p['budget']; ?></div><span class="status"><?php echo $p['status']; ?></span></div>
  </div>
  <?php } ?>
</div>
</body>
</html>