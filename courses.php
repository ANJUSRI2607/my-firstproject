<?php
include "config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Courses</title>
</head>

<body>

<h2>Available Courses</h2>

<?php

$sql="SELECT * FROM courses";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{
echo "<h3>".$row['course_name']."</h3>";
echo "<p>Duration: ".$row['duration']."</p>";
echo "<p>".$row['description']."</p>";
}

?>

</body>
</html>