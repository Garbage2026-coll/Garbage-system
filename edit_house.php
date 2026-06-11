<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

/* HOUSE ID */

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_houses.php");
    exit();
}

$house_id = intval($_GET['id']);

/* FETCH HOUSE */

$stmt = $conn->prepare("
SELECT *
FROM houses
WHERE id=?
");

$stmt->bind_param("i",$house_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: view_houses.php");
    exit();
}

$house = $result->fetch_assoc();
$stmt->close();

/* FETCH NEIGHBORHOODS */

$neighborhoods = $conn->query("
SELECT *
FROM neighborhoods
ORDER BY name ASC
");

/* UPDATE */

if(isset($_POST['update'])){

    $house_number   = strtoupper(trim($_POST['house_number']));
    $owner_name     = trim($_POST['owner_name']);
    $phone          = trim($_POST['phone']);
    $neighborhood_id = intval($_POST['neighborhood_id']);

    /* CHECK DUPLICATE */

    $check = $conn->prepare("
    SELECT id
    FROM houses
    WHERE house_number=? AND id != ?
    ");

    $check->bind_param("si",$house_number,$house_id);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){

        $error = "House number already exists!";

    }else{

        $update = $conn->prepare("
        UPDATE houses
        SET
        house_number=?,
        owner_name=?,
        phone=?,
        neighborhood_id=?
        WHERE id=?
        ");

        $update->bind_param(
            "sssii",
            $house_number,
            $owner_name,
            $phone,
            $neighborhood_id,
            $house_id
        );

        if($update->execute()){

            /* UPDATE PAYMENTS */

            $pay = $conn->prepare("
            UPDATE payments
            SET
            house_number=?,
            owner_name=?
            WHERE house_number=? AND owner_name=?
            ");

            $pay->bind_param(
                "ssss",
                $house_number,
                $owner_name,
                $house['house_number'],
                $house['owner_name']
            );

            $pay->execute();
            $pay->close();

            $success = "House updated successfully!";

            /* REFRESH */

            $house['house_number']   = $house_number;
            $house['owner_name']     = $owner_name;
            $house['phone']          = $phone;
            $house['neighborhood_id']= $neighborhood_id;

        }else{

            $error = "Error updating house!";

        }

        $update->close();
    }

    $check->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit House</title>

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
    background:#f5f6fa;
    font-family:Segoe UI;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:#fff;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #eee;
}

.logo{
    padding:25px;
    font-size:42px;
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
    background:linear-gradient(90deg,#ff0000,#ff3d3d);
    color:white;
}

/* MAIN */

.main{
    margin-left:260px;
    padding:40px;
}

/* TOPBAR */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.topbar h1{
    font-size:42px;
    font-weight:bold;
}

.admin-box{
    display:flex;
    align-items:center;
    gap:20px;
}

.admin-box i{
    font-size:22px;
}

.admin-profile{
    display:flex;
    align-items:center;
    gap:10px;
}

.admin-profile img{
    width:45px;
    height:45px;
    border-radius:50%;
}

/* CARD */

.form-card{
    background:white;
    border-radius:20px;
    padding:35px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    max-width:700px;
}

.form-card h3{
    font-size:32px;
    font-weight:bold;
    margin-bottom:25px;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control,
.form-select{
    height:52px;
    border-radius:12px;
    font-size:16px;
}

.btn-update{
    background:linear-gradient(90deg,#f59e0b,#f97316);
    border:none;
    color:white;
    height:52px;
    border-radius:12px;
    font-size:18px;
    font-weight:bold;
    transition:0.3s;
}

.btn-update:hover{
    opacity:0.9;
    color:white;
}

/* MOBILE */

@media(max-width:900px){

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
        gap:15px;
        align-items:flex-start;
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

<a href="view_users.php">
<i class="fa fa-users"></i> Users
</a>

<a href="view_houses.php" class="active">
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

<!-- TOPBAR -->

<div class="topbar">

<h1>Edit House</h1>

<div class="admin-box">

<i class="fa fa-bell"></i>

<i class="fa fa-gear"></i>

<div class="admin-profile">

<img src="images/admin.png" alt="admin">

<span>Admin</span>

</div>

</div>

</div>

<!-- FORM -->

<div class="form-card">

<h3>Update House Information</h3>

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
House Number
</label>

<input type="text"
name="house_number"
class="form-control"
required
value="<?= htmlspecialchars($house['house_number']); ?>">

</div>

<div class="mb-3">

<label class="form-label">
Owner Name
</label>

<input type="text"
name="owner_name"
class="form-control"
required
value="<?= htmlspecialchars($house['owner_name']); ?>">

</div>

<div class="mb-3">

<label class="form-label">
Phone
</label>

<input type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($house['phone']); ?>">

</div>

<div class="mb-4">

<label class="form-label">
Neighborhood
</label>

<select name="neighborhood_id"
class="form-select"
required>

<option value="">
-- Select Neighborhood --
</option>

<?php while($row = $neighborhoods->fetch_assoc()){ ?>

<option value="<?= $row['id']; ?>"
<?= ($house['neighborhood_id']==$row['id']) ? 'selected' : ''; ?>>

<?= htmlspecialchars($row['name']); ?>

</option>

<?php } ?>

</select>

</div>

<button type="submit"
name="update"
class="btn btn-update w-100">

Update House

</button>

</form>

</div>

</div>

</body>
</html>