<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

/*
========================================
FILTERS
========================================
*/

$filter_type = $_GET['filter_type'] ?? 'range';
$from  = $_GET['from'] ?? '';
$to    = $_GET['to'] ?? '';
$month = $_GET['month'] ?? '';
$year  = $_GET['year'] ?? '';

$where = "WHERE 1=1";

if($filter_type == 'day' && !empty($from)){

    $where .= " AND DATE(c.collected_on) = '$from'";

}
elseif($filter_type == 'month' && !empty($month)){

    $where .= " AND DATE_FORMAT(c.collected_on, '%Y-%m') = '$month'";

}
elseif($filter_type == 'year' && !empty($year)){

    $where .= " AND YEAR(c.collected_on) = '$year'";

}
elseif($filter_type == 'range' && !empty($from) && !empty($to)){

    $where .= " AND DATE(c.collected_on)
                BETWEEN '$from'
                AND '$to'";
}

/*
========================================
FETCH REPORTS
========================================
*/

$query = "
SELECT
    c.id,
    c.staff_id,
    s.name AS staff_name,
    c.house_number,
    c.owner_name,
    c.amount,
    c.status,
    c.collected_on
FROM collections c
LEFT JOIN staff s
ON c.staff_id = s.id
$where
ORDER BY c.collected_on DESC
";

$res = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Reports</title>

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
    background:#f4f6f9;
    font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
    width:250px;
    height:100vh;
    background:white;
    position:fixed;
    left:0;
    top:0;
    overflow-y:auto;
    border-right:1px solid #ddd;
    z-index:1000;
}

.logo{
    padding:20px;
    font-size:28px;
    font-weight:bold;
    color:#dc3545;
    text-align:center;
    border-bottom:1px solid #eee;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:13px 20px;
    margin:6px 12px;
    border-radius:10px;
    text-decoration:none;
    color:#333;
    transition:0.3s;
    font-weight:600;
}

.sidebar a:hover,
.sidebar a.active{
    background:#dc3545;
    color:white;
}

/* MAIN */

.main-content{
    margin-left:250px;
    padding:25px;
}

/* CARD */

.card-box{
    background:white;
    border-radius:16px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* TOP BAR */

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:10px;
}

.top-bar h3{
    margin:0;
    font-size:28px;
    font-weight:bold;
}

/* FILTER */

.filter-card{
    background:#f8f9fa;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
}

/* TABLE */

.table{
    width:100% !important;
}

.table thead th{
    background:#111827 !important;
    color:white !important;
    text-align:center;
    border:none !important;
    padding:15px;
    font-size:14px;
}

.table tbody td{
    text-align:center;
    vertical-align:middle;
    padding:15px;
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

.dataTables_wrapper .dataTables_paginate .paginate_button.current{
    background:#dc3545 !important;
    border:none !important;
    color:white !important;
    border-radius:8px;
}

/* BUTTON */

.btn{
    border-radius:8px;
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

    .top-bar{
        flex-direction:column;
        align-items:flex-start;
    }

}

</style>

<script>

function clearForm(){

    document.getElementById("filterForm").reset();

    window.location.href = window.location.pathname;
}

</script>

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

<a href="view_reports.php" class="active">
<i class="bi bi-bar-chart-line"></i>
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

<!-- TOP -->

<div class="top-bar">

<h3>
<i class="bi bi-bar-chart-fill"></i>
Reports
</h3>

<button onclick="window.print()" class="btn btn-success">
<i class="bi bi-printer"></i>
Print
</button>

</div>

<!-- FILTER -->

<div class="filter-card">

<form method="GET" id="filterForm">

<div class="row g-3">

<div class="col-md-3">

<label class="form-label">
Filter Type
</label>

<select name="filter_type" class="form-select">

<option value="range"
<?= $filter_type=='range'?'selected':'' ?>>
Date Range
</option>

<option value="day"
<?= $filter_type=='day'?'selected':'' ?>>
Day
</option>

<option value="month"
<?= $filter_type=='month'?'selected':'' ?>>
Month
</option>

<option value="year"
<?= $filter_type=='year'?'selected':'' ?>>
Year
</option>

</select>

</div>

<div class="col-md-3">

<label class="form-label">
From
</label>

<input type="date"
name="from"
class="form-control"
value="<?= $from ?>">

</div>

<div class="col-md-3">

<label class="form-label">
To
</label>

<input type="date"
name="to"
class="form-control"
value="<?= $to ?>">

</div>

<div class="col-md-3">

<label class="form-label">
Month
</label>

<input type="month"
name="month"
class="form-control"
value="<?= $month ?>">

</div>

<div class="col-md-3">

<label class="form-label">
Year
</label>

<select name="year" class="form-select">

<option value="">
All
</option>

<option value="2026"
<?= $year=='2026'?'selected':'' ?>>
2026
</option>

<option value="2025"
<?= $year=='2025'?'selected':'' ?>>
2025
</option>

<option value="2024"
<?= $year=='2024'?'selected':'' ?>>
2024
</option>

<option value="2023"
<?= $year=='2023'?'selected':'' ?>>
2023
</option>

</select>

</div>

<div class="col-md-9 d-flex align-items-end gap-2">

<button type="submit"
class="btn btn-primary">

<i class="bi bi-funnel-fill"></i>
Apply

</button>

<button type="button"
onclick="clearForm()"
class="btn btn-secondary">

<i class="bi bi-arrow-repeat"></i>
Reset

</button>

</div>

</div>

</form>

</div>

<!-- TABLE -->

<div class="table-responsive">

<table id="reportTable"
class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>
<th>Staff</th>
<th>House</th>
<th>Owner</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php if($res && $res->num_rows > 0){ ?>

<?php while($row = $res->fetch_assoc()){ ?>

<tr>

<td>
<?= $row['id'] ?>
</td>

<td>
<?= htmlspecialchars($row['staff_name']) ?>
</td>

<td>
<?= htmlspecialchars($row['house_number']) ?>
</td>

<td>
<?= htmlspecialchars($row['owner_name']) ?>
</td>

<td>
$<?= number_format($row['amount'],2) ?>
</td>

<td>

<?php if($row['status']=="Completed"){ ?>

<span class="badge bg-success">
Completed
</span>

<?php } elseif($row['status']=="Missed"){ ?>

<span class="badge bg-danger">
Missed
</span>

<?php } else { ?>

<span class="badge bg-warning text-dark">
Pending
</span>

<?php } ?>

</td>

<td>
<?= $row['collected_on'] ?>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>

<td colspan="7" class="text-center">
No reports found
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

    $('#reportTable').DataTable({

        pageLength:5,
        responsive:true,
        autoWidth:false,

        language:{
            search:"",
            searchPlaceholder:"Search report..."
        }

    });

});

</script>

</body>
</html>