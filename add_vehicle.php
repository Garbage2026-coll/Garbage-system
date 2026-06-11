<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$error = "";

if(isset($_POST['save'])){

    $vehicle_name   = trim($_POST['vehicle_name']);
    $vehicle_number = trim($_POST['vehicle_number']);
    $capacity       = trim($_POST['capacity']);

    if(empty($vehicle_name) || empty($vehicle_number) || empty($capacity)){

        $error = "All fields are required!";

    }else{

        $stmt = $conn->prepare("
        INSERT INTO vehicles(
        vehicle_name,
        vehicle_number,
        capacity
        ) VALUES(?,?,?)
        ");

        $stmt->bind_param(
        "sss",
        $vehicle_name,
        $vehicle_number,
        $capacity
        );

        if($stmt->execute()){

            // SAVE MARKUU DHACO
            // VIEW_VEHICLES AYUU TOOS UGU CELINAYAA

            header("Location: view_vehicles.php?success=1");
            exit();

        }else{

            $error = "Something went wrong!";

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Vehicle</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

/* MAIN CONTENT */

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

/* FORM */

.form-control{
    height:45px;
    border-radius:10px;
}

.btn{
    border-radius:10px;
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

<a href="view_users.php">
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

<a href="view_vehicles.php" class="active">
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

<h3 class="mb-4">
<i class="bi bi-plus-circle"></i>
 Add Vehicle
</h3>

<?php if($error){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Vehicle Name
</label>

<input type="text"
name="vehicle_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Vehicle Number
</label>

<input type="text"
name="vehicle_number"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Capacity
</label>

<input type="text"
name="capacity"
class="form-control"
required>

</div>

<button type="submit"
name="save"
class="btn btn-danger">

<i class="bi bi-check-circle"></i>
 Save Vehicle

</button>

<a href="view_vehicles.php"
class="btn btn-dark">

Back

</a>

</form>

</div>

</div>

</body>
</html>