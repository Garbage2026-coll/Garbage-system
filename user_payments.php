<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH PAYMENTS */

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

<title>My Payments</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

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
    overflow-y:auto;
}

.sidebar .logo{
    padding:25px;
    font-size:32px;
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
    border-radius:12px;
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
    padding:25px;
}

.content{
    width:100%;
}

/* TOP BAR */

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:15px;
}

.top-bar h2{
    font-size:30px;
    font-weight:bold;
    color:#111827;
}

/* CARD */

.card-box{
    background:white;
    border-radius:18px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* TABLE */

.table{
    width:100% !important;
}

.table thead th{
    background:#111827 !important;
    color:white !important;
    text-align:center;
    padding:14px 10px !important;
    border:none !important;
    white-space:nowrap;
}

.table tbody td{
    text-align:center;
    vertical-align:middle;
    padding:14px 10px !important;
    white-space:nowrap;
}

/* DATATABLE */

.dataTables_wrapper{
    width:100%;
}

.dataTables_filter{
    margin-bottom:15px;
}

.dataTables_filter input{
    border:1px solid #ddd !important;
    border-radius:10px !important;
    padding:6px 12px !important;
}

.dataTables_length{
    margin-bottom:15px;
}

/* BADGES */

.badge-status{
    padding:7px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    display:inline-block;
}

/* STATUS COLORS */

.paid{
    background:#dcfce7;
    color:#166534;
}

.pending{
    background:#fef3c7;
    color:#92400e;
}

.rejected{
    background:#fee2e2;
    color:#991b1b;
}

/* ACTION BUTTONS */

.actions{
    display:flex;
    justify-content:center;
    gap:8px;
}

.btn-icon{
    width:38px;
    height:38px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    color:white;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.btn-icon:hover{
    opacity:0.9;
    color:white;
}

.edit{
    background:#2563eb;
}

.receipt{
    background:#16a34a;
}

.delete{
    background:#dc2626;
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

    .top-bar{
        flex-direction:column;
        align-items:flex-start;
    }

    .top-bar h2{
        font-size:24px;
    }

    .card-box{
        padding:15px;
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

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="content">

<!-- TOP BAR -->

<div class="top-bar">

<h2>
<i class="fa fa-money-bill-wave"></i>
My Payments
</h2>

<a href="add_payment_user.php"
class="btn btn-success">

<i class="fa fa-plus"></i>
Add Payment

</a>

</div>

<!-- CARD -->

<div class="card-box">

<div class="table-responsive">

<table id="paymentsTable"
class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>
<th>House</th>
<th>Owner</th>
<th>Neighborhood</th>
<th>Amount</th>
<th>Method</th>
<th>Phone</th>
<th>Status</th>
<th>Payment Date</th>
<th>Created</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php if($payments && $payments->num_rows > 0){ ?>

<?php while($row = $payments->fetch_assoc()){ ?>

<tr>

<td>
#<?= $row['id']; ?>
</td>

<td>
<?= htmlspecialchars($row['house_number']); ?>
</td>

<td>
<?= htmlspecialchars($row['owner_name']); ?>
</td>

<td>
<?= htmlspecialchars($row['neighborhood']); ?>
</td>

<td>
$<?= number_format($row['amount'],2); ?>
</td>

<td>
<?= htmlspecialchars($row['payment_method']); ?>
</td>

<td>
<?= htmlspecialchars($row['phone']); ?>
</td>

<td>

<?php if($row['status']=="Paid"){ ?>

<span class="badge-status paid">
Paid
</span>

<?php } elseif($row['status']=="Rejected"){ ?>

<span class="badge-status rejected">
Rejected
</span>

<?php } else { ?>

<span class="badge-status pending">
Pending
</span>

<?php } ?>

</td>

<td>
<?= htmlspecialchars($row['payment_date']); ?>
</td>

<td>
<?= date("Y-m-d",strtotime($row['created_at'])); ?>
</td>

<td>

<div class="actions">

<a href="edit_payment_user.php?id=<?= $row['id']; ?>"
class="btn-icon edit"
title="Edit">

<i class="fa fa-pen"></i>

</a>

<a href="user_receipt.php?id=<?= $row['id']; ?>"
class="btn-icon receipt"
title="Receipt">

<i class="fa fa-file-invoice"></i>

</a>

<a href="delete_payment.php?id=<?= $row['id']; ?>"
class="btn-icon delete"
title="Delete"
onclick="return confirm('Delete this payment?')">

<i class="fa fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>

<td colspan="11">
No payments found
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<!-- JS -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>

$(document).ready(function(){

    $('#paymentsTable').DataTable({

        pageLength:5,
        lengthMenu:[5,10,25,50],
        responsive:true,
        autoWidth:false,
        ordering:true,
        searching:true,

        language:{
            search:"",
            searchPlaceholder:"Search payment..."
        }

    });

});

</script>

</body>
</html>