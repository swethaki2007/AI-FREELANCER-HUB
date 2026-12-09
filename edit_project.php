<?php
include 'config.php';
$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ai_projects WHERE project_id=$id"));
if(isset($_POST['update'])){
  $title = $_POST['title']; $desc = $_POST['description'];
  $budget = $_POST['budget']; $status = $_POST['status'];
  mysqli_query($conn, "UPDATE ai_projects SET title='$title', description='$desc', budget='$budget', status='$status' WHERE project_id=$id");
  header("Location: projects.php"); exit();
}
?>
<!DOCTYPE html><html><head><title>Edit Project</title>
<style>
body{background:#0f172a; color:white; font-family:Arial; display:flex; justify-content:center; padding:40px;}
.card{background:#1e293b; padding:30px; border-radius:15px; width:400px;}
input,textarea,select{width:100%; padding:10px; margin:8px 0 15px; border-radius:8px; border:none; background:#334155; color:white; box-sizing:border-box;}
button{background:#6366f1; color:white; border:none; padding:12px; width:100%; border-radius:8px; cursor:pointer; font-weight:bold;}
a{color:#94a3b8; text-decoration:none; display:block; text-align:center; margin-top:15px;}
</style></head><body>
<div class="card">
<h2>✏️ Edit Project</h2>
<form method="POST">
Title<input type="text" name="title" value="<?php echo $row['title']; ?>">
Description<textarea name="description"><?php echo $row['description']; ?></textarea>
Budget<input type="number" name="budget" value="<?php echo $row['budget']; ?>">
Status<select name="status">
<option <?php if($row['status']=='Open') echo 'selected'; ?>>Open</option>
<option <?php if($row['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
<option <?php if($row['status']=='Completed') echo 'selected'; ?>>Completed</option>
</select>
<button type="submit" name="update">Update Project</button>
</form>
<a href="projects.php">← Back to Projects</a>
</div></body></html>