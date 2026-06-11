<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

/* CHECK PAYMENT ID */

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_payments.php");
    exit();
}

$payment_id = intval($_GET['id']);

/* FETCH PAYMENT */

$stmt = $conn->prepare("
SELECT *
FROM payments
WHERE id=?
");

$stmt->bind_param("i",$payment_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: view_payments.php");
    exit();
}

$payment = $result->fetch_assoc();

$stmt->close();

/* UPDATE PAYMENT */

if(isset($_POST['update'])){

    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $amount       = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];
    $status       = $_POST['status'];

    if(
        empty($house_number) ||
        empty($owner_name) ||
        empty($amount) ||
        empty($payment_date) ||
        empty($status)
    ){

        $error = "All fields are required!";

    }else{

        $stmt = $conn->prepare("
        UPDATE payments
        SET
        house_number=?,
        owner_name=?,
        amount=?,
        payment_date=?,
        status=?
        WHERE id=?
        ");

        $stmt->bind_param(
            "ssdssi",
            $house_number,
            $owner_name,
            $amount,
            $payment_date,
            $status,
            $payment_id
        );

        if($stmt->execute()){

            $success = "Payment updated successfully!";

            $payment['house_number'] = $house_number;
            $payment['owner_name']   = $owner_name;
            $payment['amount']       = $amount;
            $payment['payment_date'] = $payment_date;
            $payment['status']       = $status;

        }else{

            $error = "Error updating payment!";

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

<title>Edit Payment</title>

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

.form-control,
.form-select{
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



<a href="view_houses.php">
<i class="fa fa-house"></i> Houses
</a>

<a href="view_staff.php">
<i class="fa fa-user-tie"></i> Staff
</a>

<a href="view_vehicles.php">
<i class="fa fa-truck"></i> Vehicles
</a>

<a href="view_payments.php" class="active">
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
Edit Payment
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
House Number
</label>

<input type="text"
name="house_number"
class="form-control"
required
value="<?= htmlspecialchars($payment['house_number']); ?>">

</div>

<div class="mb-4">

<label class="form-label">
Owner Name
</label>

<input type="text"
name="owner_name"
class="form-control"
required
value="<?= htmlspecialchars($payment['owner_name']); ?>">

</div>

<div class="mb-4">

<label class="form-label">
Amount
</label>

<input type="number"
step="0.01"
name="amount"
class="form-control"
required
value="<?= $payment['amount']; ?>">

</div>

<div class="mb-4">

<label class="form-label">
Payment Date
</label>

<input type="date"
name="payment_date"
class="form-control"
required
value="<?= $payment['payment_date']; ?>">

</div>

<div class="mb-4">

<label class="form-label">
Status
</label>

<select name="status"
class="form-select"
required>

<option value="Pending"
<?= $payment['status']=="Pending" ? "selected" : ""; ?>>
Pending
</option>

<option value="Paid"
<?= $payment['status']=="Paid" ? "selected" : ""; ?>>
Paid
</option>

</select>

</div>

<button type="submit"
name="update"
class="btn btn-save danger">

<i class="fa fa-save"></i>
Update Payment

</button>

<a href="view_payments.php"
class="btn btn-back">

<i class="fa fa-arrow-left"></i>
Back

</a>

</form>

</div>

</div>

</body>
</html>