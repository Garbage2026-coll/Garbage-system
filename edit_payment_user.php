<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){
    header("Location: user_payments.php");
    exit();
}

$id = $_GET['id'];

$error = "";
$success = "";

/* FETCH PAYMENT */

$stmt = $conn->prepare("
    SELECT *
    FROM add_payment_user
    WHERE id=?
    AND user_id=?
");

$stmt->bind_param("ii",$id,$user_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: user_payments.php");
    exit();
}

$payment = $result->fetch_assoc();

/* UPDATE PAYMENT */

if(isset($_POST['update'])){

    $house_number   = trim($_POST['house_number']);
    $owner_name     = trim($_POST['owner_name']);
    $neighborhood   = trim($_POST['neighborhood']);
    $payment_method = trim($_POST['payment_method']);
    $phone          = trim($_POST['phone']);
    $status         = trim($_POST['status']);
    $payment_date   = trim($_POST['payment_date']);

    /* amount readonly */
    $amount = $payment['amount'];

    if(
        $house_number == "" ||
        $owner_name == "" ||
        $neighborhood == "" ||
        $payment_date == ""
    ){

        $error = "All fields are required!";

    }else{

        $update = $conn->prepare("
            UPDATE add_payment_user
            SET
                house_number=?,
                owner_name=?,
                neighborhood=?,
                amount=?,
                payment_method=?,
                phone=?,
                status=?,
                payment_date=?
            WHERE id=?
            AND user_id=?
        ");

        $update->bind_param(
            "sssdssssii",
            $house_number,
            $owner_name,
            $neighborhood,
            $amount,
            $payment_method,
            $phone,
            $status,
            $payment_date,
            $id,
            $user_id
        );

        if($update->execute()){

            $success = "Payment Updated Successfully!";

            $stmt = $conn->prepare("
                SELECT *
                FROM add_payment_user
                WHERE id=?
                AND user_id=?
            ");

            $stmt->bind_param("ii",$id,$user_id);
            $stmt->execute();

            $result = $stmt->get_result();
            $payment = $result->fetch_assoc();

        }else{

            $error = "Update Failed!";
        }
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
    font-family:Segoe UI;
}

body{
    background:#f4f6f9;
}

/* SIDEBAR */

.sidebar{
    width:230px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:white;
    border-right:1px solid #eee;
}

.logo{
    padding:22px;
    text-align:center;
    font-size:32px;
    font-weight:bold;
    color:#dc2626;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:13px 18px;
    margin:8px 12px;
    border-radius:10px;
    text-decoration:none;
    color:#333;
    font-size:15px;
    transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#dc2626;
    color:white;
}

/* MAIN */

.main{
    margin-left:230px;
    padding:25px;
    display:flex;
    justify-content:center;
}

.content{
    width:100%;
    max-width:520px;
}

/* CARD */

.card-box{
    background:white;
    border-radius:16px;
    padding:22px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.card-box h2{
    margin-bottom:20px;
    font-size:24px;
    font-weight:bold;
    color:#dc2626;
}

/* FORM */

.form-control,
.form-select{
    border-radius:8px;
    padding:10px;
    font-size:14px;
    height:48px;
}

label{
    font-weight:600;
    margin-bottom:5px;
    font-size:14px;
}

/* BUTTONS */

.btn-update{
    background:#f59e0b;
    color:white;
    padding:11px;
    border:none;
    border-radius:8px;
    width:100%;
    font-size:15px;
    font-weight:bold;
    transition:0.3s;
}

.btn-update:hover{
    background:#d97706;
}

.btn-back{
    background:#374151;
    color:white;
    padding:11px;
    border:none;
    border-radius:8px;
    width:100%;
    font-size:15px;
    font-weight:bold;
    text-decoration:none;
    display:inline-block;
    text-align:center;
    margin-top:10px;
    transition:0.3s;
}

.btn-back:hover{
    background:#111827;
    color:white;
}

/* READONLY */

.readonly{
    background:#f1f5f9 !important;
    cursor:not-allowed;
}

/* ALERT */

.alert{
    border-radius:10px;
}

/* MOBILE */

@media(max-width:768px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
        padding:15px;
    }

    .content{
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
</div>

<a href="user_dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="user_payments.php" class="active">
<i class="fa fa-money-bill"></i>
Payments
</a>

<a href="add_payment_user.php">
<i class="fa fa-plus-circle"></i>
Add Payment
</a>

<a href="user_receipts.php">
<i class="fa fa-file-invoice"></i>
Receipts
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="content">

<div class="card-box">

<h2>
<i class="fa fa-edit"></i>
 Edit Payment
</h2>

<?php if($error){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<?php if($success){ ?>

<div class="alert alert-success">
<?= $success; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>House Number</label>

<input type="text"
name="house_number"
class="form-control"
value="<?= $payment['house_number']; ?>"
required>

</div>

<div class="mb-3">

<label>Owner Name</label>

<input type="text"
name="owner_name"
class="form-control"
value="<?= $payment['owner_name']; ?>"
required>

</div>

<div class="mb-3">

<label>Neighborhood</label>

<input type="text"
name="neighborhood"
class="form-control"
value="<?= $payment['neighborhood']; ?>"
required>

</div>

<div class="mb-3">

<label>Amount</label>

<input type="number"
class="form-control readonly"
value="<?= $payment['amount']; ?>"
readonly>

</div>

<div class="mb-3">

<label>Payment Method</label>

<select name="payment_method" class="form-select">

<option value="ZAAD"
<?= $payment['payment_method']=="ZAAD" ? "selected" : ""; ?>>
ZAAD
</option>

<option value="EVC PLUS"
<?= $payment['payment_method']=="EVC PLUS" ? "selected" : ""; ?>>
EVC PLUS
</option>

<option value="CASH"
<?= $payment['payment_method']=="CASH" ? "selected" : ""; ?>>
CASH
</option>

</select>

</div>

<div class="mb-3">

<label>Phone</label>

<input type="text"
name="phone"
class="form-control"
value="<?= $payment['phone']; ?>">

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-select">

<option value="Pending"
<?= $payment['status']=="Pending" ? "selected" : ""; ?>>
Pending
</option>

<option value="Paid"
<?= $payment['status']=="Paid" ? "selected" : ""; ?>>
Paid
</option>

<option value="Rejected"
<?= $payment['status']=="Rejected" ? "selected" : ""; ?>>
Rejected
</option>

</select>

</div>

<div class="mb-4">

<label>Payment Date</label>

<input type="date"
name="payment_date"
class="form-control"
value="<?= $payment['payment_date']; ?>"
required>

</div>

<button type="submit"
name="update"
class="btn-update">

<i class="fa fa-save"></i>
 Update Payment

</button>

<a href="user_payments.php"
class="btn-back">

<i class="fa fa-arrow-left"></i>
 Back

</a>

</form>

</div>

</div>

</div>

</body>
</html>