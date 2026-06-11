<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if(!$id){
    header("Location: view_neighborhood.php");
    exit();
}

/* FETCH DATA */

$stmt = $conn->prepare("
SELECT *
FROM neighborhoods
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

$neigh = $result->fetch_assoc();

if(!$neigh){
    echo "Neighborhood not found";
    exit();
}

/* UPDATE */

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD']=="POST"){

    $name = trim($_POST['name']);

    if(empty($name)){

        $error = "Neighborhood name is required!";

    }else{

        $update = $conn->prepare("
        UPDATE neighborhoods
        SET name=?
        WHERE id=?
        ");

        $update->bind_param("si",$name,$id);

        if($update->execute()){

            header("Location: view_neighborhood.php?success=updated");
            exit();

        }else{

            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Neighborhood</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f3f6fb;
    font-family:Segoe UI,sans-serif;
}

/* SIDEBAR */

.sidebar{
    width:240px;
    height:100vh;
    background:#fff;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #e5e7eb;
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
    color:#374151;
    transition:0.3s;
    font-size:15px;
    font-weight:600;
}

.sidebar a i{
    width:22px;
    font-size:18px;
}

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#dc2626,#ef4444);
    color:white;
}

/* MAIN */

.main{
    margin-left:240px;
    padding:40px;
}

/* CARD */

.edit-card{
    background:#fff;
    max-width:600px;
    border-radius:22px;
    padding:35px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.edit-title{
    font-size:34px;
    font-weight:800;
    color:#111827;
    margin-bottom:25px;
}

/* FORM */

.form-label{
    font-weight:700;
    margin-bottom:10px;
    color:#374151;
}

.form-control{
    height:55px;
    border-radius:14px;
    font-size:16px;
}

.form-control:focus{
    border-color:#dc2626;
    box-shadow:0 0 0 0.15rem rgba(220,38,38,0.2);
}

/* BUTTONS */

.btn-update{
    background:linear-gradient(90deg,#dc2626,#ef4444);
    color:white;
    border:none;
    height:55px;
    border-radius:14px;
    font-size:17px;
    font-weight:700;
    width:100%;
    transition:0.3s;
}

.btn-update:hover{
    opacity:0.9;
    color:white;
}

.btn-back{
    background:#6b7280;
    color:white;
    border:none;
    height:55px;
    border-radius:14px;
    font-size:17px;
    font-weight:700;
    width:100%;
    margin-top:15px;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
}

.btn-back:hover{
    background:#4b5563;
    color:white;
}

/* ALERT */

.alert{
    border-radius:12px;
    font-weight:600;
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

    .edit-card{
        max-width:100%;
    }

    .edit-title{
        font-size:28px;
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

<a href="add_neighborhood.php">
<i class="fa fa-location-dot"></i>
Add Neighborhood
</a>

<a href="view_neighborhood.php" class="active">
<i class="fa fa-map"></i>
View Neighborhoods
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="edit-card">

<h2 class="edit-title">

<i class="fa fa-pen-to-square"></i>
Edit Neighborhood

</h2>

<?php if($error){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-4">

<label class="form-label">
Neighborhood Name
</label>

<input
type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($neigh['name']); ?>"
required>

</div>

<button
type="submit"
class="btn btn-update">

<i class="fa fa-save"></i>
Update Neighborhood

</button>

<a href="view_neighborhood.php"
class="btn-back">

<i class="fa fa-arrow-left"></i>
&nbsp; Back

</a>

</form>

</div>

</div>

</body>
</html>