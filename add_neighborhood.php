<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$error = "";

if(isset($_POST['save'])){

    $name = trim($_POST['name']);

    if(empty($name)){

        $error = "Neighborhood name is required!";

    } else {

        $stmt = $conn->prepare("
            INSERT INTO neighborhoods(name, created_at)
            VALUES(?, NOW())
        ");

        $stmt->bind_param("s",$name);

        if($stmt->execute()){

            // MARKA UU SAVE GAREEYO
            // WUXUU TOOS UGU CELINAYAA VIEW PAGE

            header("Location: view_neighborhood.php");
            exit();

        } else {

            $error = "Error : ".$conn->error;

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Neighborhood</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f4f7fc;
    font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
    width:240px;
    height:100vh;
    background:white;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #eee;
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
    color:#333;
    transition:0.3s;
    font-size:16px;
    font-weight:500;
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
    padding:35px;
}

/* TOPBAR */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.topbar h2{
    font-size:40px;
    font-weight:bold;
    color:#111827;
}

.admin-box{
    display:flex;
    align-items:center;
    gap:20px;
}

.admin-box i{
    font-size:22px;
    color:#374151;
}

.admin-profile{
    display:flex;
    align-items:center;
    gap:10px;
}

.admin-profile img{
    width:42px;
    height:42px;
    border-radius:50%;
    object-fit:cover;
}

.admin-profile span{
    font-size:16px;
    font-weight:600;
}

/* FORM BOX */

.form-box{
    background:white;
    max-width:550px;
    border-radius:20px;
    padding:30px;
    box-shadow:0 2px 10px rgba(0,0,0,0.06);
}

.form-box h3{
    margin-bottom:25px;
    font-weight:bold;
    color:#111827;
}

.form-control{
    height:50px;
    border-radius:12px;
    border:1px solid #ddd;
}

.form-control:focus{
    box-shadow:none;
    border-color:#ff1e1e;
}

.btn-save{
    background:linear-gradient(90deg,#ff1e1e,#ff4b4b);
    border:none;
    height:50px;
    border-radius:12px;
    color:white;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

.btn-save:hover{
    opacity:0.9;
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

<a href="view_users.php">
<i class="fa fa-users"></i>
Users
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

<a href="add_neighborhood.php" class="active">
<i class="fa fa-location-dot"></i>
Neighborhood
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

<h2>Add Neighborhood</h2>

<div class="admin-box">

<i class="fa fa-bell"></i>

<i class="fa fa-gear"></i>

<div class="admin-profile">

<img src="images/admin.jpeg" alt="Admin">

<span>Admin</span>

</div>

</div>

</div>

<!-- FORM -->

<div class="form-box">

<h3>Add New Neighborhood</h3>

<?php if($error){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-4">

<label class="mb-2 fw-semibold">
Neighborhood Name
</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter neighborhood name"
required>

</div>

<button type="submit" name="save" class="btn btn-save w-100">
Save Neighborhood
</button>

</form>

</div>

</div>

</body>
</html>