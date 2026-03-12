<?php
include("config.php");

if(isset($_POST['register']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$interest=$_POST['interest'];

$sql="INSERT INTO users(name,email,password,interest)
VALUES('$name','$email','$password','$interest')";

mysqli_query($conn,$sql);
echo "Registration Successful";
}
?>

<form method="post">

Name<br>
<input type="text" name="name"><br>

Email<br>
<input type="email" name="email"><br>

Password<br>
<input type="password" name="password"><br>

Interest<br>
<input type="text" name="interest"><br>

<button name="register">Register</button>

</form>