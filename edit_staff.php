<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

/* GET STAFF ID */

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_staff.php");
    exit();
}

$id = intval($_GET['id']);

/* FETCH STAFF */

$stmt = $conn->prepare("
SELECT *
FROM staff
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: view_staff.php");
    exit();
}

$staff = $result->fetch_assoc();
$stmt->close();

/* FETCH INVOICE */

$stmt2 = $conn->prepare("
SELECT *
FROM staff_invoices
WHERE staff_id=? AND description='Monthly Salary'
LIMIT 1
");

$stmt2->bind_param("i",$id);
$stmt2->execute();

$invoice_result = $stmt2->get_result();
$invoice = $invoice_result->fetch_assoc();

$stmt2->close();

/* UPDATE */

if(isset($_POST['update'])){

    $name   = trim($_POST['name']);
    $phone  = trim($_POST['phone']);
    $role   = trim($_POST['role']);
    $salary = floatval($_POST['salary']);
    $status = $_POST['status'];

    if(empty($name) || empty($role) || $salary <= 0){

        $error = "Name, Role and Salary are required!";

    }else{

        /* UPDATE STAFF */

        $update = $conn->prepare("
        UPDATE staff
        SET
        name=?,
        phone=?,
        role=?,
        salary=?
        WHERE id=?
        ");

        $update->bind_param(
            "sssdi",
            $name,
            $phone,
            $role,
            $salary,
            $id
        );

        $update->execute();
        $update->close();

        /* UPDATE INVOICE */

        if($invoice){

            $invoice_update = $conn->prepare("
            UPDATE staff_invoices
            SET
            amount=?,
            status=?
            WHERE id=?
            ");

            $invoice_update->bind_param(
                "dsi",
                $salary,
                $status,
                $invoice['id']
            );

            $invoice_update->execute();
            $invoice_update->close();

        }

        $success = "Staff updated successfully!";

        /* REFRESH */

        $staff['name']   = $name;
        $staff['phone']  = $phone;
        $staff['role']   = $role;
        $staff['salary'] = $salary;

        if($invoice){
            $invoice['amount'] = $salary;
            $invoice['status'] = $status;
        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Staff</title>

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
    background:#f5f6fa;
    font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:#fff;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #eee;
}

.logo{
    padding:25px;
    font-size:42px;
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
    gap:14px;
    padding:15px 20px;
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

/* TOPBAR */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.topbar h1{
    font-size:42px;
    font-weight:bold;
}

.admin-box{
    display:flex;
    align-items:center;
    gap:20px;
}

.admin-box i{
    font-size:22px;
}

.admin-profile{
    display:flex;
    align-items:center;
    gap:10px;
}

.admin-profile img{
    width:45px;
    height:45px;
    border-radius:50%;
}

/* CARD */

.form-card{
    background:white;
    border-radius:20px;
    padding:35px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    max-width:750px;
}

.form-card h3{
    font-size:32px;
    font-weight:bold;
    margin-bottom:25px;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control,
.form-select{
    height:52px;
    border-radius:12px;
    font-size:16px;
}

.btn-update{
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    border:none;
    color:white;
    height:52px;
    border-radius:12px;
    font-size:18px;
    font-weight:bold;
    transition:0.3s;
}

.btn-update:hover{
    opacity:0.9;
    color:white;
}

.btn-back{
    height:52px;
    border-radius:12px;
    font-size:17px;
    font-weight:bold;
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

    .topbar{
        flex-direction:column;
        gap:15px;
        align-items:flex-start;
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

<a href="view_staff.php" class="active">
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

<!-- TOPBAR -->

<div class="topbar">

<h1>Edit Staff</h1>

<div class="admin-box">

<i class="fa fa-bell"></i>

<i class="fa fa-gear"></i>

<div class="admin-profile">

<img src="images/admin.png" alt="admin">

<span>Admin</span>

</div>

</div>

</div>

<!-- FORM -->

<div class="form-card">

<h3>Update Staff Information</h3>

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

<div class="mb-3">

<label class="form-label">
Staff Name
</label>

<input type="text"
name="name"
class="form-control"
required
value="<?= htmlspecialchars($staff['name']); ?>">

</div>

<div class="mb-3">

<label class="form-label">
Phone
</label>

<input type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($staff['phone']); ?>">

</div>

<div class="mb-3">

<label class="form-label">
Role
</label>

<input type="text"
name="role"
class="form-control"
required
value="<?= htmlspecialchars($staff['role']); ?>">

</div>

<div class="mb-3">

<label class="form-label">
Salary
</label>

<input type="number"
step="0.01"
name="salary"
class="form-control"
required
value="<?= htmlspecialchars($staff['salary']); ?>">

</div>

<?php if($invoice){ ?>

<div class="mb-4">

<label class="form-label">
Invoice Status
</label>

<select name="status"
class="form-select"
required>

<option value="Pending"
<?= ($invoice['status']=="Pending") ? "selected" : ""; ?>>

Pending

</option>

<option value="Paid"
<?= ($invoice['status']=="Paid") ? "selected" : ""; ?>>

Paid

</option>

</select>

</div>

<?php } ?>

<button type="submit"
name="update"
class="btn btn-update w-100">

Update Staff

</button>

<a href="view_staff.php"
class="btn btn-secondary btn-back w-100 mt-3">

Back

</a>

</form>

</div>

</div>

</body>
</html>