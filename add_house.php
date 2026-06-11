<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// SAVE HOUSE
if(isset($_POST['save'])){

    $house_number   = strtoupper(trim($_POST['house_number']));
    $owner_name     = trim($_POST['owner_name']);
    $phone          = trim($_POST['phone']);
    $neighborhood_id = intval($_POST['neighborhood_id']);

    // CHECK DUPLICATE
    $check = $conn->prepare("
    SELECT id
    FROM houses
    WHERE house_number=?
    ");

    $check->bind_param(
    "s",
    $house_number
    );

    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){

        $error = "House number already exists!";

    } else {

        $stmt = $conn->prepare("
        INSERT INTO houses(
        house_number,
        owner_name,
        phone,
        neighborhood_id
        ) VALUES(?,?,?,?)
        ");

        $stmt->bind_param(
        "sssi",
        $house_number,
        $owner_name,
        $phone,
        $neighborhood_id
        );

        if($stmt->execute()){

            $success = "House added successfully!";

        } else {

            $error = "Error adding house!";

        }

        $stmt->close();
    }

    $check->close();
}

// FETCH NEIGHBORHOODS
$neighborhoods = $conn->query("
SELECT *
FROM neighborhoods
ORDER BY name ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add House</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
    width:250px;
    height:100vh;
    background:white;
    position:fixed;
    top:0;
    left:0;
    border-right:1px solid #ddd;
    overflow-y:auto;
    z-index:1000;
}

.logo{
    text-align:center;
    padding:20px;
    font-size:24px;
    font-weight:bold;
    color:#dc3545;
    border-bottom:1px solid #eee;
}

.sidebar a{
    display:block;
    padding:13px 20px;
    color:#333;
    text-decoration:none;
    margin:5px 10px;
    border-radius:10px;
    transition:0.3s;
    font-size:15px;
}

.sidebar a:hover,
.sidebar a.active{
    background:#dc3545;
    color:white;
}

/* MAIN */

.main-content{
    margin-left:250px;
    padding:25px;
}

/* CARD */

.card-box{
    max-width:650px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* FORM */

.form-control,
.form-select{
    height:45px;
    border-radius:10px;
    margin-bottom:15px;
}

.btn{
    border-radius:10px;
    padding:10px 20px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
<i class="bi bi-trash"></i> GMS
</div>

<a href="admin_dashboard.php">
<i class="bi bi-speedometer2"></i>
 Dashboard
</a>



<a href="view_houses.php" class="active">
<i class="bi bi-house"></i>
 Houses
</a>

<a href="view_staff.php">
<i class="bi bi-person-badge"></i>
 Staff
</a>

<a href="view_vehicles.php">
<i class="bi bi-truck"></i>
 Vehicles
</a>

<a href="view_payments.php">
<i class="bi bi-cash-stack"></i>
 Payments
</a>

<a href="view_complaints.php">
<i class="bi bi-chat-left-text"></i>
 Complaints
</a>

<a href="view_schedule.php">
<i class="bi bi-calendar-week"></i>
 Schedule
</a>

<a href="view_reports.php">
<i class="bi bi-bar-chart"></i>
 Reports
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
 Logout
</a>

</div>

<!-- MAIN CONTENT -->

<div class="main-content">

<div class="card-box">

<h3 class="mb-4">
<i class="bi bi-house-add"></i>
 Add New House
</h3>

<?php if($success){ ?>

<div class="alert alert-success">
<?php echo $success; ?>
</div>

<?php } ?>

<?php if($error){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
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
placeholder="Enter house number"
required>

</div>

<div class="mb-3">

<label class="form-label">
Owner Name
</label>

<input type="text"
name="owner_name"
class="form-control"
placeholder="Enter owner name"
required>

</div>

<div class="mb-3">

<label class="form-label">
Phone Number
</label>

<input type="text"
name="phone"
class="form-control"
placeholder="Enter phone number">

</div>

<div class="mb-3">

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

<option value="<?php echo $row['id']; ?>">

<?php echo htmlspecialchars($row['name']); ?>

</option>

<?php } ?>

</select>

</div>

<button type="submit"
name="save"
class="btn btn-danger">

<i class="bi bi-check-circle"></i>
 Save House

</button>

<a href="view_houses.php"
class="btn btn-dark">

Back

</a>

</form>

</div>

</div>

</body>
</html>