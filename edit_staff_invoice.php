<?php
session_start();
require_once("db.php");

// =====================================
// ADMIN CHECK
// =====================================

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error   = "";

// =====================================
// GET ID
// =====================================

if(!isset($_GET['id'])){

    header("Location: view_staff_invoices.php");
    exit();
}

$id = intval($_GET['id']);

// =====================================
// UPDATE FORM
// =====================================

if(isset($_POST['update'])){

    $amount      = floatval($_POST['amount']);
    $description = trim($_POST['description']);
    $status      = trim($_POST['status']);

    if($amount <= 0){

        $error = "Amount must be greater than 0!";

    }else{

        $stmt = $conn->prepare("
            UPDATE staff_invoices
            SET
            amount=?,
            description=?,
            status=?
            WHERE id=?
        ");

        $stmt->bind_param(
            "dssi",
            $amount,
            $description,
            $status,
            $id
        );

        if($stmt->execute()){

            $success = "Invoice updated successfully!";

        }else{

            $error = $stmt->error;
        }

        $stmt->close();
    }
}

// =====================================
// FETCH INVOICE
// =====================================

$stmt = $conn->prepare("
    SELECT
    si.*,
    s.name AS staff_name
    FROM staff_invoices si
    LEFT JOIN staff s
    ON si.staff_id = s.id
    WHERE si.id=?
");

$stmt->bind_param("i",$id);

$stmt->execute();

$result = $stmt->get_result();

$data = $result->fetch_assoc();

if(!$data){

    header("Location: view_staff_invoices.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Staff Invoice</title>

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
    background:#f4f7fc;
    font-family:Segoe UI,sans-serif;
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
    border-right:1px solid #e5e7eb;
    z-index:1000;
}

.logo{
    text-align:center;
    padding:22px;
    font-size:28px;
    font-weight:800;
    color:#dc2626;
    border-bottom:1px solid #eee;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 20px;
    margin:8px 12px;
    border-radius:12px;
    text-decoration:none;
    color:#374151;
    transition:0.3s;
    font-size:15px;
    font-weight:600;
}

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#dc2626,#ef4444);
    color:white;
}

/* MAIN */

.main-content{
    margin-left:250px;
    padding:30px;
}

/* CARD */

.card-box{
    max-width:700px;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

/* TITLE */

.page-title{
    font-size:28px;
    font-weight:800;
    color:#111827;
    margin-bottom:25px;
}

/* FORM */

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control,
.form-select{
    border-radius:12px;
    padding:12px;
    margin-bottom:18px;
    border:1px solid #d1d5db;
}

.form-control:focus,
.form-select:focus{
    box-shadow:none;
    border-color:#dc2626;
}

/* BUTTONS */

.btn{
    border-radius:10px;
    padding:10px 20px;
    font-weight:600;
}

/* ALERT */

.alert{
    border-radius:12px;
    font-weight:600;
}

/* MOBILE */

@media(max-width:768px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main-content{
        margin-left:0;
        padding:20px;
    }

    .card-box{
        max-width:100%;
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

<a href="view_staff_invoices.php" class="active">
<i class="bi bi-receipt"></i>
Staff Invoices
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main-content">

<div class="card-box">

<h3 class="page-title">

<i class="bi bi-pencil-square"></i>
Edit Staff Invoice

</h3>

<!-- SUCCESS -->

<?php if($success){ ?>

<div class="alert alert-success">
<?= $success ?>
</div>

<?php } ?>

<!-- ERROR -->

<?php if($error){ ?>

<div class="alert alert-danger">
<?= $error ?>
</div>

<?php } ?>

<!-- FORM -->

<form method="POST">

<!-- STAFF NAME -->

<label class="form-label">
Staff Name
</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($data['staff_name']) ?>"
readonly>

<!-- AMOUNT -->

<label class="form-label">
Amount
</label>

<input
type="number"
step="0.01"
name="amount"
class="form-control"
value="<?= $data['amount'] ?>"
required>

<!-- DESCRIPTION -->

<label class="form-label">
Description
</label>

<textarea
name="description"
class="form-control"
rows="4"><?= htmlspecialchars($data['description']) ?></textarea>

<!-- STATUS -->

<label class="form-label">
Status
</label>

<select
name="status"
class="form-select"
required>

<option value="Pending"
<?= $data['status']=="Pending" ? "selected" : "" ?>>
Pending
</option>

<option value="Paid"
<?= $data['status']=="Paid" ? "selected" : "" ?>>
Paid
</option>

</select>

<!-- BUTTONS -->

<div class="d-flex gap-2 mt-3">

<button
type="submit"
name="update"
class="btn btn-warning">

<i class="bi bi-check-circle"></i>
Update Invoice

</button>

<a href="view_staff_invoices.php"
class="btn btn-dark">

<i class="bi bi-arrow-left"></i>
Back

</a>

</div>

</form>

</div>

</div>

</body>
</html>