<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_review'])) {
    $freelancer_id = $_POST['freelancer_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO ai_reviews (freelancer_id, client_id, rating, comment) VALUES ('$freelancer_id', '1', '$rating', '$comment')";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Review Added Successfully!'); window.location='reviews.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$reviews = mysqli_query($conn, "SELECT * FROM ai_reviews ORDER BY review_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Reviews - AI Freelance Hub</title>
<style>
body{font-family:Arial; background:#C7D8FF; margin:0; padding:20px;}
.container{max-width:800px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px #ddd;}
.card{background:#f9f9f9; padding:15px; margin:10px 0; border-left:4px solid #6C63FF; border-radius:5px;}
input,select,textarea{width:100%; padding:10px; margin:5px 0; border:1px solid #ddd; border-radius:5px; box-sizing:border-box;}
button{background:#6C63FF; color:white; padding:12px 20px; border:none; border-radius:5px; cursor:pointer; font-size:16px; width:100%;}
button:hover{background:#5750d3;}
a{color:#6C63FF; text-decoration:none;}
</style>
</head>
<body>
<div class="container">
<a href="dashboard.php">← Back to Dashboard</a>
<h2>⭐ Reviews</h2>

<h3>Add New Review</h3>
<form method="POST">
<label>Select Freelancer</label>
<select name="freelancer_id" required>
<option value="">-- Select Freelancer --</option>
<option value="1">Freelancer 1</option>
<option value="2">Freelancer 2</option>
<option value="3">Freelancer 3</option>
<option value="4">Freelancer 4</option>
<option value="5">Freelancer 5</option>
<option value="6">Freelancer 6</option>
<option value="7">Freelancer 7</option>
<option value="8">Freelancer 8</option>
<option value="9">Freelancer 9</option>
<option value="10">Freelancer 10</option>
</select>

<label>Rating</label>
<select name="rating" required>
<option value="5">⭐⭐⭐⭐⭐ - 5 Excellent</option>
<option value="4">⭐⭐⭐⭐ - 4 Good</option>
<option value="3">⭐⭐⭐ - 3 Average</option>
<option value="2">⭐⭐ - 2 Poor</option>
<option value="1">⭐ - 1 Bad</option>
</select>

<label>Your Comment</label>
<textarea name="comment" placeholder="Write your review here..." rows="3" required></textarea>
<button type="submit" name="add_review">Submit Review</button>
</form>

<hr>
<h3>All Reviews</h3>
<?php if(mysqli_num_rows($reviews) > 0){ while($r = mysqli_fetch_assoc($reviews)){ ?>
<div class="card">
<b>Freelancer ID: <?php echo $r['freelancer_id']; ?></b> - <?php echo str_repeat("⭐", $r['rating']); ?><br>
<p><?php echo $r['comment']; ?></p>
<small>Review ID: <?php echo $r['review_id']; ?></small>
</div>
<?php } } else { echo "<p>No reviews yet.</p>"; } ?>
</div>
</body>
</html>