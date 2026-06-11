<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$error = "";

if(isset($_POST['save'])){

    $name   = trim($_POST['name']);
    $phone  = trim($_POST['phone']);
    $role   = trim($_POST['role']);
    $salary = floatval($_POST['salary']);

    if(empty($name) || empty($role) || $salary <= 0){

        $error = "Name, Role and Salary are required!";

    } else {

        // INSERT STAFF

        $stmt = $conn->prepare("
        INSERT INTO staff(
        name,
        phone,
        role,
        salary
        ) VALUES(?,?,?,?)
        ");

        $stmt->bind_param(
        "sssd",
        $name,
        $phone,
        $role,
        $salary
        );

        if($stmt->execute()){

            $new_staff_id = $conn->insert_id;

            // AUTO CREATE INVOICE

            $stmt2 = $conn->prepare("
            INSERT INTO staff_invoices(
            staff_id,
            amount,
            description,
            status
            ) VALUES(?,?,?,?)
            ");

            $desc   = "Monthly Salary";
            $status = "Pending";

            $stmt2->bind_param(
            "idss",
            $new_staff_id,
            $salary,
            $desc,
            $status
            );

            $stmt2->execute();
            $stmt2->close();

            // MARKA LA SAVE GAREEYO
            // VIEW_STAFF AYUU TOOS UGU CELINAYAA

            header("Location: view_staff.php?success=added");
            exit();

        } else {

            $error = "Error adding staff!";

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

<title>Add Staff</title>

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
    max-width:650px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* FORM */

.form-control,
.form-select{
    height:50px;
    border-radius:10px;
    margin-bottom:15px;
}

.btn{
    border-radius:10px;
    padding:10px 20px;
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



<a href="view_houses.php">
<i class="bi bi-house"></i>
 Houses
</a>

<a href="view_staff.php" class="active">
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

<h3 class="mb-4">
<i class="bi bi-person-plus-fill"></i>
 Add Staff
</h3>

<?php if($error){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<input type="text"
name="name"
class="form-control"
placeholder="Full Name"
required>

<input type="text"
name="phone"
class="form-control"
placeholder="Phone Number">

<select name="role"
class="form-select"
required>

<option value="">
Select Role
</option>

<option value="Driver">
Driver
</option>

<option value="Collector">
Collector
</option>

<option value="Supervisor">
Supervisor
</option>

<option value="Manager">
Manager
</option>

</select>

<input type="number"
step="0.01"
name="salary"
class="form-control"
placeholder="Salary"
required>

<button type="submit"
name="save"
class="btn btn-danger">

<i class="bi bi-check-circle"></i>
 Save Staff

</button>

<a href="view_staff.php"
class="btn btn-dark">

Back

</a>

</form>

</div>

</div>

</body>
</html>