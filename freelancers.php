<?php
include 'config.php';
if(isset($_POST['add_freelancer'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $skill = $_POST['skill'];
    mysqli_query($conn, "INSERT INTO ai_freelancers (name, email, skill) VALUES ('$name', '$email', '$skill')");
    echo "<script>alert('Freelancer Added!'); window.location='freelancers.php';</script>";
}

$result = $conn->query("SELECT * FROM ai_freelancers");
?>
<!DOCTYPE html>
<html>
<head>
<title>Freelancers - AI Freelance Hub</title>
<style>
*{box-sizing:border-box}
body{font-family:'Segoe UI',Arial;background:#C7D8FF;margin:0}
.navbar{background:white;padding:18px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,0.05)}
.logo{font-size:22px;font-weight:800;color:#1e293b}
.logo span{color:#4a6cf7}
.nav a{margin-left:20px;text-decoration:none;color:#475569;font-weight:600}
.nav a:hover{color:#4a6cf7}
.container{max-width:1200px;margin:auto;padding:30px 20px}
h1{text-align:center;font-size:32px;color:#1e293b;margin-bottom:5px}
.sub{text-align:center;color:#64748b;margin-bottom:30px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px}
.card{background:white;border-radius:18px;padding:25px 15px;text-align:center;box-shadow:0 4px 15px rgba(0,0,0,0.06);transition:0.3s}
.card:hover{transform:translateY(-5px);box-shadow:0 10px 25px rgba(0,0,0,0.12)}
.avatar{width:70px;height:70px;border-radius:50%;background:linear-gradient(135deg,#4a6cf7,#7c3aed);color:white;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:bold;margin:auto}
.name{font-weight:700;font-size:16px;margin:12px 0 4px;color:#1e293b}
.email{font-size:13px;color:#64748b;word-break:break-all}
.badge{display:inline-block;background:#fef3c7;color:#92400e;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:bold;margin-top:10px}
.btn{display:block;margin-top:15px;background:#4a6cf7;color:white;padding:9px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:bold}
.btn:hover{background:#3b5bdb}
</style>
</head>
<body>
<div class="navbar">
<div class="logo">AI Freelance <span>Hub</span></div>
<div class="nav"><a href="index.php">Home</a><a href="projects.php">Projects</a><a href="freelancers.php">Freelancers</a><a href="login.php">Login</a></div>
</div>
<div class="container">
<h1>🌟 All Freelancers</h1>
<p class="sub">Find the best talent for your project</p>
<div style="background:white;padding:20px;border-radius:16px;margin-bottom:20px;text-align:left">
<h3 style="margin:0 0 10px 0">+ Add New Freelancer</h3>
<form method="POST" style="display:flex;gap:10px;flex-wrap:wrap">
<input type="text" name="name" placeholder="Full Name" required style="flex:1;padding:10px;border-radius:8px;border:1px solid #ddd">
<input type="email" name="email" placeholder="Email" required style="flex:1;padding:10px;border-radius:8px;border:1px solid #ddd">
<input type="text" name="skill" placeholder="Skill - Ex: Machine Learning" required style="flex:1;padding:10px;border-radius:8px;border:1px solid #ddd">
<button type="submit" name="add_freelancer" style="background:#2563eb;color:white;border:none;padding:10px 20px;border-radius:8px;font-weight:600">+ Add</button>
</form>
</div>
<div class="grid">
<?php while($row=$result->fetch_assoc()){
  $name = $row['name'] ?? $row['full_name'] ?? $row['username'] ?? 'Freelancer';
  $email = $row['email'] ?? '';
  $initial = strtoupper(substr($name,0,1));
?>
<div class="card">
<div class="avatar"><?php echo $initial; ?></div>
<div class="name"><?php echo $name; ?></div>
<div class="email"><?php echo $email; ?></div>
<div class="badge">⭐ Freelancer</div>
<a class="btn" href="projects.php">View Projects →</a>
</div>
<?php } ?>
</div>
</div>
</body>
</html>