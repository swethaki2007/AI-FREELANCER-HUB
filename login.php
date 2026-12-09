<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $password = $_POST['password'];

  
  $result = mysqli_query($conn, "SELECT * FROM ai_users WHERE email='$email'");
  $row = mysqli_fetch_assoc($result);

  if($row && password_verify($password, $row['password'])){
    $_SESSION['user'] = $row['email'];
    $_SESSION['user_name'] = $row['name'];   
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['user_type'] = $row['user_type'];
    header("Location: dashboard.php");
    exit();
  } else {
    echo "<script>alert('Email or Password Wrong!');</script>";
  }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - AI Freelance Hub</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:linear-gradient(135deg,#1E3A8A,#3B82F6);min-height:100vh;display:flex;justify-content:center;align-items:center}
.login-box{background:#fff;width:850px;display:flex;border-radius:20px;overflow:hidden}
.left{flex:1;background:#E0F2FE;padding:20px;text-align:center}
.left img{width:100%;max-width:300px;margin-top:20px}
.right{flex:1;padding: 90px;}
.right h2{color:#1E3A8A;margin-bottom:10px}
.right input{width:100%;padding:12px;margin:10px 0;border:1px solid #ddd;border-radius:10px}
.login-btn{width:100%;padding:12px;background:#1E3A8A;color:#fff;border:none;border-radius:20px;cursor:pointer;font-weight:bold}
</style>
</head>
<body>
<div class="login-box">
  <div class="left">
    <img src="freelancer.jpg.jpg">
    <h2>Welcome To AI Freelance Hub</h2>
    <p>Find the best AI freelancers here</p>
  </div>
  <div class="right">
    <h2>Welcome Back! 👋</h2>
    <p>Login to your account</p>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login" class="login-btn">Login</button>
    </form>
    <p style="margin-top:15px">Don't have an account? <a href="register.php">Register</a></p>
  </div>
</div>
</body>
</html>