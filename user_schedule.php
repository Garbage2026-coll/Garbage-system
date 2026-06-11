<?php
session_start();
require_once("db.php");

/* USER LOGIN CHECK */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ========================================
   FETCH SCHEDULES
======================================== */

$result = $conn->query("
SELECT *
FROM user_schedules
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>User Schedule</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI;
}

body{
    background:#f3f4f6;
}

/* SIDEBAR */

.sidebar{
    width:230px;
    height:100vh;
    background:white;
    position:fixed;
    top:0;
    left:0;
    border-right:1px solid #eee;
    overflow-y:auto;
}

.logo{
    padding:22px;
    font-size:28px;
    font-weight:bold;
    color:#dc2626;
    border-bottom:1px solid #eee;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 18px;
    margin:8px 10px;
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

.main-content{
    margin-left:230px;
    padding:25px;
    display:flex;
    justify-content:center;
}

/* CARD */

.card-box{
    background:white;
    border-radius:18px;
    padding:20px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
    width:100%;
    max-width:980px;
}

/* TOP */

.top-bar{
    margin-bottom:18px;
}

.top-bar h3{
    font-size:26px;
    font-weight:bold;
    color:#111;
}

/* TABLE */

.table{
    width:100% !important;
    margin-top:10px !important;
}

.table thead th{
    background:#dc2626 !important;
    color:white !important;
    text-align:center;
    border:none !important;
    padding:11px;
    font-size:13px;
}

.table td{
    text-align:center;
    vertical-align:middle;
    padding:11px;
    font-size:13px;
}

/* DATATABLE */

.dataTables_wrapper{
    width:100%;
}

.dataTables_filter{
    margin-bottom:12px;
}

.dataTables_filter input{
    border:1px solid #ddd !important;
    border-radius:8px !important;
    padding:5px 10px !important;
}

.dataTables_length{
    margin-bottom:12px;
}

table.dataTable{
    border-collapse:collapse !important;
    width:100% !important;
}

table.dataTable tbody tr:hover{
    background:#f9fafb;
}

/* BADGES */

.badge-shift{
    padding:5px 12px;
    border-radius:8px;
    font-size:11px;
    font-weight:bold;
    display:inline-block;
}

/* MORNING */

.morning{
    background:#fee2e2;
    color:#dc2626;
    border:1px solid #fca5a5;
}

/* AFTERNOON */

.afternoon{
    background:#fecaca;
    color:#991b1b;
    border:1px solid #ef4444;
}

/* NIGHT */

.night{
    background:#7f1d1d;
    color:white;
}

/* RESPONSIVE */

@media(max-width:768px){

.sidebar{
    width:100%;
    height:auto;
    position:relative;
}

.main-content{
    margin-left:0;
    padding:15px;
}

.card-box{
    max-width:100%;
    padding:15px;
}

.top-bar h3{
    font-size:22px;
}

.table td,
.table th{
    font-size:12px;
    padding:9px;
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

<a href="user_dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="user_payments.php">
<i class="bi bi-cash-stack"></i>
My Payments
</a>

<a href="user_schedule.php" class="active">
<i class="bi bi-calendar-week"></i>
Schedule
</a>

<a href="user_complaints.php">
<i class="bi bi-chat-left-text"></i>
Complaints
</a>

<a href="user_notifications.php">
<i class="bi bi-bell"></i>
Notifications
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<!-- MAIN CONTENT -->

<div class="main-content">

<div class="card-box">

<div class="top-bar">

<h3>
<i class="bi bi-calendar-check"></i>
Garbage Collection Schedule
</h3>

</div>

<div class="table-responsive">

<table
id="scheduleTable"
class="table align-middle">

<thead>

<tr>

<th>ID</th>

<th>District</th>

<th>Neighborhood</th>

<th>Collection Day</th>

<th>Shift</th>

<th>Vehicle</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php if($result && $result->num_rows > 0){ ?>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td>
#<?= $row['id']; ?>
</td>

<td>
<?= htmlspecialchars($row['district']); ?>
</td>

<td>
<?= htmlspecialchars($row['neighborhood']); ?>
</td>

<td>
<?= htmlspecialchars($row['collection_day']); ?>
</td>

<td>

<?php
if($row['shift']=="Morning"){
?>

<span class="badge-shift morning">
Morning
</span>

<?php
}elseif($row['shift']=="Afternoon"){
?>

<span class="badge-shift afternoon">
Afternoon
</span>

<?php
}else{
?>

<span class="badge-shift night">
Night
</span>

<?php } ?>

</td>

<td>
<?= htmlspecialchars($row['vehicle_name']); ?>
</td>

<td>
<?= date("Y-m-d",strtotime($row['created_at'])); ?>
</td>

</tr>

<?php } ?>

<?php }else{ ?>

<tr>

<td colspan="7">
No schedules found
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

<script>

$(document).ready(function(){

    $('#scheduleTable').DataTable({

        pageLength:5,
        lengthChange:false,
        autoWidth:false,
        responsive:true,

        columnDefs:[
            {
                targets:'_all',
                className:'text-center'
            }
        ]

    });

});

</script>

</body>
</html>