<?php
$conn = mysqli_connect("localhost","root","","learning_platform");

if(!$conn){
    die("Connection Failed".mysqli_connect_error());
}
?>