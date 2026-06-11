<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){
    die("Receipt ID Missing");
}

$id = intval($_GET['id']);

/* FETCH PAYMENT */

$stmt = $conn->prepare("
SELECT *
FROM add_payment_user
WHERE id=? AND user_id=?
LIMIT 1
");

$stmt->bind_param("ii",$id,$user_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Receipt Not Found!");
}

$pay = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>User Receipt</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

/* BASE */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI;
}

body{
    background:#f5f6fa;
}

/* SIDEBAR */

.sidebar{
    width:240px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:white;
    border-right:1px solid #eee;
}

.sidebar .logo{
    padding:25px;
    font-size:30px;
    font-weight:bold;
    color:#dc2626;
    text-align:center;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:14px 20px;
    margin:8px 12px;
    border-radius:10px;
    text-decoration:none;
    color:#444;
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
    margin-left:240px;
    padding:30px;
    display:flex;
    justify-content:center;
    align-items:flex-start;
}

/* RECEIPT */

.receipt-box{
    width:100%;
    max-width:500px;
    background:white;
    border-radius:18px;
    padding:30px;
    box-shadow:0 4px 15px rgba(0,0,0,0.06);
    border-top:6px solid #dc2626;
}

.receipt-header{
    text-align:center;
    margin-bottom:25px;
}

.receipt-header h2{
    color:#dc2626;
    font-size:32px;
    font-weight:bold;
    margin-bottom:5px;
}

.receipt-header p{
    color:#666;
    font-size:14px;
}

/* INFO */

.receipt-info{
    margin-top:20px;
}

.info-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid #eee;
    gap:15px;
}

.info-title{
    font-weight:600;
    color:#444;
}

.info-value{
    color:#111;
    font-weight:500;
    text-align:right;
    word-break:break-word;
}

/* STATUS */

.badge-status{
    padding:7px 14px;
    border-radius:8px;
    font-size:12px;
    font-weight:bold;
}

.paid{
    background:#dcfce7;
    color:#16a34a;
}

.pending{
    background:#fff3cd;
    color:#856404;
}

.rejected{
    background:#f8d7da;
    color:#842029;
}

/* BUTTONS */

.receipt-actions{
    margin-top:25px;
    display:flex;
    gap:12px;
}

.btn-custom{
    flex:1;
    height:50px;
    border:none;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    text-decoration:none;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    transition:0.3s;
}

.btn-print{
    background:#dc2626;
    color:white;
}

.btn-print:hover{
    background:#b91c1c;
    color:white;
}

.btn-back{
    background:#e5e7eb;
    color:#111;
}

.btn-back:hover{
    background:#d1d5db;
    color:#111;
}

/* PRINT */

@media print{

.sidebar,
.receipt-actions{
    display:none;
}

.main{
    margin:0;
    padding:0;
}

.receipt-box{
    box-shadow:none;
    border:none;
    max-width:100%;
}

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

.receipt-box{
    padding:20px;
}

.info-row{
    flex-direction:column;
    align-items:flex-start;
}

.info-value{
    text-align:left;
}

.receipt-actions{
    flex-direction:column;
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

<div class="receipt-box">

<div class="receipt-header">

<h2>
<i class="fa fa-receipt"></i>
GMS RECEIPT
</h2>

<p>Garbage Management System</p>

</div>

<div class="receipt-info">

<div class="info-row">

<div class="info-title">
Receipt ID
</div>

<div class="info-value">
#<?= $pay['id']; ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
House Number
</div>

<div class="info-value">
<?= htmlspecialchars($pay['house_number']); ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Owner Name
</div>

<div class="info-value">
<?= htmlspecialchars($pay['owner_name']); ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Neighborhood
</div>

<div class="info-value">
<?= htmlspecialchars($pay['neighborhood']); ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Amount
</div>

<div class="info-value">
$<?= number_format($pay['amount'],2); ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Payment Method
</div>

<div class="info-value">
<?= htmlspecialchars($pay['payment_method']); ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Phone
</div>

<div class="info-value">
<?= htmlspecialchars($pay['phone']); ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Transaction ID
</div>

<div class="info-value">
<?= htmlspecialchars($pay['transaction_id']); ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Status
</div>

<div class="info-value">

<?php if($pay['status']=="Paid"){ ?>

<span class="badge-status paid">
Paid
</span>

<?php } elseif($pay['status']=="Rejected"){ ?>

<span class="badge-status rejected">
Rejected
</span>

<?php } else { ?>

<span class="badge-status pending">
Pending
</span>

<?php } ?>

</div>

</div>

<div class="info-row">

<div class="info-title">
Payment Date
</div>

<div class="info-value">
<?= $pay['payment_date']; ?>
</div>

</div>

<div class="info-row">

<div class="info-title">
Created At
</div>

<div class="info-value">
<?= date("Y-m-d",strtotime($pay['created_at'])); ?>
</div>

</div>

</div>

<div class="receipt-actions">

<button
onclick="window.print()"
class="btn-custom btn-print">

<i class="fa fa-print"></i>
Print Receipt

</button>

<a href="user_payments.php"
class="btn-custom btn-back">

<i class="fa fa-arrow-left"></i>
Back

</a>

</div>

</div>

</div>

</body>
</html>