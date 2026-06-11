<?php
session_start();
require_once("db.php");

// ADMIN CHECK
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

/*
========================================
DELETE INVOICE
========================================
*/
if(isset($_GET['delete_id'])){

    $id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("
        DELETE FROM staff_invoices
        WHERE id=?
    ");

    $stmt->bind_param("i", $id);

    if($stmt->execute()){

        header("Location: view_staff_invoices.php?success=deleted");
        exit();

    }else{

        $error = $stmt->error;
    }

    $stmt->close();
}

/*
========================================
MARK AS PAID
========================================
*/
if(isset($_GET['mark_paid'])){

    $id = intval($_GET['mark_paid']);

    $stmt = $conn->prepare("
        UPDATE staff_invoices
        SET status='Paid'
        WHERE id=?
    ");

    $stmt->bind_param("i", $id);

    if($stmt->execute()){

        header("Location: view_staff_invoices.php?success=paid");
        exit();

    }else{

        $error = $stmt->error;
    }

    $stmt->close();
}

/*
========================================
SUCCESS MESSAGE
========================================
*/
if(isset($_GET['success'])){

    if($_GET['success']=="deleted"){

        $success = "Invoice deleted successfully!";

    }elseif($_GET['success']=="paid"){

        $success = "Invoice marked as Paid!";
    }
}

/*
========================================
FETCH INVOICES
========================================
*/
$query = "
SELECT
si.*,
s.name AS staff_name
FROM staff_invoices si
LEFT JOIN staff s
ON si.staff_id = s.id
ORDER BY si.id DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>View Staff Invoices</title>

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
    border-radius:20px;
    padding:25px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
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
    font-size:28px;
    font-weight:800;
    color:#111827;
}

/* ALERT */

.alert{
    border-radius:12px;
    font-weight:600;
}

/* TABLE */

.table{
    width:100% !important;
    margin-bottom:0;
}

.table thead th{
    background:#111827 !important;
    color:white !important;
    padding:16px;
    text-align:center;
    border:none !important;
    font-size:15px;
}

.table tbody td{
    padding:16px;
    text-align:center;
    vertical-align:middle;
    font-size:14px;
}

.table tbody tr:hover{
    background:#f9fafb;
}

/* BADGES */

.badge{
    padding:8px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

/* ACTION BUTTONS */

.action-buttons{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;
}

.btn-action{
    width:38px;
    height:38px;
    border:none;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    text-decoration:none;
    transition:0.3s;
}

.btn-edit{
    background:#2563eb;
}

.btn-delete{
    background:#dc2626;
}

.btn-paid{
    background:#16a34a;
}

.btn-action:hover{
    opacity:0.9;
    color:white;
}

/* DATATABLE */

.dataTables_wrapper .dataTables_filter input{
    border:1px solid #d1d5db;
    border-radius:10px;
    padding:7px 12px;
}

.dataTables_wrapper .dataTables_length select{
    border:1px solid #d1d5db;
    border-radius:10px;
    padding:5px 10px;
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

<!-- TOP BAR -->

<div class="top-bar">

<h3>
<i class="bi bi-receipt"></i>
Staff Invoices
</h3>

</div>

<!-- ALERTS -->

<?php if($success){ ?>

<div class="alert alert-success">
<?= $success ?>
</div>

<?php } ?>

<?php if($error){ ?>

<div class="alert alert-danger">
<?= $error ?>
</div>

<?php } ?>

<!-- TABLE -->

<div class="table-responsive">

<table id="invoiceTable"
class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Staff Name</th>

<th>Amount</th>

<th>Description</th>

<th>Status</th>

<th>Date</th>

<th width="200">
Actions
</th>

</tr>

</thead>

<tbody>

<?php if($result && $result->num_rows > 0){ ?>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td>
<?= $row['id']; ?>
</td>

<td>
<?= htmlspecialchars($row['staff_name']); ?>
</td>

<td>
$<?= number_format($row['amount'],2); ?>
</td>

<td>
<?= htmlspecialchars($row['description']); ?>
</td>

<td>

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

<td>
<?= date("Y-m-d", strtotime($row['created_at'])); ?>
</td>

<td>

<div class="action-buttons">

<a href="edit_staff_invoice.php?id=<?= $row['id']; ?>"
class="btn-action btn-edit">

<i class="bi bi-pencil-square"></i>

</a>

<a href="?delete_id=<?= $row['id']; ?>"
class="btn-action btn-delete"
onclick="return confirm('Delete this invoice?')">

<i class="bi bi-trash"></i>

</a>

<?php if($row['status']!="Paid"){ ?>

<a href="?mark_paid=<?= $row['id']; ?>"
class="btn-action btn-paid"
onclick="return confirm('Mark invoice as paid?')">

<i class="bi bi-check-circle"></i>

</a>

<?php } ?>

</div>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>

<td colspan="7" class="text-center">
No invoices found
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

    $('#invoiceTable').DataTable({

        pageLength:5,
        responsive:true,
        autoWidth:false,

        language:{
            search:"",
            searchPlaceholder:"Search invoice..."
        }

    });

});

</script>

</body>
</html>