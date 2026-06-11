<?php
session_start();
require_once("db.php");

/* USER LOGIN CHECK */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$success = "";
$error   = "";

/* ========================================
   FETCH USER + PROFILE INFO
======================================== */

$userQuery = $conn->prepare("
SELECT
    users.id,
    users.name,
    users.email,
    user_profiles.house_number,
    user_profiles.owner_name
FROM users
LEFT JOIN user_profiles
ON users.id = user_profiles.user_id
WHERE users.id=?
");

$userQuery->bind_param("i",$user_id);
$userQuery->execute();

$userResult = $userQuery->get_result();

$user = $userResult->fetch_assoc();

$userQuery->close();

/* ========================================
   ADD COMPLAINT
======================================== */

if(isset($_POST['send'])){

    $house_number = $user['house_number'] ?? '';
    $owner_name   = $user['owner_name'] ?? '';

    $complaint = trim($_POST['complaint']);

    if(empty($complaint)){

        $error = "Complaint message is required!";

    }else{

        $stmt = $conn->prepare("
        INSERT INTO user_complaints
        (
            user_id,
            house_number,
            owner_name,
            complaint,
            status
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            'Unread'
        )
        ");

        $stmt->bind_param(
            "isss",
            $user_id,
            $house_number,
            $owner_name,
            $complaint
        );

        if($stmt->execute()){

            $success = "Complaint submitted successfully!";

        }else{

            $error = "Database Error!";
        }

        $stmt->close();
    }
}

/* ========================================
   FETCH USER COMPLAINTS
======================================== */

$complaints = $conn->prepare("
SELECT *
FROM user_complaints
WHERE user_id=?
ORDER BY id DESC
LIMIT 5
");

$complaints->bind_param("i",$user_id);
$complaints->execute();

$result = $complaints->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>User Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
    padding:25px;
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
    transition:0.3s;
    font-size:15px;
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
    flex-direction:column;
    align-items:center;
}

/* CARD */

.card-box{
    background:white;
    border-radius:18px;
    padding:22px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    width:100%;
    max-width:850px;
}

/* TOP */

.top-bar{
    margin-bottom:18px;
}

.top-bar h3{
    font-size:28px;
    font-weight:bold;
    color:#111;
}

/* FORM */

.form-control{
    border-radius:12px;
    padding:12px;
}

textarea{
    resize:none;
}

.btn-danger{
    padding:11px 20px;
    border-radius:10px;
    font-weight:bold;
}

/* HISTORY TABLE */

.history-table{
    width:100%;
    border-collapse:collapse;
}

.history-table th{
    padding:14px 10px;
    border-bottom:2px solid #eee;
    font-size:18px;
    color:#111;
    text-align:left;
}

.history-table td{
    padding:14px 10px;
    border-bottom:1px solid #eee;
    font-size:15px;
}

/* STATUS */

.status{
    padding:6px 14px;
    border-radius:8px;
    font-size:13px;
    font-weight:bold;
}

.read{
    background:#dcfce7;
    color:#16a34a;
    border:1px solid #86efac;
}

.unread{
    background:#fee2e2;
    color:#dc2626;
    border:1px solid #fca5a5;
}

/* VIEW ALL */

.view-all{
    text-align:center;
    margin-top:18px;
}

.view-all a{
    text-decoration:none;
    color:#2563eb;
    font-size:18px;
    font-weight:600;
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
    padding:15px;
}

.card-box{
    max-width:100%;
}

.history-table{
    display:block;
    overflow-x:auto;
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

<a href="user_schedule.php">
<i class="bi bi-calendar-week"></i>
Schedule
</a>

<a href="user_complaints.php" class="active">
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

<!-- MAIN -->

<div class="main-content">

<!-- SEND COMPLAINT -->

<div class="card-box">

<div class="top-bar">

<h3>
<i class="bi bi-chat-left-text"></i>
 Send Complaint
</h3>

</div>

<?php if($success){ ?>

<div class="alert alert-success">
<?= $success; ?>
</div>

<?php } ?>

<?php if($error){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Complaint Message
</label>

<textarea
name="complaint"
class="form-control"
rows="5"
placeholder="Write your complaint here..."
required></textarea>

</div>

<button
type="submit"
name="send"
class="btn btn-danger">

<i class="bi bi-send"></i>
 Submit Complaint

</button>

</form>

</div>

<!-- HISTORY -->

<div class="card-box">

<div class="top-bar">

<h3>
Complaint History
</h3>

</div>

<table class="history-table">

<thead>

<tr>

<th>ID</th>

<th>Status</th>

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

<?php if($row['status']=="Read"){ ?>

<span class="status read">
Read
</span>

<?php }else{ ?>

<span class="status unread">
Unread
</span>

<?php } ?>

</td>

<td>
<?= date("Y-m-d",strtotime($row['created_at'])); ?>
</td>

</tr>

<?php } ?>

<?php }else{ ?>

<tr>

<td colspan="3" align="center">
No Complaints Found
</td>

</tr>

<?php } ?>

</tbody>

</table>

<div class="view-all">

<a href="#">
View All
</a>

</div>

</div>

</div>

</body>
</html>