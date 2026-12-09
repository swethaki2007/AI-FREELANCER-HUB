<?php
include 'config.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $data = $_POST;
  file_put_contents('settings.json', json_encode($data));
  echo "<script>alert('Settings saved successfully!');</script>";
}
$saved = [];
if(file_exists('settings.json')){
  $saved = json_decode(file_get_contents('settings.json'), true);
}
?>
<!DOCTYPE html>
<html>
<head><title>Settings - AI Freelance Hub</title>
<style>
*{margin:0; padding:0; box-sizing:border-box; font-family:'Inter',Arial;}
body{background:#C7D8FF; display:flex; color:#1E293B;}
.sidebar{width:250px; background:#fff; padding:25px 18px; min-height:100vh; border-right:1px solid #E2E8F0; position:fixed;}
.sidebar h2{font-size:19px; color:#1E3A8A; margin-bottom:25px;}
.sidebar a{display:flex; gap:10px; padding:12px 14px; text-decoration:none; color:#475569; border-radius:12px; margin:4px 0; font-size:14px; font-weight:600;}
.sidebar a:hover{background:#EFF6FF; color:#1E3A8A;}
.sidebar a.active{background:#1E3A8A; color:#fff;}
.main{flex:1; margin-left:250px; padding:30px 40px;}
.topbar{display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;}
.topbar h1{font-size:26px;}
.topbar p{color:#64748B; font-size:14px; margin-top:4px;}
.profile-card{background:#fff; border-radius:20px; padding:30px; display:flex; gap:20px; align-items:center; border:1px solid #E2E8F0; margin-bottom:20px;}
.avatar{width:90px; height:90px; background:linear-gradient(135deg,#1E3A8A,#3B82F6); color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:36px; font-weight:700;}
.card{background:#fff; border-radius:25px; padding:30px; border:3px solid #E2E8F0;}
.card h3{margin-bottom:20px; font-size:18px;}
.grid{display:grid; grid-template-columns:1fr 1fr; gap:18px;}
label{font-size:13px; font-weight:600; color:#334155;}
input, select, textarea{width:100%; padding:13px 15px; margin-top:7px; border:2px solid #E2E8F0; border-radius:14px; font-size:14px; outline:none;}
input:focus{border-color:#1E3A8A;}
.full{grid-column:span 2;}
.btn{margin-top:22px; background:#1E3A8A; color:#fff; padding:13px 28px; border:none; border-radius:50px; font-weight:600; cursor:pointer; font-size:14px;}
.btn2{background:#F1F5F9; color:#334155; margin-left:10px;}
.badge{background:#DCFCE7; color:#166534; padding:6px 12px; border-radius:50px; font-size:12px; font-weight:700;}
@media(max-width:700px){.sidebar{display:none;} .main{margin-left:0; padding:20px;} .grid{grid-template-columns:1fr;} .full{grid-column:span 1;}}
</style>
</head>
<body>
<div class="sidebar">
<h2>🚀 AI Freelance Hub</h2>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="jobs.php">💼 My Jobs</a>
<a href="payments.php">💰 Payments</a>
<a href="messages.php">💬 Messages</a>
<a href="reviews.php">⭐ Reviews</a>
<a href="settings.php" class="active">⚙️ Settings</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">
<div class="topbar">
<div><h1>Settings</h1><p>Manage your profile & account preferences</p></div>
<span class="badge">● Verified Freelancer</span>
</div>

<div class="profile-card">
<div class="avatar">M</div>
<div><h2>Malithi Kumarasinha</h2><p style="color:#64748B; margin-top:5px;">Full Stack Developer | UI Designer</p><p style="color:#64748B; font-size:13px; margin-top:3px;">📍 Colombo, Sri Lanka • Joined Jan 2026</p></div>
</div>

<div class="card">
<h3>👤 Personal Information</h3>
<form method="POST">
<div class="grid">
<div><label>First Name</label><input name="first_name" type="text" value="<?php echo $saved['first_name'] ?? 'Malithi'; ?>"></div>
<div><label>Last Name</label><input name="last_name" type="text" value="<?php echo $saved['last_name'] ?? 'Kumarasinha'; ?>"></div>
<div><label>Email Address</label><input name="email" type="email" value="<?php echo $saved['email'] ?? 'malithi@gmail.com'; ?>"></div>
<div><label>Phone Number</label><input name="phone" type="text" value="<?php echo $saved['phone'] ?? '+94 77 123 4567'; ?>"></div>
<div><label>Location</label><input name="location" type="text" value="<?php echo $saved['location'] ?? 'Colombo, Sri Lanka'; ?>"></div>
<div><label>Hourly Rate ($)</label><input name="rate" type="text" value="<?php echo $saved['rate'] ?? '25'; ?>"></div>
<div class="full"><label>Professional Bio</label><textarea name="bio" rows="3"><?php echo $saved['bio'] ?? 'Full Stack Developer | UI Designer'; ?></textarea></div>
<div class="full"><label>Skills (comma separated)</label><input name="skills" type="text" value="<?php echo $saved['skills'] ?? 'PHP, MySQL, HTML, CSS'; ?>"></div>
<button class="btn" type="submit">Save Changes</button>
<button class="btn btn2" type="button">Cancel</button>
</div>
</form>
</form>
</div>
</div>
</body>
</html>