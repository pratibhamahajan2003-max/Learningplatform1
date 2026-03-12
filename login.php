<?php
session_start();
include("config.php");

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM users WHERE email='$email' AND password='$password'";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$_SESSION['email']=$email;
header("Location:dashboard.php");
}
else
{
echo "Invalid Login";
}

}
?>

<form method="post">

Email<br>
<input type="email" name="email"><br>

Password<br>
<input type="password" name="password"><br>

<button name="login">Login</button>

</form>