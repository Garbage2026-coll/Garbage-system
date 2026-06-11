<?php
session_start();
require_once("db.php");

// HUBI ADMIN LOGIN

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error   = "";

/* DELETE STAFF */

if(isset($_GET['delete_id'])){

    $id = intval($_GET['delete_id']);

    // DELETE STAFF INVOICES

    $stmt = $conn->prepare("
    DELETE FROM staff_invoices
    WHERE staff_id=?
    ");

    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();

    // DELETE COLLECTIONS

    $stmt = $conn->prepare("
    DELETE FROM collections
    WHERE staff_id=?
    ");

    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();

    // DELETE STAFF

    $stmt = $conn->prepare("
    DELETE FROM staff
    WHERE id=?
    ");

    $stmt->bind_param("i",$id);

    if($stmt->execute()){

        header("Location: view_staff.php?success=deleted");
        exit();

    }else{

        $error = "Error deleting staff!";
    }

    $stmt->close();
}

/* SUCCESS MESSAGE */

if(isset($_GET['success'])){

    if($_GET['success'] == "added"){

        $success = "Staff added successfully!";

    }elseif($_GET['success'] == "deleted"){

        $success = "Staff deleted successfully!";
    }
}

/* FETCH STAFF */

$result = $conn->query("
SELECT *
FROM staff
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>View Staff</title>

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

.btn-add{
    background:#22c55e;
    color:white;
    padding:12px 20px;
    border-radius:12px;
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
    border-radius:20px;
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

.btn-invoice{
    background:#0ea5e9;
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

<!-- MAIN -->

<div class="main-content">

<div class="card-box">

<div class="top-bar">

<h3>

<i class="bi bi-people-fill"></i>
Staff Members

</h3>

<a href="add_staff.php" class="btn-add">

<i class="bi bi-plus-circle"></i>
Add Staff

</a>

</div>

<?php if($success){ ?>

<div class="alert alert-success">
<?php echo $success; ?>
</div>

<?php } ?>

<?php if($error){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<div class="table-responsive">

<table id="staffTable"
class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Phone</th>

<th>Role</th>

<th>Salary</th>

<th width="180">Actions</th>

</tr>

</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo htmlspecialchars($row['name']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['phone']); ?>
</td>

<td>

<?php
$role = strtolower(trim($row['role']));
?>

<?php if($role == "driver"){ ?>

<span class="badge bg-primary">
Driver
</span>

<?php } elseif($role == "collector"){ ?>

<span class="badge bg-success">
Collector
</span>

<?php } elseif($role == "supervisor"){ ?>

<span class="badge bg-warning text-dark">
Supervisor
</span>

<?php } elseif($role == "manager"){ ?>

<span class="badge bg-dark">
Manager
</span>

<?php } else { ?>

<span class="badge bg-secondary">
<?php echo htmlspecialchars($row['role']); ?>
</span>

<?php } ?>

</td>

<td>

$<?php echo number_format($row['salary'],2); ?>

</td>

<td>

<div class="action-buttons">

<a href="edit_staff.php?id=<?php echo $row['id']; ?>"
class="btn-action btn-edit">

<i class="bi bi-pencil-square"></i>

</a>

<a href="?delete_id=<?php echo $row['id']; ?>"
class="btn-action btn-delete"
onclick="return confirm('Delete this staff?')">

<i class="bi bi-trash"></i>

</a>

<a href="view_staff_invoices.php?staff_id=<?php echo $row['id']; ?>"
class="btn-action btn-invoice">

<i class="bi bi-receipt"></i>

</a>

</div>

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

    $('#staffTable').DataTable({

        pageLength:5,
        responsive:true,
        autoWidth:false,

        language:{
            search:"",
            searchPlaceholder:"Search staff..."
        }

    });

});

</script>

</body>
</html>