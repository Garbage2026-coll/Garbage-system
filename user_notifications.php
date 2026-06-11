<?php 
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$success = "";
$error   = "";

/* ======================================
   DELETE NOTIFICATION
====================================== */

if(isset($_GET['delete'])){

    $delete_id = intval($_GET['delete']);

    $delete = $conn->prepare("
    DELETE FROM user_notifications
    WHERE id=?
    AND sender_id=?
    AND sender_type='User'
    ");

    $delete->bind_param("ii",$delete_id,$user_id);

    if($delete->execute()){
        $success = "Notification deleted successfully!";
    }else{
        $error = "Delete failed!";
    }
}

/* ======================================
   DELETE ALL
====================================== */

if(isset($_GET['delete_all'])){

    $deleteAll = $conn->prepare("
    DELETE FROM user_notifications
    WHERE sender_id=?
    AND sender_type='User'
    ");

    $deleteAll->bind_param("i",$user_id);

    if($deleteAll->execute()){
        $success = "All notifications deleted successfully!";
    }else{
        $error = "Delete all failed!";
    }

    header("Location: user_notifications.php");
    exit();
}

/* ======================================
   USER INFO
====================================== */

$userQuery = $conn->prepare("
SELECT *
FROM users
WHERE id=?
");

$userQuery->bind_param("i",$user_id);
$userQuery->execute();

$userResult = $userQuery->get_result();
$user = $userResult->fetch_assoc();

/* ======================================
   SEND NOTIFICATION TO ADMIN
====================================== */

if(isset($_POST['send'])){

    $title   = trim($_POST['title']);
    $message = trim($_POST['message']);

    if(empty($title) || empty($message)){
        $error = "All fields are required!";
    }else{

        $stmt = $conn->prepare("
        INSERT INTO user_notifications
        (
            sender_type,
            sender_id,
            receiver_type,
            receiver_id,
            title,
            message,
            status
        )
        VALUES
        (
            'User',
            ?,
            'Admin',
            1,
            ?,
            ?,
            'Unread'
        )
        ");

        $stmt->bind_param("iss",$user_id,$title,$message);

        if($stmt->execute()){
            $success = "Notification sent successfully!";
        }else{
            $error = "Database Error!";
        }

        $stmt->close();
    }
}

/* ======================================
   FETCH USER NOTIFICATIONS
====================================== */

$notifications = $conn->prepare("
SELECT *
FROM user_notifications
WHERE sender_id=?
AND sender_type='User'
ORDER BY id DESC
LIMIT 5
");

$notifications->bind_param("i",$user_id);
$notifications->execute();

$result = $notifications->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Notifications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

.main-content{
    margin-left:230px;
    padding:25px;
    display:flex;
    justify-content:center;
}

.content-box{
    width:100%;
    max-width:880px;
}

.card-box{
    background:white;
    border-radius:18px;
    padding:20px;
    margin-bottom:20px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
}

.top-bar{
    margin-bottom:18px;
}

.top-bar h3{
    font-size:26px;
    font-weight:bold;
    color:#111;
}

.form-control{
    border-radius:10px;
    border:1px solid #ddd;
    font-size:14px;
    padding:11px;
}

.btn-danger{
    padding:10px 18px;
    border-radius:10px;
    font-size:14px;
    font-weight:bold;
}

.notification-item{
    border:1px solid #eee;
    border-radius:14px;
    padding:15px;
    margin-bottom:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.icon-box{
    width:48px;
    height:48px;
    border-radius:12px;
    background:#fee2e2;
    color:#dc2626;
    display:flex;
    align-items:center;
    justify-content:center;
}

.delete-btn{
    width:38px;
    height:38px;
    border:none;
    border-radius:10px;
    background:#fee2e2;
    color:#dc2626;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
}

.delete-btn:hover{
    background:#dc2626;
    color:white;
}

.read-badge{
    display:inline-block;
    padding:4px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    margin-top:8px;
}

.read{
    background:#dcfce7;
    color:#16a34a;
}

.unread{
    background:#fee2e2;
    color:#dc2626;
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
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<a href="user_payments.php">
<i class="bi bi-cash-stack"></i> My Payments
</a>

<a href="user_schedule.php">
<i class="bi bi-calendar-week"></i> Schedule
</a>

<a href="user_complaints.php">
<i class="bi bi-chat-left-text"></i> Complaints
</a>

<a href="user_notifications.php" class="active">
<i class="bi bi-bell"></i> Notifications
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i> Logout
</a>

</div>

<!-- MAIN -->
<div class="main-content">

<div class="content-box">

<!-- SEND -->
<div class="card-box">

<div class="top-bar d-flex justify-content-between align-items-center">

<h3>
<i class="bi bi-send"></i> Send Notification
</h3>

<a href="?delete_all=1"
class="btn btn-danger"
onclick="return confirm('Are you sure you want to delete ALL notifications?')">

Delete All

</a>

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
<label>Notification Title</label>

<input type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Message</label>

<textarea
name="message"
class="form-control"
rows="5"
required></textarea>

</div>

<button type="submit"
name="send"
class="btn btn-danger">

<i class="bi bi-send"></i>
Send Notification

</button>

</form>

</div>

<!-- HISTORY -->
<div class="card-box">

<div class="top-bar">
<h3>
<i class="bi bi-bell"></i>
Recent Notifications
</h3>
</div>

<?php if($result->num_rows > 0){ ?>

<?php while($row = $result->fetch_assoc()){ ?>

<div class="notification-item">

<div style="display:flex;gap:12px;align-items:center;">

<div class="icon-box">
<i class="bi bi-bell-fill"></i>
</div>

<div>

<h6>
<?= htmlspecialchars($row['title']); ?>
</h6>

<small>
<?= htmlspecialchars($row['message']); ?>
</small>

<br>

<small>
<?= $row['created_at']; ?>
</small>

<br>

<?php if($row['status']=="Read"){ ?>

<span class="read-badge read">
Read
</span>

<?php }else{ ?>

<span class="read-badge unread">
Unread
</span>

<?php } ?>

</div>

</div>

<a href="?delete=<?= $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this notification?')">

<i class="bi bi-trash"></i>

</a>

</div>

<?php } ?>

<?php }else{ ?>

<div class="alert alert-info">
No notifications found
</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>