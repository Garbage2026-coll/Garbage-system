<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

/*
========================================
CHECK ID
========================================
*/

if(!isset($_GET['id'])){
    header("Location: view_collections.php");
    exit();
}

$id = intval($_GET['id']);

/*
========================================
FETCH COLLECTION
========================================
*/

$stmt = $conn->prepare("
SELECT *
FROM collections
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: view_collections.php");
    exit();
}

$row = $result->fetch_assoc();

$success = "";
$error   = "";

/*
========================================
UPDATE COLLECTION
========================================
*/

if(isset($_POST['update'])){

    $staff_id     = trim($_POST['staff_id']);
    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $amount       = trim($_POST['amount']);
    $status       = trim($_POST['status']);
    $collected_on = trim($_POST['collected_on']);

    if(
        empty($staff_id) ||
        empty($house_number) ||
        empty($owner_name) ||
        empty($amount) ||
        empty($status) ||
        empty($collected_on)
    ){

        $error = "All fields are required!";

    }else{

        $update = $conn->prepare("
        UPDATE collections
        SET
        staff_id=?,
        house_number=?,
        owner_name=?,
        amount=?,
        status=?,
        collected_on=?
        WHERE id=?
        ");

        $update->bind_param(
            "issdssi",
            $staff_id,
            $house_number,
            $owner_name,
            $amount,
            $status,
            $collected_on,
            $id
        );

        if($update->execute()){

            header("Location: view_collections.php?success=updated");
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

<title>Edit Collection</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f4f7fc;
    font-family:Segoe UI,sans-serif;
}

/* SIDEBAR */

.sidebar{
    width:250px;
    height:100vh;
    background:#fff;
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    border-right:1px solid #e5e7eb;
    z-index:1000;
}

.logo{
    text-align:center;
    padding:22px;
    font-size:28px;
    font-weight:800;
    color:#dc2626;
    border-bottom:1px solid #eee;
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

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#dc2626,#ef4444);
    color:white;
}

/* MAIN */

.main-content{
    margin-left:250px;
    padding:30px;
}

/* CARD */

.card-box{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    max-width:800px;
}

/* TITLE */

.page-title{
    margin-bottom:25px;
    font-size:30px;
    font-weight:800;
    color:#111827;
}

/* FORM */

.form-label{
    font-weight:700;
    margin-bottom:8px;
}

.form-control,
.form-select{
    border-radius:12px;
    padding:12px;
}

.btn-save{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:12px;
    font-weight:700;
    transition:0.3s;
}

.btn-save:hover{
    background:#1d4ed8;
    color:white;
}

.alert{
    border-radius:12px;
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
        padding:20px;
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

<a href="admin_dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="view_houses.php">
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

<a href="view_collections.php" class="active">
<i class="bi bi-basket"></i>
Collections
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

<!-- MAIN -->

<div class="main-content">

<div class="card-box">

<h2 class="page-title">

<i class="bi bi-pencil-square"></i>
Edit Collection

</h2>

<?php if($error){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Staff ID
</label>

<input type="number"
name="staff_id"
class="form-control"
value="<?= $row['staff_id']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
House Number
</label>

<input type="text"
name="house_number"
class="form-control"
value="<?= htmlspecialchars($row['house_number']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Owner Name
</label>

<input type="text"
name="owner_name"
class="form-control"
value="<?= htmlspecialchars($row['owner_name']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Amount
</label>

<input type="number"
step="0.01"
name="amount"
class="form-control"
value="<?= $row['amount']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Status
</label>

<select name="status"
class="form-select"
required>

<option value="Completed"
<?= ($row['status']=="Completed") ? "selected" : ""; ?>>
Completed
</option>

<option value="Pending"
<?= ($row['status']=="Pending") ? "selected" : ""; ?>>
Pending
</option>

<option value="Missed"
<?= ($row['status']=="Missed") ? "selected" : ""; ?>>
Missed
</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Collected On
</label>

<input type="date"
name="collected_on"
class="form-control"
value="<?= $row['collected_on']; ?>"
required>

</div>

</div>

<button type="submit"
name="update"
class="btn-save">

<i class="bi bi-check-circle"></i>
Update Collection

</button>

<a href="view_collections.php"
class="btn btn-secondary ms-2">

Back

</a>

</form>

</div>

</div>

</body>
</html>