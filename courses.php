<?php
include("config.php");

$query = "SELECT * FROM courses";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result))
{
    echo "<h3>".$row['title']."</h3>";
    echo "<p>".$row['description']."</p>";
    echo "<hr>";
}
?>