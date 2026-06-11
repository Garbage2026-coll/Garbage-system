<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error   = "";

/*
==================================
TABLE : users
==================================
id
name
email
telephone
location
password
created_at
==================================
*/

// CHECK ID
if(!isset($_GET['id'])){
    header("Location: view_users.php");
    exit();
}

$id = intval($_GET['id']);

// FETCH USER
$stmt = $conn->prepare("
    SELECT *
    FROM users
    WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: view_users.php");
    exit();
}

$user = $result->fetch_assoc();

$stmt->close();


// UPDATE USER
if(isset($_POST['save'])){

    $name      = trim($_POST['name']);
    $email     = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $location  = trim($_POST['location']);

    if(
        empty($name) ||
        empty($email) ||
        empty($telephone) ||
        empty($location)
    ){

        $error = "All fields are required!";

    }else{

        $stmt = $conn->prepare("
            UPDATE users
            SET
            name=?,
            email=?,
            telephone=?,
            location=?
            WHERE id=?
        ");

        $stmt->bind_param(
            "ssssi",
            $name,
            $email,
            $telephone,
            $location,
            $id
        );

        if($stmt->execute()){

            $success = "User Updated Successfully!";

            // REFRESH DATA
            $user['name']      = $name;
            $user['email']     = $email;
            $user['telephone'] = $telephone;
            $user['location']  = $location;

        }else{

            $error = "Database Error!";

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

<title>Edit User</title>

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
    font-size:38px;
    font-weight:bold;
    color:#ff1e1e;
    line-height:1;
}

.logo span{
    display:block;
    font-size:17px;
    color:#777;
    margin-top:8px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 20px;
    margin:8px 12px;
    border-radius:14px;
    text-decoration:none;
    color:#333;
    transition:0.3s;
    font-size:17px;
}

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#ff1e1e,#ff4d4d);
    color:white;
}

/* MAIN */

.main{
    margin-left:240px;
    padding:35px;
}

/* CARD */

.card-box{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    max-width:700px;
    margin:auto;
}

.title{
    text-align:center;
    margin-bottom:25px;
    font-size:32px;
    font-weight:bold;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control{
    height:50px;
    border-radius:12px;
}

textarea.form-control{
    height:100px;
}

.btn-success{
    height:50px;
    border-radius:12px;
    font-size:17px;
    font-weight:bold;
    border:none;
    background:#16a34a;
}

.btn-success:hover{
    background:#15803d;
}

.btn-dark{
    height:50px;
    border-radius:12px;
    font-size:17px;
    font-weight:bold;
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
<i class="fa fa-home"></i> Dashboard
</a>

<a href="view_users.php" class="active">
<i class="fa fa-users"></i> Users
</a>

<a href="view_houses.php">
<i class="fa fa-house"></i> Houses
</a>

<a href="view_staff.php">
<i class="fa fa-user-tie"></i> Staff
</a>

<a href="view_vehicles.php">
<i class="fa fa-truck"></i> Vehicles
</a>

<a href="view_payments.php">
<i class="fa fa-money-bill"></i> Payments
</a>

<a href="view_collections.php">
<i class="fa fa-coins"></i> Collections
</a>

<a href="view_complaints.php">
<i class="fa fa-comment"></i> Complaints
</a>

<a href="view_schedule.php">
<i class="fa fa-calendar"></i> Schedule
</a>

<a href="view_reports.php">
<i class="fa fa-chart-column"></i> Reports
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i> Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="card-box">

<h2 class="title">

<i class="fa fa-user-pen"></i>
 Edit User

</h2>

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

<!-- NAME -->

<div class="mb-3">

<label class="form-label">
Full Name
</label>

<input type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($user['name']); ?>"
required>

</div>

<!-- EMAIL -->

<div class="mb-3">

<label class="form-label">
Email
</label>

<input type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($user['email']); ?>"
required>

</div>

<!-- PHONE -->

<div class="mb-3">

<label class="form-label">
Phone
</label>

<input type="text"
name="telephone"
class="form-control"
value="<?= htmlspecialchars($user['telephone']); ?>"
required>

</div>

<!-- ADDRESS -->

<div class="mb-3">

<label class="form-label">
Address
</label>

<textarea
name="location"
class="form-control"
required><?= htmlspecialchars($user['location']); ?></textarea>

</div>

<!-- BUTTON -->

<button type="submit"
name="save"
class="btn btn-success w-100">

<i class="fa fa-save"></i>
 Update User

</button>

<a href="view_users.php"
class="btn btn-dark w-100 mt-3">

<i class="fa fa-arrow-left"></i>
 Back

</a>

</form>

</div>

</div>

</body>
</html>