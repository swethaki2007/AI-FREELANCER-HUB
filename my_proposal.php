<?php include 'config.php'; ?>
<!DOCTYPE html><html><head><title>My Proposals</title>
<style>
body{background:#0f172a; color:white; font-family:Arial; display:flex; justify-content:center; padding:40px;}
.card{background:#1e293b; padding:30px; border-radius:15px; width:450px;}
input{width:100%; padding:12px; margin:10px 0 15px; border-radius:8px; border:none; background:#334155; color:white; box-sizing:border-box;}
button{background:#6366f1; color:white; border:none; padding:12px; width:100%; border-radius:8px; cursor:pointer; font-weight:bold;}
a{color:#94a3b8; text-decoration:none; display:block; text-align:center; margin-top:15px;}
.box{background:#334155; padding:15px; border-radius:10px; margin-top:15px;}
</style></head><body>
<div class="card">
<h2>✨ My Proposals</h2>
<p style="color:#94a3b8;">Check the status of your proposals</p>
<form method="GET">
<b>Your Freelancer ID (1 - 10)</b>
<input type="number" name="fid" placeholder="Ex: 1" value="<?php echo $_GET['fid'] ?? ''; ?>">
<button>🚀 View My Proposals</button>
</form>
<?php
if(isset($_GET['fid'])){
 $fid=$_GET['fid'];
 $res=mysqli_query($conn,"SELECT * FROM ai_proposals WHERE freelancer_id=$fid");
 if(mysqli_num_rows($res)==0) echo "<p>No proposals found!</p>";
 while($r=mysqli_fetch_assoc($res)){
  echo "<div class='box'><b>Project ID: ".$r['project_id']."</b><br>Bid: $".$r['bid_amount']."<br>Status: ".$r['status']."<br>".($r['cover_letter']??'')."</div>";
 }
}
?>
<a href="projects.php">← Back to Projects</a>
</div></body></html>