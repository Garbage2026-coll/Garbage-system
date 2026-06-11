<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

$success = "";
$error   = "";

/* ======================================
   MARK USER MESSAGES AS READ
====================================== */

$markRead = $conn->prepare("
    UPDATE user_notifications
    SET status='Read'
    WHERE receiver_type='Admin'
    AND status='Unread'
");

$markRead->execute();

/* ======================================
   DELETE SINGLE
====================================== */

if(isset($_GET['delete'])){

    $delete_id = intval($_GET['delete']);

    $delete = $conn->prepare("
        DELETE FROM user_notifications
        WHERE id=?
        AND receiver_type='Admin'
    ");

    $delete->bind_param("i",$delete_id);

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
        WHERE receiver_type='Admin'
    ");

    if($deleteAll->execute()){
        $success = "All notifications deleted successfully!";
    }else{
        $error = "Delete all failed!";
    }

    header("Location: admin_notifications.php");
    exit();
}

/* ======================================
   TOTAL UNREAD
====================================== */

$totalUnread = 0;

$qNotify = $conn->query("
    SELECT COUNT(*) AS total
    FROM user_notifications
    WHERE receiver_type='Admin'
    AND status='Unread'
");

if($qNotify){
    $rNotify = $qNotify->fetch_assoc();
    $totalUnread = $rNotify['total'];
}

/* ======================================
   USERS
====================================== */

$users = $conn->query("
    SELECT *
    FROM users
    ORDER BY id DESC
");

/* ======================================
   SEND NOTIFICATION TO USER
====================================== */

if(isset($_POST['send'])){

    $receiver_id = intval($_POST['user_id']);
    $title       = trim($_POST['title']);
    $message     = trim($_POST['message']);

    if(empty($receiver_id) || empty($title) || empty($message)){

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
                'Admin',
                ?,
                'User',
                ?,
                ?,
                ?,
                'Unread'
            )
        ");

        $stmt->bind_param(
            "iiss",
            $admin_id,
            $receiver_id,
            $title,
            $message
        );

        if($stmt->execute()){

            $success = "Notification Sent Successfully!";

        }else{

            $error = "Database Error!";
        }
    }
}

/* ======================================
   FETCH USER MESSAGES
====================================== */

$messages = $conn->query("
    SELECT
        user_notifications.*,
        users.name

    FROM user_notifications

    LEFT JOIN users
    ON user_notifications.sender_id = users.id

    WHERE receiver_type='Admin'

    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Notifications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
    width:240px;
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
    font-size:30px;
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
}

.sidebar a:hover,
.sidebar a.active{
    background:#dc2626;
    color:white;
}

/* MAIN */

.main-content{
    margin-left:240px;
    padding:25px;
    display:flex;
    justify-content:center;
}

.content-box{
    width:100%;
    max-width:950px;
}

/* CARD */

.card-box{
    background:white;
    border-radius:18px;
    padding:22px;
    margin-bottom:20px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
}

/* TOP */

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.top-bar h3{
    font-size:28px;
    font-weight:bold;
}

/* INPUT */

.form-control,
.form-select{
    padding:12px;
    border-radius:10px;
}

/* BUTTON */

.btn-danger{
    padding:10px 18px;
    border-radius:10px;
    font-weight:bold;
}

/* NOTIFICATION */

.notification-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border:1px solid #eee;
    padding:18px;
    border-radius:14px;
    margin-bottom:14px;
}

.notification-item.unread{
    background:#fff5f5;
    border-left:5px solid #dc2626;
}

.notification-item.read{
    background:#f9fafb;
}

.left-side{
    display:flex;
    gap:14px;
    align-items:flex-start;
}

.icon-box{
    width:50px;
    height:50px;
    border-radius:12px;
    background:#fee2e2;
    color:#dc2626;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.notification-content h5{
    margin-bottom:5px;
    font-size:18px;
    font-weight:bold;
}

.notification-content p{
    margin-bottom:5px;
    color:#555;
}

.notification-content small{
    color:#888;
}

/* BADGE */

.status-badge{
    display:inline-block;
    margin-top:10px;
    padding:6px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:bold;
}

.read-badge{
    background:#dcfce7;
    color:#16a34a;
}

.unread-badge{
    background:#fee2e2;
    color:#dc2626;
}

/* DELETE BUTTON */

.delete-btn{
    width:42px;
    height:42px;
    border-radius:12px;
    background:#fee2e2;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#dc2626;
    text-decoration:none;
    transition:0.3s;
}

.delete-btn:hover{
    background:#dc2626;
    color:white;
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

.notification-item{
    flex-direction:column;
    align-items:flex-start;
    gap:15px;
}

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
<i class="fa fa-trash"></i> GMS
</div>

<a href="admin_dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>



<a href="view_payments.php">
<i class="fa fa-money-bill"></i>
Payments
</a>

<a href="view_complaints.php">
<i class="fa fa-comment"></i>
Complaints
</a>

<a href="admin_notifications.php" class="active">

<i class="fa fa-bell"></i>
Notifications

<?php if($totalUnread > 0){ ?>

<span class="badge bg-light text-danger">
<?= $totalUnread; ?>
</span>

<?php } ?>

</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main-content">

<div class="content-box">

<!-- SEND MESSAGE -->

<div class="card-box">

<div class="top-bar">

<h3>
<i class="fa fa-paper-plane"></i>
Send Notification
</h3>

<a href="?delete_all=1"
class="btn btn-danger"
onclick="return confirm('Delete all notifications?')">

Delete All

</a>

</div>

<?php if($success!=""){ ?>

<div class="alert alert-success">
<?= $success; ?>
</div>

<?php } ?>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST">

<select name="user_id" class="form-select mb-3" required>

<option value="">
Select User
</option>

<?php while($u = $users->fetch_assoc()){ ?>

<option value="<?= $u['id']; ?>">
<?= htmlspecialchars($u['name']); ?>
</option>

<?php } ?>

</select>

<input
type="text"
name="title"
class="form-control mb-3"
placeholder="Notification Title"
required>

<textarea
name="message"
class="form-control mb-3"
rows="4"
placeholder="Write message..."
required></textarea>

<button type="submit"
name="send"
class="btn btn-danger">

<i class="fa fa-paper-plane"></i>
Send Notification

</button>

</form>

</div>

<!-- USER MESSAGES -->

<div class="card-box">

<div class="top-bar">

<h3>
<i class="fa fa-bell"></i>
Messages From Users
</h3>

</div>

<?php if($messages->num_rows > 0){ ?>

<?php while($m = $messages->fetch_assoc()){ ?>

<div class="notification-item <?= strtolower($m['status']); ?>">

<div class="left-side">

<div class="icon-box">
<i class="fa fa-bell"></i>
</div>

<div class="notification-content">

<h5>
<?= htmlspecialchars($m['title']); ?>
</h5>

<p>
<?= htmlspecialchars($m['message']); ?>
</p>

<small>
From:
<?= htmlspecialchars($m['name'] ?? 'User'); ?>
</small>

<br>

<small>
<?= date("Y-m-d h:i A",strtotime($m['created_at'])); ?>
</small>

<br>

<?php if($m['status']=="Read"){ ?>

<span class="status-badge read-badge">
Read
</span>

<?php }else{ ?>

<span class="status-badge unread-badge">
Unread
</span>

<?php } ?>

</div>

</div>

<a href="?delete=<?= $m['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete notification?')">

<i class="fa fa-trash"></i>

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