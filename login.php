<?php
include "config/db.php";

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM students WHERE email='$email' AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
header("Location:dashboard.php");
}
else
{
echo "Invalid Login";
}

}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Student Login</h2>

<form method="post">

Email:<br>
<input type="email" name="email"><br>

Password:<br>
<input type="password" name="password"><br><br>

<input type="submit" name="login" value="Login">

</form>

</body>
</html>