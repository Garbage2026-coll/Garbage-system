<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

function total($conn,$sql){

    $run = $conn->query($sql);

    if($run && $row = $run->fetch_assoc()){
        return $row['total'];
    }

    return 0;
}

/* CARDS */

$staff       = total($conn,"SELECT COUNT(*) as total FROM staff");

$payments    = total($conn,"SELECT COUNT(*) as total FROM add_payment_user");

$complaints  = total($conn,"SELECT COUNT(*) as total FROM user_complaints");

$collections = total($conn,"SELECT COUNT(*) as total FROM collections");

/* NOTIFICATIONS */

$notifications = total(
$conn,
"SELECT COUNT(*) as total
FROM user_notifications
WHERE receiver_type='Admin'
AND status='Unread'"
);

/* CHART */

$completed = total(
$conn,
"SELECT COUNT(*) as total
FROM collections
WHERE status='Completed'"
);

$pending = total(
$conn,
"SELECT COUNT(*) as total
FROM collections
WHERE status='Pending'"
);

$missed = total(
$conn,
"SELECT COUNT(*) as total
FROM collections
WHERE status='Missed'"
);

/* RECENT COLLECTIONS */

$recent = $conn->query("
SELECT *
FROM collections
ORDER BY id DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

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
    width:270px;
    height:100vh;
    background:#fff;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #eee;
}

.logo{
    padding:28px 25px;
}

.logo h1{
    color:#ff0000;
    font-size:42px;
    font-weight:bold;
    margin:0;
}

.logo span{
    color:#666;
    font-size:18px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:14px;
    padding:15px 20px;
    margin:10px 15px;
    border-radius:14px;
    text-decoration:none;
    color:#222;
    font-size:18px;
    transition:0.3s;
    position:relative;
}

.sidebar a:hover,
.sidebar a.active{
    background:#ff0000;
    color:white;
}

.notify-badge{
    background:white;
    color:red;
    width:24px;
    height:24px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-left:auto;
    font-size:12px;
    font-weight:bold;
}

/* MAIN */

.main{
    margin-left:270px;
    padding:30px;
}

/* TOPBAR */

.topbar{
    background:white;
    padding:22px 28px;
    border-radius:18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.topbar h1{
    font-size:40px;
    font-weight:bold;
}

.admin-box{
    display:flex;
    align-items:center;
    gap:18px;
}

/* ADMIN IMAGE */

.admin-img{
    width:55px;
    height:55px;
    border-radius:50%;
    object-fit:cover;
}

/* TOP NOTIFICATION */

.top-notify{
    width:50px;
    height:50px;
    border-radius:50%;
    background:#f3f4f6;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    text-decoration:none;
    color:#111;
    font-size:20px;
}

.top-notify:hover{
    background:red;
    color:white;
}

.top-notify-badge{
    position:absolute;
    top:-5px;
    right:-5px;
    background:red;
    color:white;
    min-width:22px;
    height:22px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
    font-weight:bold;
}

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:25px;
}

.card-link{
    text-decoration:none;
}

.card-box{
    padding:20px;
    border-radius:18px;
    color:white;
    position:relative;
    overflow:hidden;
    min-height:145px;
    transition:0.4s;
}

.card-box:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

.card-box h1{
    font-size:45px;
    font-weight:bold;
}

.card-box h3{
    font-size:22px;
    font-weight:bold;
}

.card-box p{
    font-size:15px;
}

.card-box i{
    position:absolute;
    right:20px;
    bottom:15px;
    font-size:55px;
    opacity:0.15;
}

/* COLORS */

.green{
    background:linear-gradient(135deg,#16a34a,#4ade80);
}

.red{
    background:linear-gradient(135deg,#ef4444,#f87171);
}

.purple{
    background:linear-gradient(135deg,#7c3aed,#a855f7);
}

.dark{
    background:linear-gradient(135deg,#0f172a,#334155);
}

/* BOTTOM SECTION */

.bottom-section{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

/* RECENT */

.recent-box{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.recent-box h3{
    font-size:34px;
    font-weight:bold;
    margin-bottom:20px;
}

.recent-table{
    width:100%;
}

.recent-table th{
    padding:14px 10px;
    border-bottom:2px solid #eee;
    font-size:20px;
}

.recent-table td{
    padding:14px 10px;
    border-bottom:1px solid #eee;
    font-size:18px;
}

/* STATUS */

.status{
    padding:6px 14px;
    border-radius:8px;
    font-size:14px;
    font-weight:bold;
}

.completed{
    background:#dcfce7;
    color:#16a34a;
}

.pending{
    background:#fef3c7;
    color:#ca8a04;
}

.missed{
    background:#fee2e2;
    color:#dc2626;
}

.view-all{
    text-align:center;
    margin-top:20px;
}

.view-all a{
    text-decoration:none;
    color:#2563eb;
    font-size:22px;
}

/* CHART */

.chart-box{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.chart-box h3{
    font-size:34px;
    font-weight:bold;
    margin-bottom:20px;
}

.chart-area{
    width:350px;
    margin:auto;
}

/* MOBILE */

@media(max-width:1000px){

.cards{
grid-template-columns:1fr 1fr;
}

.bottom-section{
grid-template-columns:1fr;
}

}

@media(max-width:768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
}

.cards{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
<h1>GMS</h1>
<span>Admin Panel</span>
</div>

<a href="admin_dashboard.php" class="active">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="view_houses.php">
<i class="fa fa-house"></i>
Houses
</a>

<a href="view_neighborhoods.php">
<i class="fa fa-map-location-dot"></i>
Neighborhoods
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

<a href="view_collections.php">
<i class="fa fa-coins"></i>
Collections
</a>

<a href="view_complaints.php">
<i class="fa fa-comment"></i>
Complaints
</a>

<a href="view_schedule.php">
<i class="fa fa-calendar"></i>
Schedules
</a>

<a href="view_reports.php">
<i class="fa fa-chart-column"></i>
Reports
</a>

<a href="admin_notifications.php">

<i class="fa fa-bell"></i>
Notifications

<?php if($notifications > 0){ ?>

<div class="notify-badge">
<?= $notifications; ?>
</div>

<?php } ?>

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

<h1>Admin Dashboard</h1>

<div class="admin-box">

<a href="admin_notifications.php" class="top-notify">

<i class="fa fa-bell"></i>

<?php if($notifications > 0){ ?>

<span class="top-notify-badge">
<?= $notifications; ?>
</span>

<?php } ?>

</a>

<img src="image/admin.jpeg" class="admin-img">

</div>

</div>

<!-- CARDS -->

<div class="cards">

<a href="view_payments.php" class="card-link">
<div class="card-box purple">

<h1><?= $payments; ?></h1>

<h3>Payments</h3>

<p>Total Payments</p>

<i class="fa fa-money-bill"></i>

</div>
</a>

<a href="view_complaints.php" class="card-link">
<div class="card-box red">

<h1><?= $complaints; ?></h1>

<h3>Complaints</h3>

<p>Total Complaints</p>

<i class="fa fa-comment"></i>

</div>
</a>

<a href="view_collections.php" class="card-link">
<div class="card-box dark">

<h1><?= $collections; ?></h1>

<h3>Collections</h3>

<p>Total Collections</p>

<i class="fa fa-coins"></i>

</div>
</a>

<a href="view_staff.php" class="card-link">
<div class="card-box green">

<h1><?= $staff; ?></h1>

<h3>Staff</h3>

<p>Total Staff</p>

<i class="fa fa-user-tie"></i>

</div>
</a>

</div>

<!-- BOTTOM -->

<div class="bottom-section">

<div class="recent-box">

<h3>Recent Collections</h3>

<table class="recent-table">

<thead>

<tr>
<th>ID</th>
<th>Status</th>
<th>Date</th>
</tr>

</thead>

<tbody>

<?php

if($recent && $recent->num_rows > 0){

while($row = $recent->fetch_assoc()){

?>

<tr>

<td>#<?= $row['id']; ?></td>

<td>

<?php if($row['status']=="Completed"){ ?>

<span class="status completed">Completed</span>

<?php }elseif($row['status']=="Missed"){ ?>

<span class="status missed">Rejected</span>

<?php }else{ ?>

<span class="status pending">Pending</span>

<?php } ?>

</td>

<td><?= date("Y-m-d",strtotime($row['collected_on'])); ?></td>

</tr>

<?php
}
}else{
?>

<tr>
<td colspan="3" align="center">
No Collections Found
</td>
</tr>

<?php } ?>

</tbody>

</table>

<div class="view-all">
<a href="view_collections.php">View All</a>
</div>

</div>

<div class="chart-box">

<h3>Collection Status</h3>

<div class="chart-area">
<canvas id="chart"></canvas>
</div>

</div>

</div>

</div>

<script>

const ctx = document.getElementById('chart');

new Chart(ctx, {

type:'doughnut',

data:{

labels:[
'Completed',
'Pending',
'Rejected'
],

datasets:[{

data:[
<?= $completed; ?>,
<?= $pending; ?>,
<?= $missed; ?>
],

backgroundColor:[
'#22c55e',
'#facc15',
'#ef4444'
],

borderWidth:2

}]

},

options:{

responsive:true,

plugins:{

legend:{
position:'right',
labels:{
padding:20,
font:{
size:16
}
}

}

},

cutout:'48%'

}

});

</script>

</body>
</html>