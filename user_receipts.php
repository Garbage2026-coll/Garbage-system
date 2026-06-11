<?php

session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* GET USER PAYMENTS */
$stmt = $conn->prepare("
    SELECT *
    FROM add_payment_user
    WHERE user_id=?
    ORDER BY id DESC
");

$stmt->bind_param("i",$user_id);
$stmt->execute();

$payments = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Receipts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f4f6f9;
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
    border-right:1px solid #eee;
    padding-top:20px;
}

.sidebar h2{
    text-align:center;
    color:red;
    font-size:40px;
    margin-bottom:30px;
    font-weight:bold;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:14px 20px;
    margin:10px 15px;
    text-decoration:none;
    color:#333;
    border-radius:10px;
    transition:0.3s;
    font-size:17px;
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
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.topbar h1{
    font-size:40px;
    font-weight:bold;
}

.card-box{
    background:white;
    padding:20px;
    border-radius:18px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.table thead{
    background:red;
    color:white;
}

.table th{
    padding:14px !important;
}

.table td{
    padding:14px !important;
    vertical-align:middle;
}

.badge-approved{
    background:#198754;
    color:white;
    padding:7px 14px;
    border-radius:8px;
}

.badge-pending{
    background:#ffc107;
    color:black;
    padding:7px 14px;
    border-radius:8px;
}

.badge-rejected{
    background:#dc3545;
    color:white;
    padding:7px 14px;
    border-radius:8px;
}

.btn-print{
    background:#198754;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
}

.btn-print:hover{
    background:#157347;
    color:white;
}

@media(max-width:900px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
    }

    table{
        display:block;
        overflow-x:auto;
    }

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

<a href="user_receipts.php" class="active">
<i class="fa fa-file-invoice"></i>
Receipts
</a>


<a href="user_notifications.php">
<i class="bi bi-bell"></i>
Notifications
</a>


<a href="user_complaints.php">
<i class="fa fa-comment"></i>
Complaints
</a>


<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="topbar">

<h1>My Receipts</h1>

</div>

<div class="card-box">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>
<th>House</th>
<th>Owner</th>
<th>Amount</th>
<th>Method</th>
<th>Status</th>
<th>Date</th>
<th>Receipt</th>

</tr>

</thead>

<tbody>

<?php if($payments && $payments->num_rows > 0){ ?>

<?php while($row = $payments->fetch_assoc()){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['house_number']); ?></td>

<td><?= htmlspecialchars($row['owner_name']); ?></td>

<td>$<?= number_format($row['amount'],2); ?></td>

<td><?= htmlspecialchars($row['payment_method']); ?></td>

<td>

<?php if($row['status']=="Approved"){ ?>

<span class="badge-approved">
Approved
</span>

<?php }elseif($row['status']=="Rejected"){ ?>

<span class="badge-rejected">
Rejected
</span>

<?php }else{ ?>

<span class="badge-pending">
Pending
</span>

<?php } ?>

</td>

<td>
<?= date("Y-m-d",strtotime($row['created_at'])); ?>
</td>

<td>

<a href="user_receipt.php?id=<?= $row['id']; ?>"
class="btn-print">

<i class="fa fa-print"></i>
Print

</a>

</td>

</tr>

<?php } ?>

<?php }else{ ?>

<tr>

<td colspan="8" class="text-center">
No Receipts Found
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>