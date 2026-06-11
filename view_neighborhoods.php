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
    $success = "Neighborhood added successfully!";
}

/* FETCH DATA */

$result = $conn->query("
    SELECT id, name, created_at
    FROM neighborhoods
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Neighborhoods</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f3f6fb;
    font-family:Segoe UI,sans-serif;
}

/* SIDEBAR */

.sidebar{
    width:240px;
    height:100vh;
    background:#fff;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #e5e7eb;
    padding-top:10px;
}

.logo{
    padding:20px;
    font-size:34px;
    font-weight:bold;
    color:#ff1e1e;
    line-height:1;
}

.logo span{
    display:block;
    font-size:15px;
    color:#666;
    margin-top:8px;
    font-weight:500;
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

.sidebar a i{
    width:22px;
    font-size:18px;
}

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#ff1e1e,#ff4b4b);
    color:white;
}

/* MAIN */

.main{
    margin-left:240px;
    padding:30px;
    min-height:100vh;
}

/* TOPBAR */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.topbar h2{
    font-size:48px;
    font-weight:800;
    color:#0f172a;
}

.admin-box{
    display:flex;
    align-items:center;
    gap:20px;
}

.admin-box i{
    font-size:20px;
    color:#374151;
}

.admin-profile{
    display:flex;
    align-items:center;
    gap:10px;
}

.admin-profile img{
    width:45px;
    height:45px;
    border-radius:50%;
    object-fit:cover;
}

.admin-profile span{
    font-size:16px;
    font-weight:700;
}

/* TABLE BOX */

.table-box{
    background:#fff;
    border-radius:22px;
    padding:30px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.table-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.table-title h3{
    margin:0;
    font-size:22px;
    font-weight:800;
    color:#0f172a;
}

.btn-add{
    background:#22c55e;
    color:white;
    border:none;
    padding:13px 22px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
    display:flex;
    align-items:center;
    gap:8px;
}

.btn-add:hover{
    background:#16a34a;
    color:white;
}

/* SUCCESS */

.alert-success{
    border-radius:12px;
    font-weight:600;
}

/* TABLE */

.table-responsive{
    overflow-x:auto;
}

.table{
    width:100% !important;
    table-layout:fixed;
    border-collapse:collapse;
}

.table thead th{
    background:#0f172a;
    color:white;
    padding:16px;
    text-align:center;
    border:none;
    vertical-align:middle;
    font-size:15px;
}

.table tbody td{
    padding:16px;
    text-align:center;
    vertical-align:middle;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
}

/* COLUMN ALIGN */

.table th:nth-child(1),
.table td:nth-child(1){
    width:10%;
}

.table th:nth-child(2),
.table td:nth-child(2){
    width:35%;
}

.table th:nth-child(3),
.table td:nth-child(3){
    width:25%;
}

.table th:nth-child(4),
.table td:nth-child(4){
    width:30%;
}

/* ACTION BUTTONS */

.action-buttons{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
}

.btn-edit{
    background:#2563eb;
    color:white;
    border:none;
    padding:8px 15px;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}

.btn-delete{
    background:#dc2626;
    color:white;
    border:none;
    padding:8px 15px;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}

.btn-edit:hover,
.btn-delete:hover{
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

@media(max-width:991px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    .topbar{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .table-title{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .topbar h2{
        font-size:34px;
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
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="view_houses.php">
<i class="fa fa-house"></i>
Houses
</a>

<a href="view_staff.php">
<i class="fa fa-user-tie"></i>
Staff
</a>

<a href="view_vehicles.php">
<i class="fa fa-truck"></i>
Vehicles
</a>

<a href="view_payments.php">
<i class="fa fa-money-bill"></i>
Payments
</a>

<a href="view_complaints.php">
<i class="fa fa-comment"></i>
Complaints
</a>

<a href="view_schedule.php">
<i class="fa fa-calendar"></i>
Schedule
</a>

<a href="view_reports.php">
<i class="fa fa-chart-line"></i>
Reports
</a>

<a href="add_neighborhood.php">
<i class="fa fa-location-dot"></i>
Add Neighborhood
</a>

<a href="view_neighborhood.php" class="active">
<i class="fa fa-map"></i>
View Neighborhoods
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOPBAR -->

<div class="topbar">

<h2>Neighborhoods</h2>

<div class="admin-box">

<i class="fa fa-bell"></i>

<i class="fa fa-gear"></i>

<div class="admin-profile">

<img src="images/admin.jpeg" alt="Admin">

<span>Admin</span>

</div>

</div>

</div>

<!-- TABLE -->

<div class="table-box">

<div class="table-title">

<h3>Neighborhoods List</h3>

<a href="add_neighborhood.php" class="btn-add">
<i class="fa fa-plus"></i>
Add Neighborhood
</a>

</div>

<?php if($success){ ?>

<div class="alert alert-success">
<?php echo $success; ?>
</div>

<?php } ?>

<div class="table-responsive">

<table id="neighborhoodTable"
class="table align-middle">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Created At</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php
if($result && $result->num_rows > 0){

while($row = $result->fetch_assoc()){
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo htmlspecialchars($row['name']); ?>
</td>

<td>
<?php echo $row['created_at']; ?>
</td>

<td>

<div class="action-buttons">

<a href="edit_neighborhood.php?id=<?php echo $row['id']; ?>"
class="btn-edit">

<i class="fa fa-pen"></i>
Edit

</a>

<a href="delete_neighborhood.php?id=<?php echo $row['id']; ?>"
class="btn-delete"
onclick="return confirm('Delete this neighborhood?')">

<i class="fa fa-trash"></i>
Delete

</a>

</div>

</td>

</tr>

<?php
}
}else{
?>

<tr>

<td colspan="4" class="text-center py-4">
No neighborhoods found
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

    $('#neighborhoodTable').DataTable({
        responsive:true,
        autoWidth:false,
        pageLength:10
    });

});

</script>

</body>
</html>