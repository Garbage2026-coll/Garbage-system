<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error   = "";

/*
====================================
TABLE:
user_schedules
====================================
id
district
collection_day
shift
vehicle_name
created_at
====================================
*/

// CHECK ID
if(!isset($_GET['id'])){
    header("Location: view_schedule.php");
    exit();
}

$id = intval($_GET['id']);

// FETCH CURRENT SCHEDULE
$stmt = $conn->prepare("
    SELECT *
    FROM user_schedules
    WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: view_schedule.php");
    exit();
}

$schedule = $result->fetch_assoc();

$stmt->close();


// UPDATE
if(isset($_POST['save'])){

    $district       = trim($_POST['district']);
    $collection_day = trim($_POST['collection_day']);
    $shift          = trim($_POST['shift']);
    $vehicle_name   = trim($_POST['vehicle_name']);

    if(
        empty($district) ||
        empty($collection_day) ||
        empty($shift) ||
        empty($vehicle_name)
    ){

        $error = "All fields are required!";

    }else{

        $stmt = $conn->prepare("
            UPDATE user_schedules
            SET
            district=?,
            collection_day=?,
            shift=?,
            vehicle_name=?
            WHERE id=?
        ");

        $stmt->bind_param(
            "ssssi",
            $district,
            $collection_day,
            $shift,
            $vehicle_name,
            $id
        );

        if($stmt->execute()){

            $success = "Schedule Updated Successfully!";

            // REFRESH
            $schedule['district']       = $district;
            $schedule['collection_day'] = $collection_day;
            $schedule['shift']          = $shift;
            $schedule['vehicle_name']   = $vehicle_name;

        }else{

            $error = "Database Error!";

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

<title>Edit Schedule</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f4f7fc;
    font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
    width:240px;
    height:100vh;
    background:white;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #eee;
    padding-top:10px;
}

.logo{
    padding:20px;
    font-size:38px;
    font-weight:bold;
    color:#ff1e1e;
    line-height:1;
}

.logo span{
    display:block;
    font-size:17px;
    color:#777;
    margin-top:8px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 20px;
    margin:8px 12px;
    border-radius:14px;
    text-decoration:none;
    color:#333;
    transition:0.3s;
    font-size:17px;
}

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#ff1e1e,#ff4d4d);
    color:white;
}

/* MAIN */

.main{
    margin-left:240px;
    padding:35px;
}

/* CARD */

.card-box{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    max-width:650px;
    margin:auto;
}

.title{
    text-align:center;
    margin-bottom:25px;
    font-weight:bold;
    font-size:30px;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control,
.form-select{
    height:50px;
    border-radius:12px;
}

.btn-success{
    height:50px;
    border-radius:12px;
    font-size:17px;
    font-weight:bold;
    background:#16a34a;
    border:none;
}

.btn-success:hover{
    background:#15803d;
}

.btn-dark{
    height:50px;
    border-radius:12px;
    font-size:17px;
    font-weight:bold;
}

/* MOBILE */

@media(max-width:991px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
        padding:20px;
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

<a href="view_vehicles.php">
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

<a href="view_schedule.php" class="active">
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

<div class="card-box">

<h3 class="title">

<i class="fa fa-pen-to-square"></i>
 Edit Schedule

</h3>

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

<!-- DISTRICT -->

<div class="mb-3">

<label class="form-label">
District
</label>

<select name="district"
class="form-select"
required>

<option value="Ahmed Dhagax"
<?= ($schedule['district']=="Ahmed Dhagax") ? "selected" : "" ?>>
Ahmed Dhagax
</option>

<option value="Gacan Libaax"
<?= ($schedule['district']=="Gacan Libaax") ? "selected" : "" ?>>
Gacan Libaax
</option>

<option value="26 June"
<?= ($schedule['district']=="26 June") ? "selected" : "" ?>>
26 June
</option>

<option value="Maxamed Mooge"
<?= ($schedule['district']=="Maxamed Mooge") ? "selected" : "" ?>>
Maxamed Mooge
</option>

<option value="Ibraahim Koodbuur"
<?= ($schedule['district']=="Ibraahim Koodbuur") ? "selected" : "" ?>>
Ibraahim Koodbuur
</option>

<option value="Maxamuud Haybe"
<?= ($schedule['district']=="Maxamuud Haybe") ? "selected" : "" ?>>
Maxamuud Haybe
</option>

<option value="MHIC"
<?= ($schedule['district']=="MHIC") ? "selected" : "" ?>>
MHIC
</option>

<option value="Arabsiiyo"
<?= ($schedule['district']=="Arabsiiyo") ? "selected" : "" ?>>
Arabsiiyo
</option>

</select>

</div>

<!-- DAY -->

<div class="mb-3">

<label class="form-label">
Collection Day
</label>

<select name="collection_day"
class="form-select"
required>

<option value="Saturday"
<?= ($schedule['collection_day']=="Saturday") ? "selected" : "" ?>>
Saturday
</option>

<option value="Sunday"
<?= ($schedule['collection_day']=="Sunday") ? "selected" : "" ?>>
Sunday
</option>

<option value="Monday"
<?= ($schedule['collection_day']=="Monday") ? "selected" : "" ?>>
Monday
</option>

<option value="Tuesday"
<?= ($schedule['collection_day']=="Tuesday") ? "selected" : "" ?>>
Tuesday
</option>

<option value="Wednesday"
<?= ($schedule['collection_day']=="Wednesday") ? "selected" : "" ?>>
Wednesday
</option>

<option value="Thursday"
<?= ($schedule['collection_day']=="Thursday") ? "selected" : "" ?>>
Thursday
</option>

<option value="Friday"
<?= ($schedule['collection_day']=="Friday") ? "selected" : "" ?>>
Friday
</option>

</select>

</div>

<!-- SHIFT -->

<div class="mb-3">

<label class="form-label">
Shift
</label>

<select name="shift"
class="form-select"
required>

<option value="Morning"
<?= ($schedule['shift']=="Morning") ? "selected" : "" ?>>
Morning
</option>

<option value="Afternoon"
<?= ($schedule['shift']=="Afternoon") ? "selected" : "" ?>>
Afternoon
</option>

<option value="Night"
<?= ($schedule['shift']=="Night") ? "selected" : "" ?>>
Night
</option>

</select>

</div>

<!-- VEHICLE -->

<div class="mb-3">

<label class="form-label">
Vehicle Name
</label>

<input type="text"
name="vehicle_name"
class="form-control"
value="<?= htmlspecialchars($schedule['vehicle_name']); ?>"
required>

</div>

<button type="submit"
name="save"
class="btn btn-warning w-100">

<i class="fa fa-save"></i>
 Update Schedule

</button>

<a href="view_schedule.php"
class="btn btn-dark w-100 mt-3">

<i class="fa fa-arrow-left"></i>
 Back

</a>

</form>

</div>

</div>

</body>
</html>