<?php include 'config.php'; ?>
<?php

if(isset($_POST['add_job'])){
    $client_id = $_POST['client_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $budget = $_POST['budget'];
    $status = $_POST['status'];
    mysqli_query($conn, "INSERT INTO ai_projects (client_id, title, description, budget, status) VALUES ('$client_id', '$title', '$description', '$budget', '$status')");
    echo "<script>alert('Job Added Successfully!'); window.location='my-jobs.php';</script>";
}

$users = mysqli_query($conn, "SELECT * FROM ai_users");

$result = mysqli_query($conn, "SELECT ai_projects.*, ai_users.name as client_name FROM ai_projects JOIN ai_users ON ai_projects.client_id = ai_users.user_id ORDER BY project_id DESC");
$count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>My Jobs</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#dbeafe;margin:0;padding:20px}
.container{max-width:800px;margin:0 auto}
.back{color:#2563eb;text-decoration:none;font-weight:600}
.header{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:white;padding:25px;border-radius:16px;margin-bottom:15px}
.header h1{margin:0;font-size:28px}
.header p{margin:5px 0;opacity:0.9}
.job{background:white;padding:20px;border-radius:16px;margin-bottom:15px;display:flex;justify-content:space-between;align-items:center}
.job h3{margin:0;color:#000}
.job p{margin:5px 0;color:#000;font-size:14px}
.badge{padding:6px 12px;border-radius:20px;font-size:12px;font-weight:bold;white-space:nowrap}
.completed{background:#dcfce7;color:#166534}
.progress{background:#fef9c3;color:#854d0e}
.open{background:#dbeafe;color:#1e40af}
input,select,textarea{width:100%;padding:10px;margin-bottom:10px;border-radius:8px;border:1px solid #ddd;box-sizing:border-box}
button{background:#2563eb;color:white;border:none;padding:12px 20px;border-radius:8px;cursor:pointer;font-weight:600;width:100%}
</style>
</head>
<body>
<div class="container">
<a class="back" href="dashboard.php">← Back to Dashboard</a>
<div class="header">
<h1>💼 My Jobs</h1>
<p>Total Jobs: <?php echo $count; ?></p>
</div>

<div class="job" style="display:block;">
<h3>Add New Job</h3><br>
<form method="POST">
<label>Client:</label>
<select name="client_id" required>
<option value="">-- Select Client --</option>
<?php while($u = mysqli_fetch_assoc($users)){ ?>
<option value="<?php echo $u['user_id']; ?>"><?php echo $u['name']; ?></option>
<?php } ?>
</select>
<input type="text" name="title" placeholder="Job Title - Ex: Logo Design" required>
<textarea name="description" placeholder="Job Description..." required></textarea>
<input type="number" name="budget" placeholder="Budget - Ex: 250" required>
<select name="status" required>
<option value="Open">Open</option>
<option value="In Progress">In Progress</option>
<option value="Completed">Completed</option>
</select>
<button type="submit" name="add_job">Add Job</button>
</form>
</div>

<?php while($row = mysqli_fetch_assoc($result)){ 
$badge = 'open'; if($row['status']=='Completed') $badge='completed'; if($row['status']=='In Progress') $badge='progress';
?>
<div class="job">
<div>
<h3><?php echo $row['title']; ?></h3>
<p>Client: <?php echo $row['client_name']; ?> • Budget: $<?php echo $row['budget']; ?></p>
<p style="color:#666;"><?php echo $row['description']; ?></p>
</div>
<span class="badge <?php echo $badge; ?>"><?php echo $row['status']; ?></span>
</div>
<?php } ?>

</div>
</body>
</html>