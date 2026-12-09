<?php include 'config.php'; 
$project_id = $_GET['project_id'] ?? 0;
$project = $conn->query("SELECT * FROM ai_projects WHERE project_id=$project_id")->fetch_assoc();
if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $fid = $_POST['freelancer_id'];
  $letter = $_POST['cover_letter'];
  $bid = $_POST['bid_amount'];
  $conn->query("INSERT INTO ai_proposals (project_id, freelancer_id, cover_letter, bid_amount) VALUES ('$project_id', '$fid', '$letter', '$bid')");
  echo "<script>alert('Proposal Sent Successfully!'); window.location='projects.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Apply - FreelanceHub</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body{ background: #9ac1ee; }
.form-box{ background: #fff; max-width: 600px; margin: 30px auto; padding: 25px; border-radius: 15px; }
input, textarea{ width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; }
.btn{ background: #007bff; color: #fff; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
</style>
</head>
<body>
<div class="form-box">
<h2>Apply for: <?php echo $project['title']; ?></h2>
<p><b>Budget:</b> Rs.<?php echo $project['budget']; ?> | <b>Status:</b> <?php echo $project['status']; ?></p>
<form method="POST">
  <label>Your Freelancer ID (1 - 10)</label>
  <input type="number" name="freelancer_id" placeholder="Ex: 1" required>
  <label>Cover Letter</label>
  <textarea name="cover_letter" rows="4" placeholder="Why are you best for this project?" required></textarea>
  <label>Your Bid Amount (Rs.)</label>
  <input type="number" name="bid_amount" placeholder="Ex: 45000" required>
  <button class="btn" type="submit">Send Proposal</button>
</form>
<p><a href="projects.php">Back to Projects</a></p>
</div>
</body>
</html>