<?php
session_start();
require_once("db.php");

// USER LOGIN CHECK
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/*
========================================
FETCH USER
========================================
*/

$stmt = $conn->prepare("
    SELECT *
    FROM users
    WHERE id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>User Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f5f6fa;
    font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
    width:250px;
    height:100vh;
    background:white;
    position:fixed;
    top:0;
    left:0;
    border-right:1px solid #ddd;
    overflow-y:auto;
}

.logo{
    text-align:center;
    padding:20px;
    font-size:24px;
    font-weight:bold;
    color:#198754;
    border-bottom:1px solid #eee;
}

.sidebar a{
    display:block;
    padding:13px 20px;
    color:#333;
    text-decoration:none;
    margin:5px 10px;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#198754;
    color:white;
}

/* MAIN */

.main-content{
    margin-left:250px;
    padding:25px;
}

/* PROFILE CARD */

.profile-card{
    background:white;
    border-radius:15px;
    padding:30px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    max-width:700px;
    margin:auto;
}

.profile-top{
    text-align:center;
    margin-bottom:30px;
}

.profile-icon{
    width:100px;
    height:100px;
    background:#198754;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:45px;
    margin:auto;
    margin-bottom:15px;
}

.info-box{
    background:#f8f9fa;
    border-radius:10px;
    padding:15px;
    margin-bottom:15px;
}

.info-title{
    font-size:13px;
    color:#777;
    margin-bottom:5px;
}

.info-value{
    font-size:17px;
    font-weight:600;
}

/* RESPONSIVE */

@media(max-width:768px){

    .sidebar{
        width:220px;
    }

    .main-content{
        margin-left:220px;
        padding:15px;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
<i class="bi bi-trash"></i> GMS
</div>

<a href="user_dashboard.php">
<i class="bi bi-speedometer2"></i>
 Dashboard
</a>

<a href="user_profile.php" class="active">
<i class="bi bi-person-circle"></i>
 My Profile
</a>

<a href="user_payments.php">
<i class="bi bi-cash-stack"></i>
 My Payments
</a>

<a href="user_schedule.php">
<i class="bi bi-calendar-week"></i>
 Schedule
</a>

<a href="user_complaints.php">
<i class="bi bi-chat-left-text"></i>
 Complaints
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
 Logout
</a>

</div>

<!-- MAIN CONTENT -->

<div class="main-content">

<div class="profile-card">

<!-- PROFILE TOP -->

<div class="profile-top">

<div class="profile-icon">
<i class="bi bi-person-fill"></i>
</div>

<h3>
<?= htmlspecialchars($user['owner_name']); ?>
</h3>

<p class="text-muted">
House Owner
</p>

</div>

<!-- INFO -->

<div class="info-box">

<div class="info-title">
House Number
</div>

<div class="info-value">
<?= htmlspecialchars($user['house_number']); ?>
</div>

</div>

<div class="info-box">

<div class="info-title">
Owner Name
</div>

<div class="info-value">
<?= htmlspecialchars($user['owner_name']); ?>
</div>

</div>

<div class="info-box">

<div class="info-title">
Password
</div>

<div class="info-value">
<?= htmlspecialchars($user['password']); ?>
</div>

</div>

<div class="info-box">

<div class="info-title">
Account Created
</div>

<div class="info-value">
<?= $user['created_at']; ?>
</div>

</div>

</div>

</div>

</body>
</html>