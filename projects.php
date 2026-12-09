<?php
include 'config.php';
if(isset($_GET['delete'])){
  $del_id = $_GET['delete'];
  $conn->query("DELETE FROM ai_projects WHERE project_id = $del_id");
  header("Location: projects.php");
  exit();
}
if(isset($_POST['add_project'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $budget = $_POST['budget'];
    $status = $_POST['status'];
    $client_id = $_POST['client_id'];
    mysqli_query($conn, "INSERT INTO ai_projects (title, description, budget, status, client_id) VALUES ('$title','$description','$budget','$status','$client_id')");
    echo "<script>alert('Project Added!'); window.location='projects.php';</script>";
}
$result = $conn->query("SELECT ai_projects.*, ai_clients.name AS client_name FROM ai_projects LEFT JOIN ai_clients ON ai_projects.client_id = ai_clients.client_id ORDER BY project_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Projects - AI Freelance Hub</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; family:'segoe UI', sans-serif; }
body { background:#C7D8FF; }
.header { background:#1e6fd9; color:white; padding:18px 40px; display:flex; justify-content:space-between; align-items:center; }
.header a { color:white; text-decoration:none; margin-left:20px; font-weight:600; }
.container { max-width:1200px; margin:30px auto; padding:0 20px; }
h1 { text-align:center; font-size:32px; margin-bottom:8px; }
.subtitle { text-align:center; color:#666; margin-bottom:30px; }
.grid { display:grid; grid-template-columns:repeat(3, 1fr); gap: 15px; }
.card { background:white; border-radius:16px; padding:22px; box-shadow:0 4px 15px rgba(0,0,0,0.08); transition:0.3s; border-top:4px solid #1e6fd9; }
.card:hover { transform:translateY(-6px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }
.card h3 { font-size:19px; margin-bottom:8px; }
.card p { color:#666; font-size:14px; line-height:1.5; }
.budget { font-size:18px; font-weight:bold; color:#1e6fd9; margin:12px 0 8px; }
.badge { display:inline-block; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:bold; }
.open { background:#e6f4ea; color:#137333; }
.progress { background:#fef7e0; color:#b06000; }
.completed { background:#e8f0fe; color:#1a56db; }
.btn { display:block; background:#1e6fd9; color:white; text-align:center; padding:10px; border-radius:10px; text-decoration:none; font-weight:bold; margin-top:15px; }
.btn:hover { background:#155cb8; }
</style>
</head>
<body>

<div class="header">
  <h2>AI Freelance Hub </h2>
  <div><a href="index.php">Home</a> <a href="projects.php">Projects</a> <a href="freelancers.php">Freelancers</a> <a href="login.php">Login</a><a href="my_proposal.php">My Proposals</a><a href="manage_proposals.php">Manage Proposals</a></div>
</div>

<div class="container">
  <h1>All Projects</h1>
  <p class="subtitle">Find your next opportunity • <?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM ai_projects")); ?> Projects Available</p>
  <div style="background:white;padding:20px;border-radius:16px;margin-bottom:20px;text-align:left">
<h3 style="margin:0 0 10px 0">+ Add New Project</h3>
<form method="POST" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
<input type="text" name="title" placeholder="Ex: AI Resume Builder App" required style="flex:1;min-width:180px;padding:12px;border-radius:8px;border:1px solid #ddd">
<input type="text" name="description" placeholder="Ex: Build an app that makes CVs using AI" required style="flex:1;min-width:180px;padding:12px;border-radius:8px;border:1px solid #ddd">
<input type="number" name="budget" placeholder="Ex: 1200" required style="width:110px;padding:12px;border-radius:8px;border:1px solid #ddd">
<input type="number" name="client_id" placeholder="Client ID - Ex: 1" required style="width:110px;padding:12px;border-radius:8px;border:1px solid #ddd">
<select name="status" style="width:130px;padding:12px;border-radius:8px;border:1px solid #ddd">
<option value="Open">Open</option>
<option value="In Progress">In Progress</option>
<option value="Completed">Completed</option>
</select>
<button type="submit" name="add_project" style="background:#2563eb;color:white;border:none;padding:12px 20px;border-radius:8px;font-weight:600">+ Add Project</button>
</form>
</div>

  <div class="grid">
  <?php
  $result = mysqli_query($conn, "SELECT ai_projects.*, ai_clients.name AS client_name FROM ai_projects LEFT JOIN ai_clients ON ai_projects.client_id = ai_clients.client_id ORDER BY project_id DESC");
  while($row = mysqli_fetch_assoc($result)){
    $status = $row['status'];
    $class = $status=='Open' ? 'open' : ($status=='In Progress' ? 'progress' : 'completed');
  ?>
    <div class="card">
      <h3><?php echo $row['title']; ?></h3>
      <p>👤 Client: <?php echo $row['client_name'] ? $row['client_name'] : 'Unknown'; ?></p>
      <p><?php echo $row['description']; ?></p>
      <div class="budget">Budget: $<?php echo number_format($row['budget'],2); ?></div>
      <span class="badge <?php echo $class; ?>">● <?php echo $status; ?></span>
    <button onclick="window.location.href='proposal.php?project_id=<?php echo $row['project_id']; ?>'" style="background:#007bff; color:#fff; padding:8px 18px; border:none; border-radius:8px; cursor:pointer; margin-top:10px; font-size:14px;">Apply Now</button>
    <div style="margin-top:10px; display:flex; gap:8px;">
  <a href="edit_project.php?id=<?php echo $row['project_id']; ?>" style="background:#f59e0b; color:white; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:13px;">✏️ Edit</a>
  <a href="projects.php?delete=<?php echo $row['project_id']; ?>" onclick="return confirm('Delete this project?')" style="background:#ef4444; color:white; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:13px;">🗑️ Delete</a>
</div>
   </div>
  <?php } ?>
  </div>
</div>
</body>
</html>
