<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Garbage Collection System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: Arial, sans-serif;
    background: url('assets/garbage-bg.jpg') no-repeat center center fixed;
    background-size: cover;
}
.overlay {
    background-color: rgba(0,0,0,0.6);
    position: absolute;
    top: 0; left:0;
    width: 100%; height: 100%;
}
.hero {
    height: 100vh;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    text-align: center;
    position: relative;
    z-index: 2;
}
.hero h1 {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 20px;
}
.hero p {
    font-size: 1.3rem;
    margin-bottom: 30px;
}
.hero .btn {
    padding: 10px 30px;
    font-size: 1.2rem;
}
</style>
</head>
<body>
<div class="overlay"></div>

<div class="hero">
    <h1>Welcome to Tawfiq Garbage Collection System</h1>
    <p>Manage neighborhoods, payments, staff, vehicles and schedules easily.</p>
    <?php if(isset($_SESSION['admin'])){ ?>
        <a href="admin/dashboard.php" class="btn btn-success">Go to Dashboard</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    <?php } else { ?>
        <a href="login.php" class="btn btn-primary">Admin Login</a>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>