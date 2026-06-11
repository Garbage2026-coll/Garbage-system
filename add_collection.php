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
========================================
FETCH STAFF
========================================
*/

$staffs = $conn->query("
SELECT *
FROM staff
ORDER BY name ASC
");

/*
========================================
ADD COLLECTION
========================================
*/

if(isset($_POST['save'])){

    $staff_id     = intval($_POST['staff_id']);
    $house_number = strtoupper(trim($_POST['house_number']));
    $owner_name   = trim($_POST['owner_name']);
    $amount       = floatval($_POST['amount']);
    $collected_on = $_POST['collected_on'];
    $status       = trim($_POST['status']);

    if(
        empty($staff_id) ||
        empty($house_number) ||
        empty($owner_name) ||
        empty($amount) ||
        empty($collected_on) ||
        empty($status)
    ){

        $error = "All fields are required!";

    }else{

        $stmt = $conn->prepare("
        INSERT INTO collections
        (
            staff_id,
            house_number,
            owner_name,
            amount,
            collected_on,
            status
        )
        VALUES (?,?,?,?,?,?)
        ");

        $stmt->bind_param(
            "issdss",
            $staff_id,
            $house_number,
            $owner_name,
            $amount,
            $collected_on,
            $status
        );

        if($stmt->execute()){

            $success = "Collection added successfully!";

        }else{

            $error = "Database Error : ".$stmt->error;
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

<title>Add Collection</title>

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
    background:#fff;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #ddd;
    z-index:1000;
}

.logo{
    padding:20px;
    text-align:center;
    border-bottom:1px solid #eee;
}

.logo h2{
    color:#dc3545;
    margin:0;
    font-weight:bold;
}

.logo p{
    color:#666;
    margin:0;
    font-size:14px;
}

.sidebar a{
    display:block;
    text-decoration:none;
    color:#333;
    padding:13px 20px;
    margin:5px 10px;
    border-radius:10px;
    transition:0.3s;
    font-size:15px;
}

.sidebar a:hover,
.sidebar a.active{
    background:#ff4d4d;
    color:#fff;
}

.sidebar i{
    margin-right:10px;
}

/* MAIN CONTENT */

.main-content{
    margin-left:250px;
    padding:25px;
}

/* CARD */

.card-box{
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    max-width:700px;
}

/* FORM */

.form-control,
.form-select{
    height:45px;
    border-radius:10px;
}

.btn{
    border-radius:10px;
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

<h2>GMS</h2>

<p>Admin Panel</p>

</div>

<a href="admin_dashboard.php">
<i class="bi bi-house-fill"></i>
Dashboard
</a>

<a href="view_users.php">
<i class="bi bi-people-fill"></i>
Users
</a>

<a href="view_houses.php">
<i class="bi bi-house-door-fill"></i>
Houses
</a>

<a href="view_staff.php">
<i class="bi bi-person-badge-fill"></i>
Staff
</a>

<a href="view_vehicles.php">
<i class="bi bi-truck-front-fill"></i>
Vehicles
</a>

<a href="view_payments.php">
<i class="bi bi-cash-stack"></i>
Payments
</a>

<a href="view_collections.php" class="active">
<i class="bi bi-stack"></i>
Collections
</a>

<a href="view_complaints.php">
<i class="bi bi-chat-left-text-fill"></i>
Complaints
</a>

<a href="view_schedule.php">
<i class="bi bi-calendar-event-fill"></i>
Schedule
</a>

<a href="view_reports.php">
<i class="bi bi-bar-chart-fill"></i>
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

<i class="bi bi-plus-circle-fill text-success"></i>

Add Collection

</h3>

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
Staff
</label>

<select name="staff_id"
class="form-select"
required>

<option value="">
Select Staff
</option>

<?php while($staff = $staffs->fetch_assoc()){ ?>

<option value="<?= $staff['id']; ?>">

<?= htmlspecialchars($staff['name']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
House Number
</label>

<input type="text"
name="house_number"
class="form-control"
placeholder="Enter house number"
required>

</div>

<div class="mb-3">

<label class="form-label">
Owner Name
</label>

<input type="text"
name="owner_name"
class="form-control"
placeholder="Enter owner name"
required>

</div>

<div class="mb-3">

<label class="form-label">
Amount
</label>

<input type="number"
step="0.01"
name="amount"
class="form-control"
placeholder="Enter amount"
required>

</div>

<div class="mb-3">

<label class="form-label">
Collected Date
</label>

<input type="date"
name="collected_on"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="form-label">
Status
</label>

<select name="status"
class="form-select"
required>

<option value="Completed">
Completed
</option>

<option value="Pending">
Pending
</option>

<option value="Missed">
Missed
</option>

</select>

</div>

<button type="submit"
name="save"
class="btn btn-danger w-100">

<i class="bi bi-check-circle-fill"></i>

Save Collection

</button>

<a href="view_collections.php"
class="btn btn-dark w-100 mt-2">

<i class="bi bi-arrow-left"></i>

Back

</a>

</form>

</div>

</div>

</body>
</html>