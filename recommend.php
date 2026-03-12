<?php
session_start();
include("config.php");

$email=$_SESSION['email'];

$user_query="SELECT * FROM users WHERE email='$email'";
$user_result=mysqli_query($conn,$user_query);
$user=mysqli_fetch_assoc($user_result);

$interest=$user['interest'];

$query="SELECT * FROM courses WHERE category='$interest'";
$result=mysqli_query($conn,$query);

echo "<h2>Recommended Courses</h2>";

while($row=mysqli_fetch_assoc($result))
{
echo "<h3>".$row['title']."</h3>";
echo "<p>".$row['description']."</p>";
}
?>