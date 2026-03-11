<?php
include "db.php";

if(isset($_POST['register'])){

$user=$_POST['username'];
$pass=$_POST['password'];

mysqli_query($conn,"INSERT INTO users(username,password)
VALUES('$user','$pass')");

echo "Registration Successful. <a href='login.php'>Login</a>";

}
?>

<html>

<head>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2>Create Account</h2>

<form method="POST">

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button name="register">Register</button>

</form>

</body>

</html>
