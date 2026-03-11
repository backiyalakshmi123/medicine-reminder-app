<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
header("Location: login.php");
}

$count=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM medicines"));
?>

<html>
<head>
<link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

<div class="sidebar">

<h2>💊 MedReminder</h2>

<a href="dashboard.php">Dashboard</a>
<a href="add_medicine.php">Add Medicine</a>
<a href="view_medicine.php">View Medicines</a>
<a href="calendar.php">Calendar</a>
<a href="reports.php">Reports</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>Dashboard</h1>

<div class="cards">

<div class="card">
Total Medicines
<h2><?php echo $count; ?></h2>
</div>

<div class="card">
Reminders Today
<h2>3</h2>
</div>

<div class="card">
Taken
<h2>5</h2>
</div>

<div class="card">
Missed
<h2>1</h2>
</div>

</div>

<canvas id="chart"></canvas>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/charts.js"></script>

</body>
</html>
