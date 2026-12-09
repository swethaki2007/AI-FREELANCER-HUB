<?php
include 'config.php';
$error = "";
if(isset($_POST['register'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $company = $_POST['company'];
  $country = $_POST['country'];
  $check = $conn->query("SELECT * FROM ai_clients WHERE email='$email'");
  if($check->num_rows > 0){
    $error = "This Email Already Registered. Please Use Another Email.";
  } else {
    $conn->query("INSERT INTO ai_clients (name, email, company, country) VALUES ('$name','$email','$company','$country')");
    $id = $conn->insert_id;
    session_start();
    $_SESSION['client_id'] = $id;
    header("Location: client_profile.php");
    exit();
  }
}
?>
<!DOCTYPE html>
<html>
<head><title>Join as Client</title>
<style>
body{font-family:Arial;background:#C7D8FF;margin:0}
.nav{background:#1a365d;color:white;padding:15px 30px}
.nav a{color:white;text-decoration:none;margin-left:15px;font-weight:bold}
.card{max-width:450px;margin:40px auto;background:white;padding:30px;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.1)}
h2{text-align:center;color:#1a365d}
input,select{width:100%;padding:12px;margin:8px 0;border:1px solid #ddd;border-radius:8px;box-sizing:border-box}
button{width:100%;padding:13px;background:linear-gradient(135deg,#667eea,#764ba2);color:white;border:none;border-radius:8px;font-size:16px;font-weight:bold;cursor:pointer}
.error{background:#ffe0e0;color:#c00;padding:10px;border-radius:8px;text-align:center;margin-bottom:10px;font-size:14px}
</style>
</head>
<body>
<div class="nav"><b>FreelanceHub - Client</b><a href="index.php">Home</a></div>
<div class="card">
<h2>Join as a Client</h2>
<p style="text-align:center;color:#666">Register to Post Your Project</p>
<?php if($error!=""){ echo '<div class="error">'.$error.'</div>'; } ?>
<form method="POST">
<input type="text" name="name" placeholder="Your Full Name" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="text" name="company" placeholder="Company Name" required>
<input type="text" name="country" placeholder="Country - Ex: Sri Lanka" required>
<button type="submit" name="register">Create Client Account</button>
</form>
<p style="text-align:center;font-size:13px">Already a Client? <a href="client_profile.php">My Profile</a></p>
</div>
</body>
</html>