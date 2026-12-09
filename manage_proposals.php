<?php
include 'config.php';
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $status = $_GET['action'] == 'accept' ? 'Accepted' : 'Rejected';
    $conn->query("UPDATE ai_proposals SET status='$status' WHERE proposal_id=$id");
    header("Location: manage_proposals.php");
    exit();
}
$result = $conn->query("SELECT * FROM ai_proposals ORDER BY proposal_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Proposals</title>
<style>
body{font-family:Arial;background:#C7D8FF;margin:0;padding:20px}
.container{max-width:1000px;margin:auto;background:white;padding:25px;border-radius:15px;box-shadow:0 5px 20px rgba(0,0,0,0.1)}
h2{color:#2c3e50;margin-top:0}
.back{display:inline-block;background:#2c3e50;color:white;padding:8px 15px;border-radius:8px;text-decoration:none;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th{background:#4a6cf7;color:white;padding:12px;text-align:left}
td{padding:12px;border-bottom:1px solid #eee}
tr:hover{background:#f8f9ff}
.btn-accept{background:#22c55e;color:white;padding:7px 14px;border-radius:20px;text-decoration:none;font-weight:bold}
.btn-reject{background:#ef4444;color:white;padding:7px 14px;border-radius:20px;text-decoration:none;font-weight:bold}
.badge-pending{background:#fef3c7;color:#92400e;padding:5px 12px;border-radius:20px;font-weight:bold}
.badge-accepted{background:#dcfce7;color:#166534;padding:5px 12px;border-radius:20px;font-weight:bold}
.badge-rejected{background:#fee2e2;color:#991b1b;padding:5px 12px;border-radius:20px;font-weight:bold}
.price{font-weight:bold;color:#4a6cf7}
</style>
</head>
<body>
<div class="container">
<h2>📋 Manage Proposals - For Client</h2>
<a class="back" href="projects.php">← Back to Projects</a>
<table>
<tr><th>Project ID</th><th>Freelancer ID</th><th>Price</th><th>Message</th><th>Status</th><th>Action</th></tr>
<?php while($row = $result->fetch_assoc()){ 
$badge = $row['status']=='Pending' ? 'badge-pending' : ($row['status']=='Accepted' ? 'badge-accepted' : 'badge-rejected');
?>
<tr>
<td>#<?php echo $row['project_id']; ?></td>
<td>👤 <?php echo $row['freelancer_id']; ?></td>
<td class="price">Rs. <?php echo $row['bid_amount']; ?></td>
<td><?php echo $row['cover_letter']; ?></td>
<td><span class="<?php echo $badge; ?>"><?php echo $row['status']; ?></span></td>
<td>
<?php if($row['status']=='Pending'){ ?>
<a class="btn-accept" href="?action=accept&id=<?php echo $row['proposal_id']; ?>">✓ Accept</a>
<a class="btn-reject" href="?action=reject&id=<?php echo $row['proposal_id']; ?>">✕ Reject</a>
<?php } else { echo "-"; } ?>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>