<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

$user = $_POST['username'];
$pass = $_POST['password'];

$q = mysqli_query($conn,"SELECT * FROM users WHERE username='$user' AND password='$pass'");

if(mysqli_num_rows($q) > 0){

$_SESSION['user']=$user;

header("Location: dashboard.php");
exit();

}else{

echo "Invalid Username or Password";

}

}
?>


<html>

<head>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2>Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>

<p>
New User? <a href="register.php">Register Here</a>
</p>

</body>

</html>
