<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

/* SUCCESS MESSAGE */

$success = "";

if(isset($_GET['success'])){

    if($_GET['success'] == "added"){

        $success = "Payment added successfully!";

    }elseif($_GET['success'] == "deleted"){

        $success = "Payment deleted successfully!";
    }
}

/* FETCH PAYMENTS */

$result = $conn->query("
SELECT *
FROM payments
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>View Payments</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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
    background:white;
    border-radius:22px;
    padding:28px;
    box-shadow:0 5px 18px rgba(0,0,0,0.06);
}

/* TOP BAR */

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
    gap:15px;
}

.top-bar h3{
    margin:0;
    font-size:34px;
    font-weight:800;
    color:#0f172a;
}

.btn-add{
    background:#22c55e;
    color:white;
    padding:13px 22px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
    transition:0.3s;
}

.btn-add:hover{
    background:#16a34a;
    color:white;
}

/* ALERT */

.alert{
    border-radius:14px;
    font-weight:600;
}

/* TABLE */

.table{
    width:100% !important;
    margin-bottom:0;
    border-collapse:separate;
    border-spacing:0;
}

.table thead th{
    background:#0f172a !important;
    color:white !important;
    padding:18px 16px;
    text-align:center;
    border:none !important;
    font-size:15px;
    font-weight:700;
}

.table thead th:first-child{
    border-top-left-radius:12px;
}

.table thead th:last-child{
    border-top-right-radius:12px;
}

.table tbody td{
    padding:18px 16px;
    text-align:center;
    vertical-align:middle;
    font-size:14px;
    border-bottom:1px solid #edf2f7;
}

.table tbody tr:hover{
    background:#f8fafc;
}

/* BADGES */

.badge{
    padding:8px 16px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

/* ACTION BUTTONS */

.action-buttons{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
}

.btn-action{
    width:40px;
    height:40px;
    border:none;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    text-decoration:none;
    transition:0.3s;
    font-size:15px;
}

.btn-edit{
    background:#2563eb;
}

.btn-delete{
    background:#dc2626;
}

.btn-print{
    background:#16a34a;
}

.btn-action:hover{
    transform:scale(1.05);
    color:white;
    opacity:0.95;
}

/* DATATABLE */

.dataTables_wrapper .dataTables_length{
    margin-bottom:18px;
}

.dataTables_wrapper .dataTables_filter{
    margin-bottom:18px;
}

.dataTables_wrapper .dataTables_filter input{
    border:1px solid #d1d5db;
    border-radius:12px;
    padding:9px 14px;
    outline:none;
    margin-left:8px;
}

.dataTables_wrapper .dataTables_length select{
    border:1px solid #d1d5db;
    border-radius:12px;
    padding:6px 12px;
    margin:0 5px;
}

.dataTables_wrapper .dataTables_info{
    padding-top:18px;
    font-size:14px;
}

.dataTables_wrapper .dataTables_paginate{
    padding-top:15px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button{
    border-radius:8px !important;
    margin:0 3px;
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

    .top-bar{
        flex-direction:column;
        align-items:flex-start;
    }

    .table thead{
        display:none;
    }

    .table,
    .table tbody,
    .table tr,
    .table td{
        display:block;
        width:100%;
    }

    .table tr{
        background:white;
        margin-bottom:15px;
        border-radius:15px;
        padding:10px;
        box-shadow:0 2px 10px rgba(0,0,0,0.05);
    }

    .table td{
        text-align:right;
        padding-left:50%;
        position:relative;
        border:none;
    }

    .table td::before{
        content:attr(data-label);
        position:absolute;
        left:15px;
        width:45%;
        font-weight:bold;
        text-align:left;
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

<a href="view_payments.php" class="active">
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

<!-- MAIN -->

<div class="main-content">

<div class="card-box">

<div class="top-bar">

<h3>
<i class="bi bi-cash-coin"></i>
All Payments
</h3>

<a href="add_payment.php" class="btn-add">

<i class="bi bi-plus-circle"></i>
Add Payment

</a>

</div>

<?php if($success){ ?>

<div class="alert alert-success">
<?php echo $success; ?>
</div>

<?php } ?>

<div class="table-responsive">

<table id="paymentTable"
class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>House Number</th>

<th>Owner Name</th>

<th>Neighborhood</th>

<th>Amount</th>

<th>Payment Date</th>

<th>Status</th>

<th width="220">Actions</th>

</tr>

</thead>

<tbody>

<?php if($result->num_rows > 0){ ?>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td data-label="ID">
<?php echo $row['id']; ?>
</td>

<td data-label="House Number">
<?php echo htmlspecialchars($row['house_number']); ?>
</td>

<td data-label="Owner Name">
<?php echo htmlspecialchars($row['owner_name']); ?>
</td>

<td data-label="Neighborhood">
<?php echo htmlspecialchars($row['neighborhood']); ?>
</td>

<td data-label="Amount">
$<?php echo number_format($row['amount'],2); ?>
</td>

<td data-label="Payment Date">
<?php echo $row['payment_date']; ?>
</td>

<td data-label="Status">

<?php if($row['status']=="Paid"){ ?>

<span class="badge bg-success">
Paid
</span>

<?php } else { ?>

<span class="badge bg-warning text-dark">
Pending
</span>

<?php } ?>

</td>

<td data-label="Actions">

<div class="action-buttons">

<a href="edit_payment.php?id=<?php echo $row['id']; ?>"
class="btn-action btn-edit">

<i class="bi bi-pencil-square"></i>

</a>

<a href="delete_payment.php?id=<?php echo $row['id']; ?>"
class="btn-action btn-delete"
onclick="return confirm('Delete this payment?')">

<i class="bi bi-trash"></i>

</a>

<a href="print_invoice_payment.php?id=<?php echo $row['id']; ?>"
target="_blank"
class="btn-action btn-print">

<i class="bi bi-printer"></i>

</a>

</div>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>

<td colspan="8" class="text-center">
No payments found.
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){

    $('#paymentTable').DataTable({

        pageLength:5,
        responsive:true,
        autoWidth:false,

        language:{
            search:"",
            searchPlaceholder:"Search payment..."
        }

    });

});

</script>

</body>
</html>