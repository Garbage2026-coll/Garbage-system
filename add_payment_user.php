<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$error   = "";
$success = "";

if(isset($_POST['save'])){

    $house_number   = trim($_POST['house_number']);
    $owner_name     = trim($_POST['owner_name']);
    $neighborhood   = trim($_POST['neighborhood']);
    $amount         = trim($_POST['amount']);
    $payment_method = trim($_POST['payment_method']);
    $phone          = trim($_POST['phone']);
    $status         = trim($_POST['status']);
    $payment_date   = trim($_POST['payment_date']);

    $transaction_id = "TXN".rand(100000,999999);

    /* VALIDATION */

    if(
        empty($house_number) ||
        empty($owner_name) ||
        empty($neighborhood) ||
        empty($amount) ||
        empty($payment_method) ||
        empty($phone) ||
        empty($status) ||
        empty($payment_date)
    ){

        $error = "All fields are required!";

    } else {

        /* INSERT INTO add_payment_user */

        $stmt = $conn->prepare("
            INSERT INTO add_payment_user
            (
                user_id,
                house_number,
                owner_name,
                neighborhood,
                amount,
                payment_method,
                phone,
                transaction_id,
                status,
                payment_date
            )
            VALUES
            (?,?,?,?,?,?,?,?,?,?)
        ");

        $stmt->bind_param(
            "issssdssss",
            $user_id,
            $house_number,
            $owner_name,
            $neighborhood,
            $amount,
            $payment_method,
            $phone,
            $transaction_id,
            $status,
            $payment_date
        );

        if($stmt->execute()){

            /* INSERT INTO user_payments */

            $insertPayment = $conn->prepare("
                INSERT INTO user_payments
                (
                    user_id,
                    house_number,
                    owner_name,
                    amount,
                    payment_date,
                    payment_method,
                    phone,
                    transaction_id,
                    status
                )
                VALUES
                (?,?,?,?,?,?,?,?,?)
            ");

            $insertPayment->bind_param(
                "issdsssss",
                $user_id,
                $house_number,
                $owner_name,
                $amount,
                $payment_date,
                $payment_method,
                $phone,
                $transaction_id,
                $status
            );

            $insertPayment->execute();

            $success = "Payment Added Successfully!";

        } else {

            $error = "Database Error : ".$conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Payment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    margin:0;
    padding:0;
    font-family:Segoe UI;
    background:#f4f6f9;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:#fff;
    position:fixed;
    left:0;
    top:0;
    border-right:1px solid #eee;
    padding-top:20px;
}

.sidebar h2{
    text-align:center;
    color:red;
    font-size:40px;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    padding:14px 20px;
    margin:8px 15px;
    border-radius:10px;
    text-decoration:none;
    color:#333;
    font-size:17px;
    transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:red;
    color:white;
}

/* MAIN */

.main{
    margin-left:260px;
    padding:30px;

    display:flex;
    justify-content:center;
    align-items:flex-start;
}

/* CARD */

.card-box{
    width:100%;
    max-width:700px;
}

.card{
    border:none;
    border-radius:15px;
    background:white;
    padding:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* FORM */

.form-control{
    border-radius:8px;
    padding:11px;
}

label{
    font-weight:600;
    margin-bottom:6px;
}

.btn-danger{
    border-radius:8px;
    padding:12px;
    font-size:17px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>GMS</h2>

<a href="user_dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="user_payments.php">
<i class="fa fa-money-bill"></i>
Payments
</a>
<a href="user_schedule.php">
<i class="fa fa-calendar-days"></i>
Schedule
</a>

<a href="user_notifications.php">
<i class="fa fa-bell"></i>
Notifications
</a>

<a href="user_complaints.php">
<i class="fa fa-comment"></i>
Complaints
</a>

<a href="add_payment_user.php" class="active">
<i class="fa fa-plus-circle"></i>
Add Payment
</a>



<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="card-box">

<div class="card">

<h2 class="text-danger mb-4">
<i class="fa fa-money-check"></i>
Add Payment
</h2>

<!-- ERROR -->

<?php if($error != ""){ ?>

<div class="alert alert-danger">
<?= $error ?>
</div>

<?php } ?>

<!-- SUCCESS -->

<?php if($success != ""){ ?>

<div class="alert alert-success">
<?= $success ?>
</div>

<?php } ?>

<!-- FORM -->

<form method="POST">

<div class="mb-3">

<label>House Number</label>

<input
type="text"
name="house_number"
class="form-control"
placeholder="Enter House Number"
required>

</div>

<div class="mb-3">

<label>Owner Name</label>

<input
type="text"
name="owner_name"
class="form-control"
placeholder="Enter Owner Name"
required>

</div>

<div class="mb-3">

<label>Neighborhood</label>

<input
type="text"
name="neighborhood"
class="form-control"
placeholder="Enter Neighborhood"
required>

</div>

<div class="mb-3">

<label>Amount</label>

<input
type="number"
name="amount"
class="form-control"
placeholder="Enter Amount"
required>

</div>

<div class="mb-3">

<label>Payment Method</label>

<select
name="payment_method"
class="form-control"
required>

<option value="">
Select Method
</option>

<option value="ZAAD">
ZAAD
</option>

<option value="EVC PLUS">
EVC PLUS
</option>

<option value="CASH">
CASH
</option>

</select>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
placeholder="Enter Phone Number"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control"
required>

<option value="">
Select Status
</option>

<option value="Pending">
Pending
</option>

<option value="Paid">
Paid
</option>

<option value="Rejected">
Rejected
</option>

</select>

</div>

<div class="mb-4">

<label>Payment Date</label>

<input
type="date"
name="payment_date"
class="form-control"
required>

</div>

<button
type="submit"
name="save"
class="btn btn-danger w-100">

<i class="fa fa-save"></i>
Save Payment

</button>

</form>

</div>

</div>

</div>

</body>
</html>