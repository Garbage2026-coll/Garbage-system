<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// -----------------------------
// FILTER
// -----------------------------
$filter_type = $_GET['filter_type'] ?? 'range';
$from  = $_GET['from'] ?? '';
$to    = $_GET['to'] ?? '';
$month = $_GET['month'] ?? '';
$year  = $_GET['year'] ?? '';

$where = "";

if($filter_type == 'day' && !empty($from)){
    $where = "WHERE DATE(collected_on) = '$from'";
}
elseif($filter_type == 'month' && !empty($month)){
    $where = "WHERE DATE_FORMAT(collected_on, '%Y-%m') = '$month'";
}
elseif($filter_type == 'year' && !empty($year)){
    $where = "WHERE YEAR(collected_on) = '$year'";
}
elseif($filter_type == 'range' && !empty($from) && !empty($to)){
    $where = "WHERE DATE(collected_on) BETWEEN '$from' AND '$to'";
}

// -----------------------------
// DATA
// -----------------------------
$query = "SELECT * FROM collections $where ORDER BY collected_on DESC";
$res = $conn->query($query);

// -----------------------------
// STATS
// -----------------------------
$totalCollections = 0;
$totalRevenue = 0;

$countQuery = "SELECT COUNT(*) as total FROM collections $where";
$countRes = $conn->query($countQuery);
if($countRes){
    $totalCollections = $countRes->fetch_assoc()['total'];
}

$totalRevenueQuery = "SELECT IFNULL(SUM(amount),0) as total 
FROM collections 
WHERE status='Completed'";

if(!empty($where)){
    $cleanWhere = preg_replace('/^WHERE/i', '', $where);
    $totalRevenueQuery .= " AND $cleanWhere";
}

$revRes = $conn->query($totalRevenueQuery);
if($revRes){
    $totalRevenue = $revRes->fetch_assoc()['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background: #f4f6f9; }
.card { border-radius: 10px; }
.table th, .table td { text-align: center; }

@media print {
    .btn, form, .no-print { display: none !important; }
}
</style>

<script>
function clearForm(){
    // reset form
    document.getElementById("filterForm").reset();

    // remove URL parameters
    window.location.href = window.location.pathname;
}
</script>

</head>

<body>

<div class="container py-4">

<div class="d-flex justify-content-between mb-4 no-print">
    <h3>Reports</h3>
</div>

<!-- FILTER -->
<div class="card p-3 mb-4 no-print">
<form method="GET" id="filterForm">

<div class="row g-2 align-items-end">

<div class="col-md-3">
<label>Filter Type</label>
<select name="filter_type" class="form-select">
    <option value="range" <?= $filter_type=='range'?'selected':'' ?>>Date Range</option>
    <option value="day" <?= $filter_type=='day'?'selected':'' ?>>Day</option>
    <option value="month" <?= $filter_type=='month'?'selected':'' ?>>Month</option>
    <option value="year" <?= $filter_type=='year'?'selected':'' ?>>Year</option>
</select>
</div>

<div class="col-md-3">
<label>From</label>
<input type="date" name="from" class="form-control" value="<?= $from ?>">
</div>

<div class="col-md-3">
<label>To</label>
<input type="date" name="to" class="form-control" value="<?= $to ?>">
</div>

<div class="col-md-2">
<label>Month</label>
<input type="month" name="month" class="form-control" value="<?= $month ?>">
</div>

<!-- YEAR MANUAL -->
<div class="col-md-1">
<label>Year</label>
<select name="year" class="form-select">
    <option value="">All</option>
    <option value="2026" <?= $year=='2026'?'selected':'' ?>>2026</option>
    <option value="2025" <?= $year=='2025'?'selected':'' ?>>2025</option>
    <option value="2024" <?= $year=='2024'?'selected':'' ?>>2024</option>
    <option value="2023" <?= $year=='2023'?'selected':'' ?>>2023</option>
    <option value="2022" <?= $year=='2022'?'selected':'' ?>>2022</option>
</select>
</div>

</div>

<div class="mt-3 d-flex gap-2">
<button class="btn btn-primary">Apply</button>

<button type="button" onclick="clearForm()" class="btn btn-secondary">
Reset
</button>

<button type="button" onclick="window.print()" class="btn btn-success">
🖨 Print
</button>
</div>

</form>
</div>

<!-- STATS -->
<div class="row mb-4">

<div class="col-md-6">
<div class="card p-3 text-center">
<h6>Total Collections</h6>
<h3><?= $totalCollections ?></h3>
</div>
</div>

<div class="col-md-6">
<div class="card p-3 text-center">
<h6>Total Revenue</h6>
<h3>$<?= number_format($totalRevenue,2) ?></h3>
</div>
</div>

</div>

<!-- TABLE -->
<div class="card p-3">

<div class="table-responsive">
<table class="table table-hover">

<thead class="table-dark">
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

<?php if($res && $res->num_rows > 0): ?>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['staff_id'] ?></td>
<td><?= $row['house_number'] ?></td>
<td><?= $row['owner_name'] ?></td>
<td>$<?= number_format($row['amount'],2) ?></td>
<td>
<span class="badge bg-<?= $row['status']=='Completed'?'success':'warning' ?>">
<?= $row['status'] ?>
</span>
</td>
<td><?= $row['collected_on'] ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="7">No data found</td>
</tr>
<?php endif; ?>

</tbody>

</table>
</div>

</div>

</div>

</body>
</html>