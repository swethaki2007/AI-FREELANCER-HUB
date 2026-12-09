<?php
session_start();
include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $user_type = $_POST['user_type']; 
  $phone = isset($_POST['phone']) ? $_POST['phone'] : '';

  $check = mysqli_query($conn, "SELECT * FROM ai_users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
     echo "<script>alert('This Email is already registered! Please Login.'); window.location='login.php';</script>";
    exit();
}
  
  $sql = "INSERT INTO ai_users (name, email, password, user_type, phone) VALUES ('$name', '$email', '$password', '$user_type', '$phone')";
  
  if(mysqli_query($conn, $sql)){
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_type'] = $user_type;
    header("Location: login.php"); 
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register - AI Freelance Hub</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:#0b6fc4;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.box{background:#f9fbf7;width:100%;max-width:900px;display:flex;border-radius:20px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.2)}
.left{width:50%;padding:40px 30px;text-align:center;display:flex;flex-direction:column;justify-content:center}
.left img{width:100%;max-width:220px;margin:0 auto}
.left h2{font-size:26px;margin-top:15px}
.left p{color:#555}
.right{width:50%;padding:45px 40px}
.right h2{font-size:26px;color:#1e4f8a}
.right p{color:#555;margin:5px 0 20px}
.right input{width:100%;padding:13px 15px;margin-bottom:15px;border:none;background:#f1f4f6;border-radius:10px;outline:none;font-size:15px}
.right button{width:100%;background:#144d8c;color:#fff;border:none;padding:14px;border-radius:30px;font-size:16px;font-weight:700;cursor:pointer}
.right a{color:#144d8c}
.link{margin-top:15px;text-align:center;color:#555}
@media(max-width:700px){.box{flex-direction:column}.left,.right{width:100%}}
</style>
</head>
<body>
<div class="box">
  <div class="left">
    <img src="freelancer1.jpg.jpg">
    <h2>"Join us and turn your skills into opportunities!" 💙</h2>
    <p>Find the best AI freelancers here</p>
  </div>
  <div class="right">
    <h2>Create Account! 👋</h2>
    <p>Register your account</p>
    <form action="register.php" method="POST">
        <label>I am a:</label>
<select name="user_type" style="width:100%; padding:12px; border:2px solid #1E3A8A; border-radius:14px; margin-bottom:10px;">
  <option value="freelancer">Freelancer - I want to find work</option>
  <option value="client">Client - I want to hire talent</option>
</select>
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
    <div class="link">Already have an account? <a href="login.php">Login</a></div>
  </div>
</div>
</body>
</html>