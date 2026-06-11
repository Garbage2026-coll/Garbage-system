<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// SAVE USER
if(isset($_POST['save'])){

    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $password     = trim($_POST['password']);

    if(
        empty($house_number) ||
        empty($owner_name) ||
        empty($password)
    ){

        $error = "All fields are required!";

    } else {

        // CHECK DUPLICATE HOUSE NUMBER
        $check = $conn->prepare("
        SELECT id
        FROM users
        WHERE house_number=?
        ");

        $check->bind_param("s",$house_number);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){

            $error = "House number already exists!";

        } else {

            $stmt = $conn->prepare("
            INSERT INTO users
            (
                house_number,
                owner_name,
                password,
                created_at
            )
            VALUES
            (
                ?, ?, ?, NOW()
            )
            ");

            $stmt->bind_param(
                "sss",
                $house_number,
                $owner_name,
                $password
            );

            if($stmt->execute()){

                $success = "User added successfully!";

            } else {

                $error = "Database error!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Add User</title>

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
    z-index:1000;
}

.logo{
    text-align:center;
    padding:20px;
    font-size:24px;
    font-weight:bold;
    color:#dc3545;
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
    font-size:15px;
}

.sidebar a:hover,
.sidebar a.active{
    background:#dc3545;
    color:white;
}

/* MAIN */

.main-content{
    margin-left:250px;
    padding:25px;
}

/* CARD */

.card-box{
    max-width:600px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* TITLE */

.page-title{
    margin-bottom:20px;
}

.page-title h3{
    font-size:24px;
    font-weight:600;
    margin:0;
}

/* FORM */

.form-control{
    border-radius:10px;
    padding:10px;
}

.btn{
    border-radius:10px;
    padding:10px;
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

    .card-box{
        width:100%;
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

<a href="admin_dashboard.php">
<i class="bi bi-speedometer2"></i>
 Dashboard
</a>

<a href="view_users.php" class="active">
<i class="bi bi-people"></i>
 Users
</a>

<a href="view_houses.php">
<i class="bi bi-house"></i>
 Houses
</a>

<a href="view_staff.php">
<i class="bi bi-person-badge"></i>
 Staff
</a>

<a href="view_vehicles.php">
<i class="bi bi-truck"></i>
 Vehicles
</a>

<a href="view_payments.php">
<i class="bi bi-cash-stack"></i>
 Payments
</a>

<a href="view_complaints.php">
<i class="bi bi-chat-left-text"></i>
 Complaints
</a>

<a href="view_schedule.php">
<i class="bi bi-calendar-week"></i>
 Schedule
</a>

<a href="view_reports.php">
<i class="bi bi-bar-chart"></i>
 Reports
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
 Logout
</a>

</div>

<!-- MAIN CONTENT -->

<div class="main-content">

<div class="card-box">

<div class="page-title">

<h3>
<i class="bi bi-person-plus-fill"></i>
 Add User
</h3>

</div>

<?php if($success){ ?>

<div class="alert alert-success">

<?= $success ?>

</div>

<?php } ?>

<?php if($error){ ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
House Number
</label>

<input type="text"
name="house_number"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Owner Name
</label>

<input type="text"
name="owner_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<input type="text"
name="password"
class="form-control"
required>

</div>

<button type="submit"
name="save"
class="btn btn-success w-100">

<i class="bi bi-check-circle"></i>
 Save User

</button>

<a href="view_users.php"
class="btn btn-dark w-100 mt-2">

<i class="bi bi-arrow-left"></i>
 Back

</a>

</form>

</div>

</div>

</body>
</html>