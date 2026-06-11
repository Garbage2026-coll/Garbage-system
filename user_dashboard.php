<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* USER INFO */

$user = null;

$stmtUser = $conn->prepare("
    SELECT
        users.name,
        users.email,
        user_profiles.house_number,
        user_profiles.owner_name,
        user_profiles.phone
    FROM users
    LEFT JOIN user_profiles
    ON users.id = user_profiles.user_id
    WHERE users.id=?
");

$stmtUser->bind_param("i",$user_id);
$stmtUser->execute();

$resultUser = $stmtUser->get_result();

if($resultUser->num_rows > 0){
    $user = $resultUser->fetch_assoc();
}

/* TOTAL COUNTS */

$totalPayments      = 0;
$totalAmount        = 0;
$totalComplaints    = 0;
$totalNotifications = 0;
$totalSchedules     = 0;

/* TOTAL PAYMENTS */

$q1 = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM add_payment_user
    WHERE user_id=?
");

$q1->bind_param("i",$user_id);
$q1->execute();

$r1 = $q1->get_result()->fetch_assoc();

$totalPayments = $r1['total'] ?? 0;

/* TOTAL PAID AMOUNT */

$q2 = $conn->prepare("
    SELECT SUM(amount) AS total_amount
    FROM add_payment_user
    WHERE user_id=?
    AND status='Paid'
");

$q2->bind_param("i",$user_id);
$q2->execute();

$r2 = $q2->get_result()->fetch_assoc();

$totalAmount = $r2['total_amount'] ?? 0;

/* COMPLAINTS */

$q3 = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM user_complaints
    WHERE user_id=?
");

$q3->bind_param("i",$user_id);
$q3->execute();

$r3 = $q3->get_result()->fetch_assoc();

$totalComplaints = $r3['total'] ?? 0;

/* NOTIFICATIONS */

$q4 = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM user_notifications
    WHERE receiver_id=?
    AND receiver_type='User'
    AND status='Unread'
");

$q4->bind_param("i",$user_id);
$q4->execute();

$r4 = $q4->get_result()->fetch_assoc();

$totalNotifications = $r4['total'] ?? 0;

/* SCHEDULES */

$q6 = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM user_schedules
");

$q6->execute();

$r6 = $q6->get_result()->fetch_assoc();

$totalSchedules = $r6['total'] ?? 0;

/* RECENT PAYMENTS */

$payments = [];

$stmtPayments = $conn->prepare("
    SELECT *
    FROM add_payment_user
    WHERE user_id=?
    ORDER BY id DESC
    LIMIT 5
");

$stmtPayments->bind_param("i",$user_id);
$stmtPayments->execute();

$resultPayments = $stmtPayments->get_result();

while($row = $resultPayments->fetch_assoc()){
    $payments[] = $row;
}

/* CHART DATA */

$paidCount     = 0;
$pendingCount  = 0;
$rejectedCount = 0;

$q5 = $conn->prepare("
    SELECT status, COUNT(*) as total
    FROM add_payment_user
    WHERE user_id=?
    GROUP BY status
");

$q5->bind_param("i",$user_id);
$q5->execute();

$resultChart = $q5->get_result();

while($row = $resultChart->fetch_assoc()){

    if($row['status'] == 'Paid'){
        $paidCount = $row['total'];
    }

    if($row['status'] == 'Pending'){
        $pendingCount = $row['total'];
    }

    if($row['status'] == 'Rejected'){
        $rejectedCount = $row['total'];
    }
}

$totalChart = $paidCount + $pendingCount + $rejectedCount;

$paidPercent = $totalChart > 0
? round(($paidCount / $totalChart) * 100)
: 0;

$pendingPercent = $totalChart > 0
? round(($pendingCount / $totalChart) * 100)
: 0;

$rejectedPercent = $totalChart > 0
? round(($rejectedCount / $totalChart) * 100)
: 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Dashboard</title>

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
    background:#f3f4f6;
}

/* SIDEBAR */

.sidebar{
    width:270px;
    height:100vh;
    background:white;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #eee;
}

.logo{
    padding:25px;
}

.logo h1{
    color:#dc2626;
    font-size:42px;
    font-weight:bold;
}

.logo span{
    color:#666;
    font-size:17px;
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
}

.sidebar a:hover,
.sidebar a.active{
    background:#dc2626;
    color:white;
}

.notify-badge{
    background:white;
    color:#dc2626;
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
    border-radius:20px;
    padding:25px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    margin-bottom:25px;
}

.topbar-left h1{
    font-size:48px;
    font-weight:bold;
}

.topbar-left p{
    color:#666;
    font-size:20px;
}

.top-right{
    display:flex;
    align-items:center;
    gap:20px;
}

.top-notification{
    width:55px;
    height:55px;
    border-radius:50%;
    background:#f1f5f9;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    color:#111;
    position:relative;
    font-size:22px;
}

.top-badge{
    position:absolute;
    top:-5px;
    right:-5px;
    background:#dc2626;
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

.profile-top{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;
}

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:20px;
    margin-bottom:25px;
}

.card-link{
    text-decoration:none;
}

.card-box{
    padding:25px;
    border-radius:20px;
    color:white;
    position:relative;
    overflow:hidden;
    min-height:180px;
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-10px);
}

.card-box h1{
    font-size:42px;
    font-weight:bold;
}

.card-box h3{
    margin-top:10px;
    font-size:24px;
}

.card-box p{
    font-size:16px;
}

.card-box i{
    position:absolute;
    right:20px;
    bottom:20px;
    font-size:65px;
    opacity:0.2;
}

.red{
    background:linear-gradient(135deg,#dc2626,#ef4444);
}

.dark{
    background:linear-gradient(135deg,#111827,#374151);
}

.orange{
    background:linear-gradient(135deg,#f97316,#fb923c);
}

.purple{
    background:linear-gradient(135deg,#7c3aed,#a855f7);
}

.blue{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
}

/* BOTTOM */

.bottom-section{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.recent-box,
.chart-box{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.recent-box h3,
.chart-box h3{
    font-size:30px;
    font-weight:bold;
    margin-bottom:20px;
}

.recent-table{
    width:100%;
}

.recent-table th{
    padding:14px 10px;
    border-bottom:2px solid #eee;
}

.recent-table td{
    padding:14px 10px;
    border-bottom:1px solid #eee;
}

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

.rejected{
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
    font-size:20px;
}

/* CHART */

.chart-flex{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:40px;
    flex-wrap:wrap;
}

.chart-area{
    width:250px;
}

.chart-info{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.chart-item{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:20px;
}

.chart-color{
    width:18px;
    height:18px;
    border-radius:4px;
}

.green-bg{
    background:#22c55e;
}

.yellow-bg{
    background:#facc15;
}

.red-bg{
    background:#ef4444;
}

/* MOBILE */

@media(max-width:1200px){

.cards{
    grid-template-columns:1fr 1fr;
}

}

@media(max-width:1000px){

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

.topbar{
    flex-direction:column;
    gap:20px;
    align-items:flex-start;
}

}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
<h1>GMS</h1>
<span>User Panel</span>
</div>

<a href="user_dashboard.php" class="active">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="user_payments.php">
<i class="fa fa-money-bill"></i>
Payments
</a>

<a href="user_schedule.php">
<i class="fa fa-calendar-days"></i>
Schedule
</a>

<a href="user_complaints.php">
<i class="fa fa-comment"></i>
Complaints
</a>

<a href="user_notifications.php">
<i class="fa fa-bell"></i>
Notifications

<?php if($totalNotifications > 0){ ?>

<div class="notify-badge">
<?= $totalNotifications; ?>
</div>

<?php } ?>

</a>

<a href="user_settings.php">
<i class="fa fa-cog"></i>
Settings
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<div class="main">

<div class="topbar">

<div class="topbar-left">

<h1>User Dashboard</h1>

<p>
Welcome <?= htmlspecialchars($user['name'] ?? 'User'); ?>
</p>

</div>

<div class="top-right">

<a href="user_notifications.php" class="top-notification">

<i class="fa fa-bell"></i>

<?php if($totalNotifications > 0){ ?>

<div class="top-badge">
<?= $totalNotifications; ?>
</div>

<?php } ?>

</a>

<img src="image/users.jpeg" class="profile-top">

</div>

</div>

<!-- CARDS -->

<div class="cards">

<a href="user_payments.php" class="card-link">
<div class="card-box red">

<h1><?= $totalPayments; ?></h1>

<h3>Payments</h3>

<p>Total Payments</p>

<i class="fa fa-money-bill"></i>

</div>
</a>

<a href="user_payments.php" class="card-link">
<div class="card-box dark">

<h1>$<?= number_format($totalAmount,2); ?></h1>

<h3>Total Paid</h3>

<p>Paid Payments</p>

<i class="fa fa-dollar-sign"></i>

</div>
</a>

<a href="user_schedule.php" class="card-link">
<div class="card-box blue">

<h1><?= $totalSchedules; ?></h1>

<h3>Schedules</h3>

<p>Collection Schedule</p>

<i class="fa fa-calendar-days"></i>

</div>
</a>

<a href="user_complaints.php" class="card-link">
<div class="card-box orange">

<h1><?= $totalComplaints; ?></h1>

<h3>Complaints</h3>

<p>Total Complaints</p>

<i class="fa fa-comment"></i>

</div>
</a>

<a href="user_notifications.php" class="card-link">
<div class="card-box purple">

<h1><?= $totalNotifications; ?></h1>

<h3>Notifications</h3>

<p>Unread Notifications</p>

<i class="fa fa-bell"></i>

</div>
</a>

</div>

<!-- BOTTOM -->

<div class="bottom-section">

<!-- RECENT -->

<div class="recent-box">

<h3>Recent Payments</h3>

<table class="recent-table">

<thead>

<tr>
<th>ID</th>
<th>Status</th>
<th>Date</th>
</tr>

</thead>

<tbody>

<?php if(count($payments) > 0){ ?>

<?php foreach($payments as $pay){ ?>

<tr>

<td>#<?= $pay['id']; ?></td>

<td>

<?php if($pay['status']=="Paid"){ ?>

<span class="status completed">
Paid
</span>

<?php } elseif($pay['status']=="Rejected"){ ?>

<span class="status rejected">
Rejected
</span>

<?php } else { ?>

<span class="status pending">
Pending
</span>

<?php } ?>

</td>

<td>
<?= date("Y-m-d",strtotime($pay['created_at'])); ?>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="3" align="center">
No Payments Found
</td>
</tr>

<?php } ?>

</tbody>

</table>

<div class="view-all">
<a href="user_payments.php">View All</a>
</div>

</div>

<!-- CHART -->

<div class="chart-box">

<h3>Payment Status</h3>

<div class="chart-flex">

<div class="chart-area">
<canvas id="paymentChart"></canvas>
</div>

<div class="chart-info">

<div class="chart-item">
<div class="chart-color green-bg"></div>
Paid (<?= $paidPercent; ?>%)
<span><?= $paidCount; ?></span>
</div>

<div class="chart-item">
<div class="chart-color yellow-bg"></div>
Pending (<?= $pendingPercent; ?>%)
<span><?= $pendingCount; ?></span>
</div>

<div class="chart-item">
<div class="chart-color red-bg"></div>
Rejected (<?= $rejectedPercent; ?>%)
<span><?= $rejectedCount; ?></span>
</div>

</div>

</div>

</div>

</div>

</div>

<script>

const ctx = document.getElementById('paymentChart');

new Chart(ctx, {

type:'doughnut',

data:{

labels:[
'Paid',
'Pending',
'Rejected'
],

datasets:[{

data:[
<?= $paidCount; ?>,
<?= $pendingCount; ?>,
<?= $rejectedCount; ?>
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
display:false
}
},

cutout:'55%'

}

});

</script>

</body>
</html>