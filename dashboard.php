<?php
session_start();
include("config.php");

$email=$_SESSION['email'];

$query="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$query);
$user=mysqli_fetch_assoc($result);
?>

<h2>Welcome <?php echo $user['name']; ?></h2>

<a href="courses.php">View Courses</a><br>
<a href="recommend.php">Recommended Courses</a><br>
<a href="logout.php">Logout</a>