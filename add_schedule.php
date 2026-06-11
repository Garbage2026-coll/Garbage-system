<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error   = "";

/* DISTRICTS */

$districts = [

    "Ahmed Dhagax",
    "Gacan Libaax",
    "26 June",
    "Mohamed Mooge",
    "Ibrahim Koodbuur",
    "Maxamuud Haybe",
    "MHIC",
    "Arabsiiyo"

];

/* FETCH VEHICLES */

$vehicles = $conn->query("
SELECT *
FROM vehicles
ORDER BY vehicle_name ASC
");

/* SAVE SCHEDULE */

if(isset($_POST['add_schedule'])){

    $district       = trim($_POST['district']);
    $neighborhood   = trim($_POST['neighborhood']);
    $vehicle_id     = intval($_POST['vehicle_id']);
    $collection_day = trim($_POST['collection_day']);
    $shift          = trim($_POST['shift']);

    if(
        empty($district) ||
        empty($neighborhood) ||
        empty($vehicle_id) ||
        empty($collection_day) ||
        empty($shift)
    ){

        $error = "All fields are required!";

    } else {

        /* GET VEHICLE */

        $stmtVehicle = $conn->prepare("
        SELECT vehicle_name
        FROM vehicles
        WHERE id=?
        ");

        $stmtVehicle->bind_param("i",$vehicle_id);

        $stmtVehicle->execute();

        $vehicleResult = $stmtVehicle->get_result();

        $vehicle = $vehicleResult->fetch_assoc();

        $vehicle_name = $vehicle['vehicle_name'];

        $stmtVehicle->close();

        /* INSERT */

        $stmt = $conn->prepare("
        INSERT INTO user_schedules
        (
            district,
            neighborhood,
            collection_day,
            shift,
            vehicle_name,
            created_at
        )
        VALUES
        (?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "sssss",
            $district,
            $neighborhood,
            $collection_day,
            $shift,
            $vehicle_name
        );

        if($stmt->execute()){

            $success = "Schedule added successfully!";

        } else {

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

<title>Add Schedule</title>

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

.schedule-card{
    background:white;
    border-radius:22px;
    padding:35px;
    max-width:750px;
    box-shadow:0 2px 15px rgba(0,0,0,0.06);
}

.schedule-title{
    font-size:38px;
    font-weight:bold;
    margin-bottom:25px;
    color:#111827;
}

/* FORM */

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control,
.form-select{
    height:55px;
    border-radius:14px;
    font-size:17px;
}

.btn-save{
    background:linear-gradient(90deg,#16a34a,#22c55e);
    border:none;
    height:55px;
    border-radius:14px;
    font-size:18px;
    font-weight:bold;
    color:white;
    width:100%;
}

.btn-save:hover{
    opacity:0.9;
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

    .schedule-card{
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

<div class="schedule-card">

<h2 class="schedule-title">

<i class="fa fa-calendar-plus"></i>
Add Garbage Schedule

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

<!-- DISTRICT -->

<div class="mb-4">

<label class="form-label">
District
</label>

<select
name="district"
class="form-select"
required>

<option value="">
Select District
</option>

<?php foreach($districts as $d){ ?>

<option value="<?= $d; ?>">

<?= $d; ?>

</option>

<?php } ?>

</select>

</div>

<!-- NEIGHBORHOOD -->

<div class="mb-4">

<label class="form-label">
Neighborhood / Xaafad
</label>

<input
type="text"
name="neighborhood"
class="form-control"
placeholder="Enter neighborhood example: Qudhacdheer"
required>

</div>

<!-- VEHICLE -->

<div class="mb-4">

<label class="form-label">
Vehicle
</label>

<select
name="vehicle_id"
class="form-select"
required>

<option value="">
Select Vehicle
</option>

<?php while($v = $vehicles->fetch_assoc()){ ?>

<option value="<?= $v['id']; ?>">

<?= $v['vehicle_name']; ?>
-
<?= $v['vehicle_number']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- DAY -->

<div class="mb-4">

<label class="form-label">
Collection Day
</label>

<select
name="collection_day"
class="form-select"
required>

<option value="Saturday">Saturday</option>
<option value="Sunday">Sunday</option>
<option value="Monday">Monday</option>
<option value="Tuesday">Tuesday</option>
<option value="Wednesday">Wednesday</option>
<option value="Thursday">Thursday</option>
<option value="Friday">Friday</option>

</select>

</div>

<!-- SHIFT -->

<div class="mb-4">

<label class="form-label">
Shift
</label>

<select
name="shift"
class="form-select"
required>

<option value="Morning">
Morning
</option>

<option value="Afternoon">
Afternoon
</option>

<option value="Night">
Night
</option>

</select>

</div>

<button
type="submit"
name="add_schedule"
class="btn btn-danger">

<i class="fa fa-save"></i>
Save Schedule

</button>

<a href="view_schedule.php"
class="btn btn-back">

<i class="fa fa-arrow-left"></i>
Back

</a>

</form>

</div>

</div>

</body>
</html>