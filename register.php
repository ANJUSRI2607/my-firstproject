<?php
include "config/db.php";

if(isset($_POST['submit']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$course=$_POST['course'];
$password=$_POST['password'];

$sql="INSERT INTO students(name,email,phone,course,password)
VALUES('$name','$email','$phone','$course','$password')";

mysqli_query($conn,$sql);

echo "Registration Successful";

}
?>

<!DOCTYPE html>
<html>

<head>
<script src="js/script.js"></script>
</head>

<body>

<h2>Student Registration</h2>

<form name="regForm" method="post" onsubmit="return validateForm()">

Name:<br>
<input type="text" name="name"><br>

Email:<br>
<input type="email" name="email"><br>

Phone:<br>
<input type="text" name="phone"><br>

Course:<br>
<input type="text" name="course"><br>

Password:<br>
<input type="password" name="password"><br><br>

<input type="submit" name="submit" value="Register">

</form>

</body>
</html>