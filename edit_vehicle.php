<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

/* GET VEHICLE ID */

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_vehicles.php");
    exit();
}

$id = intval($_GET['id']);

/* FETCH VEHICLE */

$stmt = $conn->prepare("SELECT * FROM vehicles WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: view_vehicles.php");
    exit();
}

$vehicle = $result->fetch_assoc();

$stmt->close();

/* UPDATE */

if(isset($_POST['update'])){

    $vehicle_name   = trim($_POST['vehicle_name']);
    $vehicle_number = trim($_POST['vehicle_number']);
    $capacity       = intval($_POST['capacity']);

    if(
        empty($vehicle_name) ||
        empty($vehicle_number) ||
        $capacity <= 0
    ){

        $error = "All fields are required!";

    }else{

        $stmt = $conn->prepare("
        UPDATE vehicles
        SET vehicle_name=?,
            vehicle_number=?,
            capacity=?
        WHERE id=?
        ");

        $stmt->bind_param(
            "ssii",
            $vehicle_name,
            $vehicle_number,
            $capacity,
            $id
        );

        if($stmt->execute()){

            $success = "Vehicle updated successfully!";

            $vehicle['vehicle_name']   = $vehicle_name;
            $vehicle['vehicle_number'] = $vehicle_number;
            $vehicle['capacity']       = $capacity;

        }else{

            $error = "Database error!";

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Vehicle</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
    width:260px;
    height:100vh;
    background:#fff;
    position:fixed;
    left:0;
    top:0;
    overflow-y:auto;
    border-right:1px solid #eee;
}

.logo{
    padding:25px;
    font-size:48px;
    font-weight:bold;
    color:#ff1e1e;
    line-height:1;
}

.logo span{
    display:block;
    font-size:18px;
    color:#666;
    margin-top:8px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:15px;
    padding:16px 20px;
    margin:10px 15px;
    border-radius:14px;
    text-decoration:none;
    color:#222;
    font-size:18px;
    transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#ff0000,#ff3d3d);
    color:white;
}

/* MAIN */

.main{
    margin-left:260px;
    padding:40px;
}

/* CARD */

.edit-card{
    background:white;
    border-radius:22px;
    padding:35px;
    box-shadow:0 2px 15px rgba(0,0,0,0.06);
    max-width:700px;
}

.edit-title{
    font-size:38px;
    font-weight:bold;
    margin-bottom:25px;
    color:#111827;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control{
    height:55px;
    border-radius:14px;
    font-size:17px;
}

.btn-save{
    background:linear-gradient(90deg,#f59e0b,#fbbf24);
    border:none;
    height:55px;
    border-radius:14px;
    font-size:18px;
    font-weight:bold;
    color:white;
}

.btn-save:hover{
    background:linear-gradient(90deg,#d97706,#f59e0b);
    color:white;
}

.btn-back{
    background:#6b7280;
    border:none;
    height:55px;
    border-radius:14px;
    font-size:18px;
    font-weight:bold;
    color:white;
    width:100%;
    margin-top:15px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
}

.btn-back:hover{
    background:#4b5563;
    color:white;
}

.alert{
    border-radius:14px;
}

/* MOBILE */

@media(max-width:900px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    .edit-card{
        max-width:100%;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
GMS
<span>Admin Panel</span>
</div>

<a href="admin_dashboard.php">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="view_users.php">
<i class="fa fa-users"></i> Users
</a>

<a href="view_houses.php">
<i class="fa fa-house"></i> Houses
</a>

<a href="view_staff.php">
<i class="fa fa-user-tie"></i> Staff
</a>

<a href="view_vehicles.php" class="active">
<i class="fa fa-truck"></i> Vehicles
</a>

<a href="view_payments.php">
<i class="fa fa-money-bill"></i> Payments
</a>

<a href="view_collections.php">
<i class="fa fa-coins"></i> Collections
</a>

<a href="view_complaints.php">
<i class="fa fa-comment"></i> Complaints
</a>

<a href="view_schedule.php">
<i class="fa fa-calendar"></i> Schedule
</a>

<a href="view_reports.php">
<i class="fa fa-chart-column"></i> Reports
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i> Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="edit-card">

<h2 class="edit-title">
<i class="fa fa-pen"></i>
Edit Vehicle
</h2>

<?php if($success){ ?>

<div class="alert alert-success">
<?= $success; ?>
</div>

<?php } ?>

<?php if($error){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-4">

<label class="form-label">
Vehicle Name
</label>

<input type="text"
name="vehicle_name"
class="form-control"
required
value="<?= htmlspecialchars($vehicle['vehicle_name']); ?>">

</div>

<div class="mb-4">

<label class="form-label">
Vehicle Number
</label>

<input type="text"
name="vehicle_number"
class="form-control"
required
value="<?= htmlspecialchars($vehicle['vehicle_number']); ?>">

</div>

<div class="mb-4">

<label class="form-label">
Capacity (KG)
</label>

<input type="number"
name="capacity"
class="form-control"
required
value="<?= htmlspecialchars($vehicle['capacity']); ?>">

</div>

<button type="submit"
name="update"
class="btn btn-save w-100">

<i class="fa fa-save"></i>
Update Vehicle

</button>

<a href="view_vehicles.php"
class="btn-back">

<i class="fa fa-arrow-left"></i>
Back

</a>

</form>

</div>

</div>

</body>
</html>