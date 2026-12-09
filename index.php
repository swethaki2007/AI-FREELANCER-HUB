<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FreelanceHub - Find Work, Hire Talent</title>
<link rel="stylesheet" href="assets/css/style.css?v=100">
</head>
<style>
body{
  background: #9ac1ee;
}
footer{
  background: #ffffff;
  max-width: 900px;
  margin: 20px auto;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  text-align: center;
}
</style>
<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">💼 Freelance<span>Hub</span></a>
    <nav>
      <a href="index.php">Home</a>
      <a href="projects.php">Projects</a>
      <a href="freelancers.php">Freelancers</a>
      <a href="client.php">For Clients</a>
      <a href="login.php" class="btn-login">Login</a>
      <a href="register.php" class="btn-signup">Sign Up</a>
    </nav>
  </div>
</header>

<!-- HERO -->
<section class="hero-new">
  <div class="hero-left">
    <span class="hero-badge">✦ #1 Freelancing Platform</span>
    <h1>Find Work.<br><span>Hire Talent.</span><br>Build Dreams.</h1>
    <p>Connect with skilled freelancers and exciting projects. Your next opportunity is just a click away.</p>
     <form class="search-box" action="projects.php" method="GET">
     <input type="text" name="search" placeholder="Search projects, skills...">
     <button type="submit">Search</button>
    </form>
    <div class="hero-tags">
      <span>Popular:</span>
      <a href="#">Web Development</a>
      <a href="#">Design</a>
      <a href="#">AI</a>
    </div>
  </div>
  <div class="hero-right">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&q=80" alt="Freelancers">
    <div class="float-card card1"><b>2K+ Projects</b><br><small>Completed Successfully</small></div>
    <div class="float-card card2"><b>⭐ 4.9/5</b><br><small>Average Rating</small></div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section">
  <h2 class="section-title">Popular Categories</h2>
  <p class="section-sub">Explore opportunities across various fields</p>
  <div class="cat-grid">
    <div class="cat-card">🤖<h3>AI Development</h3><p>120+ Projects</p></div>
    <div class="cat-card">🌐<h3>Web Development</h3><p>350+ Projects</p></div>
    <div class="cat-card">🎨<h3>Design & Creative</h3><p>280+ Projects</p></div>
    <div class="cat-card">📱<h3>Mobile Apps</h3><p>150+ Projects</p></div>
    <div class="cat-card">✍️<h3>Writing</h3><p>90+ Projects</p></div>
    <div class="cat-card">📊<h3>Marketing</h3><p>110+ Projects</p></div>
  </div>
</section>

<section class="section bg-light">
<h2 class="section-title">Featured Projects</h2>
<p class="section-sub">Handpicked opportunities for you</p>
<div class="grid">
<div class="card"><span class="badge">Web Development</span><h3>E-Commerce Website</h3><p>Build a modern online store with payment integration.</p><div class="price">Rs. 50,000</div><a href="projects.php" class="btn">View Details →</a></div>
<div class="card"><span class="badge">Design</span><h3>Logo Design</h3><p>Creative logo for a new startup brand.</p><div class="price">Rs. 15,000</div><a href="projects.php" class="btn">View Details →</a></div>
<div class="card"><span class="badge">AI</span><h3>Chatbot Development</h3><p>AI chatbot for customer support.</p><div class="price">Rs. 80,000</div><a href="projects.php" class="btn">View Details →</a></div>
</div>
<center><a href="projects.php" class="btn-outline">View All Projects</a></center>
</section>

<section class="stats">
  <div><h2>1K+</h2><p>Active Freelancers</p></div>
  <div><h2>2K+</h2><p>Projects Completed</p></div>
  <div><h2>500+</h2><p>Happy Clients</p></div>
  <div><h2>4.9/5</h2><p>Average Rating</p></div>
</section>

<section class="join">
  <h2>Ready to Start Your Journey?</h2>
  <p>Join thousands of freelancers and clients building amazing things together.</p>
  <a href="register.php" class="btn-white">Get Started - It's Free</a>
  <a href="projects.php" class="btn-transparent">Browse Projects</a>
</section>

<footer><p>© 2026 FreelanceHub. Made with ❤️ in Sri Lanka</p></footer>
</body>
</html>