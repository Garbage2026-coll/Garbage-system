<?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Marka foomka la submit gareeyo
if(isset($_POST['save'])){
    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $description  = trim($_POST['description']);
    $status       = $_POST['status'];

    if(empty($house_number) || empty($owner_name) || empty($description) || empty($status)){
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO complaints (house_number, owner_name, description, status, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $house_number, $owner_name, $description, $status);

        if($stmt->execute()){
            $success = "Complaint added successfully!";
        } else {
            $error = "Database error: ".$conn->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<h3>Add Complaint</h3>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>House Number</label>
        <input type="text" name="house_number" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Owner Name</label>
        <input type="text" name="owner_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="Pending">Pending</option>
            <option value="Resolved">Resolved</option>
        </select>
    </div>
    <button type="submit" name="save" class="btn btn-primary w-100">Add Complaint</button>
</form>

<div class="mt-3">
    <a href="view_complaints.php" class="btn btn-secondary">View Complaints</a>
</div>

</div>
</body>
</html>  add_complaint                                                                           <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Marka foomka la submit-gareeyo
if(isset($_POST['save'])){
    $house_number = strtoupper(trim($_POST['house_number'])); // Halkan bedelka
    $owner_name = trim($_POST['owner_name']);
    $phone = trim($_POST['phone']);
    $neighborhood_id = $_POST['neighborhood_id'];

    // Hubi haddii house_number uu hore u jiro
    $check = $conn->prepare("SELECT id FROM houses WHERE house_number=?");
    $check->bind_param("s", $house_number);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $error = "House number already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO houses (house_number, owner_name, phone, neighborhood_id) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi", $house_number, $owner_name, $phone, $neighborhood_id);

        if($stmt->execute()){
            $success = "House added successfully!";
        } else {
            $error = "Error adding house: " . $stmt->error;
        }
        $stmt->close();
    }
    $check->close();
}

// Soo qaado dhammaan neighborhoods ka jira database
$neighborhoods = $conn->query("SELECT * FROM neighborhoods ORDER BY name ASC");
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5>Add New House</h5>
                </div>
                <div class="card-body">

                    <?php if($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>

                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">House Number</label>
                            <input type="text" name="house_number" class="form-control" required placeholder="Enter house number">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="owner_name" class="form-control" required placeholder="Enter owner name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="Optional">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Neighborhood</label>
                            <select name="neighborhood_id" class="form-select" required>
                                <option value="">-- Select Neighborhood --</option>
                                <?php while($row = $neighborhoods->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="save" class="btn btn-success">Save House</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>      add_house.php                                                                                                <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

if(isset($_POST['save'])){
    $name = trim($_POST['name']);

    if(empty($name)){
        $error = "Neighborhood name is required!";
    } else {
        // Query saxan oo la jaanqaadaya database-ka
        $stmt = $conn->prepare("INSERT INTO neighborhoods (name, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $name);

        if($stmt->execute()){
            $success = "Neighborhood added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }

        $stmt->close();
    }
}

$page_title = "Add Neighborhood";
include("header.php");
?>

<div class="container py-5" style="max-width:500px;">
    <h3 class="mb-4 text-center">Add Neighborhood</h3>

    <?php if($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <label>Neighborhood Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button type="submit" name="save" class="btn btn-success w-100">Save Neighborhood</button>
    </form>
</div>

<script>
(function(){
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form){
        form.addEventListener('submit', function(event){
            if(!form.checkValidity()){
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>

<?php include("footer.php"); ?>    add_neighborhood.php                                                                            <?php
session_start();
require_once("db.php");

// Hubi in admin login yahay
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Handle form submit
if(isset($_POST['save'])){

    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $amount       = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];
    $status       = $_POST['status'];

    // Hubi in fields aan banaanayn
    if(empty($house_number) || empty($owner_name) || empty($amount) || empty($payment_date) || empty($status)){
        $error = "All fields are required!";
    } else {

        // Insert payment directly
        $stmt = $conn->prepare("
            INSERT INTO payments (house_number, owner_name, amount, payment_date, status, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("ssdss", $house_number, $owner_name, $amount, $payment_date, $status);

        if($stmt->execute()){
            $success = "Payment added successfully!";
        } else {
            $error = "Error: ".$stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f4f4;}
.container{
    max-width:500px;
    background:#fff;
    padding:30px;
    margin-top:50px;
    border-radius:10px;
}
</style>
</head>
<body>

<div class="container">
<h3 class="text-center mb-4">Add Payment</h3>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

    <div class="mb-3">
        <label>House Number</label>
        <input type="text" name="house_number" class="form-control" 
               value="<?= isset($house_number) ? htmlspecialchars($house_number) : '' ?>" 
               placeholder="Enter house number" required>
    </div>

    <div class="mb-3">
        <label>Owner Name</label>
        <input type="text" name="owner_name" class="form-control" 
               value="<?= isset($owner_name) ? htmlspecialchars($owner_name) : '' ?>" 
               placeholder="Enter owner name" required>
    </div>

    <div class="mb-3">
        <label>Amount</label>
        <input type="number" step="0.01" name="amount" class="form-control" 
               value="<?= isset($amount) ? $amount : '' ?>" required>
    </div>

    <div class="mb-3">
        <label>Payment Date</label>
        <input type="date" name="payment_date" class="form-control" 
               value="<?= isset($payment_date) ? $payment_date : '' ?>" required>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="">-- Select Status --</option>
            <option value="Pending" <?= (isset($status) && $status=="Pending") ? "selected" : "" ?>>Pending</option>
            <option value="Paid" <?= (isset($status) && $status=="Paid") ? "selected" : "" ?>>Paid</option>
        </select>
    </div>

    <button type="submit" name="save" class="btn btn-success w-100">
        Save Payment
    </button>

</form>
</div>

</body>
</html> add_payment.php                                                                                                         <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

/* Fetch neighborhoods (kuwa aan wali schedule lahayn) */
$neighborhoods = $conn->query("
    SELECT n.* FROM neighborhoods n
    LEFT JOIN schedules s ON n.id = s.neighborhood_id
    WHERE s.id IS NULL
");

/* Fetch vehicles */
$vehicles = $conn->query("SELECT * FROM vehicles");

if(isset($_POST['add_schedule'])){

    $neighborhood_id = intval($_POST['neighborhood_id']);
    $vehicle_id      = intval($_POST['vehicle_id']);
    $day_of_week     = $_POST['day_of_week'];
    $shift           = $_POST['shift'];

    if(empty($neighborhood_id) || empty($vehicle_id)){
        $error = "All fields are required!";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO schedules (neighborhood_id, vehicle_id, day_of_week, shift) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $neighborhood_id, $vehicle_id, $day_of_week, $shift);

        if($stmt->execute()){
            $success = "Weekly Schedule Added Successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Weekly Schedule</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width:600px;">
<h3 class="text-center mb-4">Add Weekly Schedule</h3>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<!-- Neighborhood -->
<div class="mb-3">
<label>Neighborhood</label>
<select name="neighborhood_id" class="form-control" required>
<option value="">Select</option>
<?php while($row = $neighborhoods->fetch_assoc()): ?>
<option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
<?php endwhile; ?>
</select>
</div>

<!-- Vehicle -->
<div class="mb-3">
<label>Vehicle</label>
<select name="vehicle_id" class="form-control" required>
<option value="">Select</option>
<?php while($v = $vehicles->fetch_assoc()): ?>
<option value="<?= $v['id']; ?>">
    <?= $v['vehicle_name']; ?> - <?= $v['vehicle_number']; ?>
</option>
<?php endwhile; ?>
</select>
</div>

<!-- Day -->
<div class="mb-3">
<label>Day of Week</label>
<select name="day_of_week" class="form-control" required>
<option>Saturday</option>
<option>Sunday</option>
<option>Monday</option>
<option>Tuesday</option>
<option>Wednesday</option>
<option>Thursday</option>
<option>Friday</option>
</select>
</div>

<!-- Shift -->
<div class="mb-3">
<label>Shift</label>
<select name="shift" class="form-control" required>
<option>Morning</option>
<option>Afternoon</option>
<option>Night</option>
</select>
</div>

<button type="submit" name="add_schedule" class="btn btn-success w-100">
Save Schedule
</button>

<a href="admin_dashboard.php" class="btn btn-secondary w-100 mt-2">
Back
</a>

</form>
</div>

</body>
</html>   add_schedul.php                                                                                           <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

$success = "";
$error = "";

if(isset($_POST['save'])){

    $name   = trim($_POST['name']);
    $phone  = trim($_POST['phone']);
    $role   = trim($_POST['role']);
    $salary = floatval($_POST['salary']);

    if(empty($name) || empty($role) || $salary <= 0){
        $error = "Name, Role and Salary are required!";
    } else {

        // 1️⃣ Insert staff
        $stmt = $conn->prepare("INSERT INTO staff (name, phone, role, salary) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $name, $phone, $role, $salary);

        if($stmt->execute()){
            $new_staff_id = $conn->insert_id; // ID-ga staff cusub

            // 2️⃣ Auto create invoice (Monthly Salary)
            $stmt2 = $conn->prepare("INSERT INTO staff_invoices (staff_id, amount, description, status) VALUES (?, ?, ?, ?)");
            $desc = "Monthly Salary";
            $status = "Pending";
            $stmt2->bind_param("idss", $new_staff_id, $salary, $desc, $status);
            $stmt2->execute();
            $stmt2->close();

            $success = "Staff added successfully with default invoice!";
        } else {
            $error = "Error adding staff: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Staff</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">

        <div class="card-header bg-success text-white rounded-top-4">
            <h4><i class="bi bi-person-plus-fill"></i> Add Staff</h4>
        </div>

        <div class="card-body">

            <?php if($success){ ?><div class="alert alert-success"><?= $success; ?></div><?php } ?>
            <?php if($error){ ?><div class="alert alert-danger"><?= $error; ?></div><?php } ?>

            <form method="POST">

                <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

                <input type="text" name="phone" class="form-control mb-3" placeholder="Phone">

                <select name="role" class="form-control mb-3" required>
                    <option value="">Select Role</option>
                    <option>Driver</option>
                    <option>Collector</option>
                    <option>Supervisor</option>
                    <option>Manager</option>
                </select>

                <input type="number" name="salary" class="form-control mb-3" placeholder="Salary" required>

                <button class="btn btn-success w-100" name="save">Save</button>

            </form>
        </div>
    </div>
</div>

</body>
</html>  add_staff.php                                                                                                                 <?php
session_start();
require_once("db.php"); // hubi in db.php uu ku xiran yahay tawfiqqgcs_system

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

if(isset($_POST['save'])){
    $vehicle_name = trim($_POST['vehicle_name']);
    $vehicle_number = trim($_POST['vehicle_number']); // plate number
    $capacity = intval($_POST['capacity']);

    // 1️⃣ Hubi in input faaruq ma aha
    if($vehicle_name === "" || $vehicle_number === "" || $capacity <= 0){
        $error = "All fields are required and capacity must be greater than 0.";
    } else {
        // 2️⃣ Hubi in plate number horey u jirin
        $stmt_check = $conn->prepare("SELECT id FROM vehicles WHERE vehicle_number = ?");
        $stmt_check->bind_param("s", $vehicle_number);
        $stmt_check->execute();
        $stmt_check->store_result();

        if($stmt_check->num_rows > 0){
            $error = "Plate number already exists!";
        } else {
            // 3️⃣ Haddii sax, ku dar database
            $stmt = $conn->prepare("INSERT INTO vehicles (vehicle_name, vehicle_number, capacity) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $vehicle_name, $vehicle_number, $capacity);

            if($stmt->execute()){
                $success = "Vehicle added successfully!";
            } else {
                $error = "Database error: " . $conn->error;
            }
            $stmt->close();
        }

        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Vehicle</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h4 class="mb-0"><i class="bi bi-truck-front-fill"></i> Add Vehicle</h4>
        </div>
        <div class="card-body p-4">

            <?php if($success) { ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php } elseif($error) { ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <form method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label>Vehicle Name</label>
                    <input type="text" name="vehicle_name" class="form-control" required>
                    <div class="invalid-feedback">Enter vehicle name.</div>
                </div>
                <div class="mb-3">
                    <label>Vehicle Number (Plate Number)</label>
                    <input type="text" name="vehicle_number" class="form-control" required>
                    <div class="invalid-feedback">Enter vehicle number.</div>
                </div>
                <div class="mb-3">
                    <label>Capacity (kg)</label>
                    <input type="number" name="capacity" class="form-control" min="1" required>
                    <div class="invalid-feedback">Enter capacity greater than 0.</div>
                </div>
                <button type="submit" name="save" class="btn btn-primary w-100">Add Vehicle</button>
            </form>

        </div>
    </div>
</div>

<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms).forEach(function(form){
    form.addEventListener('submit', function(event){
      if(!form.checkValidity()){
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();
</script>

</body>
</html>  add_vehicle.php                                                                                                                                  <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

function getCount($conn,$query){
    $r=$conn->query($query);
    if($r && $row=$r->fetch_assoc()){
        return $row['total'] ?? 0;
    }
    return 0;
}

/* -----------------------------
   COUNTS
----------------------------- */
$counts=[
    'neigh'=>getCount($conn,"SELECT COUNT(*) as total FROM neighborhoods"),
    'houses'=>getCount($conn,"SELECT COUNT(*) as total FROM houses"),
    'staff'=>getCount($conn,"SELECT COUNT(*) as total FROM staff"),
    'veh'=>getCount($conn,"SELECT COUNT(*) as total FROM vehicles"),
    'collections'=>getCount($conn,"SELECT COUNT(*) as total FROM collections"),
    'complaints'=>getCount($conn,"SELECT COUNT(*) as total FROM complaints"),
    'schedules'=>getCount($conn,"SELECT COUNT(*) as total FROM schedules"),
    'pay'=>getCount($conn,"SELECT IFNULL(SUM(amount),0) as total FROM payments WHERE status='Paid'")
];

/* -----------------------------
   CHART DATA
----------------------------- */
$collectionData = $conn->query("SELECT status, COUNT(*) as total FROM collections GROUP BY status");

$chartLabels=[]; 
$chartValues=[]; 
$chartColors=[];

$colorMap=[
    'completed'=>'#16a34a',
    'pending'=>'#f59e0b',
    'missed'=>'#dc2626'
];

if($collectionData){
    while($c=$collectionData->fetch_assoc()){
        $chartLabels[] = ucfirst($c['status']);
        $chartValues[] = $c['total'];
        $chartColors[] = $colorMap[strtolower($c['status'])] ?? '#6b7280';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#f4f6f9;
}

/* SIDEBAR */
.sidebar{
    width:230px;
    height:100vh;
    position:fixed;
    background:#d32f2f;
    color:white;
    padding-top:40px;
}

.sidebar h4{
    margin-bottom:20px;
}

.sidebar a{
    display:block;
    padding:10px 20px;
    color:white;
    text-decoration:none;
    margin-top:5px;
}

.sidebar a:hover{
    background:#b71c1c;
}

/* MAIN */
.main{
    margin-left:240px;
    padding:25px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(170px,1fr));
    gap:10px;
    margin-top:10px;
    margin-bottom:20px;
}

.card-box{
    background:white;
    padding:12px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}

.icon-circle{
    width:40px;height:40px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:6px;
    font-size:18px;
    color:white;
}

.blue{background:#2563eb;}
.green{background:#16a34a;}
.orange{background:#f59e0b;}
.gray{background:#6b7280;}
.red{background:#dc2626;}
.purple{background:#7c3aed;}

.card-box h5{
    font-size:13px;
    color:#555;
}

.number{
    font-size:18px;
    font-weight:bold;
}

.actions a{
    display:inline-block;
    padding:3px 8px;
    font-size:12px;
    border:1px solid #ccc;
    border-radius:5px;
    text-decoration:none;
    margin:2px;
}

.actions a:hover{
    background:#d32f2f;
    color:white;
}

/* BOX */
.box{
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h4 class="text-center">Tawfiiq GCS</h4>

<a href="admin_dashboard.php">Dashboard</a>
<a href="view_houses.php">Houses</a>
<a href="view_payments.php">Payments</a>
<a href="view_staff.php">Staff</a>
<a href="view_vehicles.php">Vehicles</a>
<a href="view_complaints.php">Complaints</a>
<a href="view_neighborhoods.php">Neighborhoods</a>
<a href="collections.php">Collections</a>
<a href="report.php">Reports</a>
<a href="logout.php">Logout</a>

</div>

<!-- MAIN -->
<div class="main">

<h4>Dashboard</h4>

<!-- CARDS -->
<div class="cards">

<div class="card-box">
<div class="icon-circle blue"><i class="bi bi-house"></i></div>
<h5>Houses</h5>
<div class="number"><?= $counts['houses'] ?></div>
<div class="actions">
<a href="add_house.php">Add</a>
<a href="view_houses.php">View</a>
</div>
</div>

<div class="card-box">
<div class="icon-circle green"><i class="bi bi-people"></i></div>
<h5>Staff</h5>
<div class="number"><?= $counts['staff'] ?></div>
<div class="actions">
<a href="add_staff.php">Add</a>
<a href="view_staff.php">View</a>
</div>
</div>

<div class="card-box">
<div class="icon-circle orange"><i class="bi bi-truck"></i></div>
<h5>Vehicles</h5>
<div class="number"><?= $counts['veh'] ?></div>
<div class="actions">
<a href="add_vehicle.php">Add</a>
<a href="view_vehicles.php">View</a>
</div>
</div>

<div class="card-box">
<div class="icon-circle gray"><i class="bi bi-building"></i></div>
<h5>Neighborhoods</h5>
<div class="number"><?= $counts['neigh'] ?></div>
<div class="actions">
<a href="add_neighborhood.php">Add</a>
<a href="view_neighborhoods.php">View</a>
</div>
</div>

<div class="card-box">
<div class="icon-circle green"><i class="bi bi-cash-stack"></i></div>
<h5>Payments</h5>
<div class="number">$<?= number_format($counts['pay'],2) ?></div>
<div class="actions">
<a href="add_payment.php">Add</a>
<a href="view_payments.php">View</a>
</div>
</div>

<div class="card-box">
<div class="icon-circle blue"><i class="bi bi-calendar-check"></i></div>
<h5>Collections</h5>
<div class="number"><?= $counts['collections'] ?></div>
<div class="actions">
<a href="collections.php">Add</a>
<a href="collections.php">View</a>
</div>
</div>

<div class="card-box">
<div class="icon-circle red"><i class="bi bi-exclamation-circle"></i></div>
<h5>Complaints</h5>
<div class="number"><?= $counts['complaints'] ?></div>
<div class="actions">
<a href="add_complaints.php">Add</a>
<a href="view_complaints.php">View</a>
</div>
</div>

<div class="card-box">
<div class="icon-circle purple"><i class="bi bi-calendar"></i></div>
<h5>Schedules</h5>
<div class="number"><?= $counts['schedules'] ?></div>
<div class="actions">
<a href="add_schedule.php">Add</a>
<a href="view_schedule.php">View</a>
</div>
</div>

</div>

<!-- ROW -->
<div class="row">

<div class="col-md-8">
<div class="box">
<h6>Recent Collections</h6>

<table class="table table-sm">
<tr><th>ID</th><th>Status</th><th>Date</th></tr>

<?php
$recent=$conn->query("SELECT id,status,collected_on FROM collections ORDER BY collected_on DESC LIMIT 5");

while($r=$recent->fetch_assoc()){
$badge='secondary';
if($r['status']=='Completed') $badge='success';
elseif($r['status']=='Pending') $badge='warning';
elseif($r['status']=='Missed') $badge='danger';

echo "<tr>
<td>{$r['id']}</td>
<td><span class='badge bg-$badge'>{$r['status']}</span></td>
<td>{$r['collected_on']}</td>
</tr>";
}
?>

</table>
</div>
</div>

<div class="col-md-4">
<div class="box">
<h6>Statistics</h6>
<canvas id="chart"></canvas>
</div>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'),{
type:'pie',
data:{
labels:<?= json_encode($chartLabels) ?>,
datasets:[{
data:<?= json_encode($chartValues) ?>,
backgroundColor:<?= json_encode($chartColors) ?>
}]
}
});
</script>

</body>
</html>  admin_dashboard.php                                                                                                                           <?php
session_start();
require_once("db.php");

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
        $error = "Both fields are required!";
    } else {

        $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 1){
            $admin = $result->fetch_assoc();

            if(password_verify($password, $admin['password'])){
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $username;
                header("Location: admin_dashboard.php");
                exit;
            } else {
                $error = "Invalid username or password!";
            }
        } else {
            $error = "Invalid username or password!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f4f4;">

<div class="container mt-5" style="max-width:400px; background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);">

<h3 class="text-center mb-3">Admin Login</h3>

<?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required
value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button type="submit" name="login" class="btn btn-primary w-100">Login</button>

</form>

<div class="text-center mt-3">
<a href="login_user.php">User Login</a>
</div>

</div>

</body>
</html>  admin_login.php                                                                                                                               <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = $error = "";

/* -----------------------------
   ADD COLLECTION
----------------------------- */
if(isset($_POST['save'])){
    $staff_id     = intval($_POST['staff_id']);
    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $amount       = floatval($_POST['amount']);
    $collected_on = $_POST['collected_on'];
    $status       = "Completed";

    $stmt = $conn->prepare("
        INSERT INTO collections 
        (staff_id, house_number, owner_name, amount, collected_on, status)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("issdss", $staff_id, $house_number, $owner_name, $amount, $collected_on, $status);

    if($stmt->execute()){
        $success = "Collection added successfully!";
    } else {
        $error = $stmt->error;
    }

    $stmt->close();
}

/* -----------------------------
   UPDATE COLLECTION
----------------------------- */
if(isset($_POST['update'])){
    $id           = intval($_POST['id']);
    $staff_id     = intval($_POST['staff_id']);
    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $amount       = floatval($_POST['amount']);
    $collected_on = $_POST['collected_on'];
    $status       = $_POST['status'];

    $stmt = $conn->prepare("
        UPDATE collections 
        SET staff_id=?, house_number=?, owner_name=?, amount=?, collected_on=?, status=?
        WHERE id=?
    ");

    $stmt->bind_param("issdssi", $staff_id, $house_number, $owner_name, $amount, $collected_on, $status, $id);

    if($stmt->execute()){
        $success = "Collection updated successfully!";
    } else {
        $error = $stmt->error;
    }

    $stmt->close();
}

/* -----------------------------
   DELETE
----------------------------- */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM collections WHERE id=$id");
    $success = "Collection deleted successfully!";
}

/* -----------------------------
   EDIT LOAD
----------------------------- */
$edit_row = null;
if(isset($_GET['edit'])){
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM collections WHERE id=$id LIMIT 1");
    if($res->num_rows > 0){
        $edit_row = $res->fetch_assoc();
    }
}

/* -----------------------------
   FETCH STAFF
----------------------------- */
$staff_list = $conn->query("SELECT id, name FROM staff");

/* -----------------------------
   FETCH COLLECTIONS
----------------------------- */
$collections = $conn->query("
    SELECT c.*, s.name AS staff_name
    FROM collections c
    JOIN staff s ON c.staff_id = s.id
    ORDER BY c.collected_on DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Collections</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h3>Collections</h3>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<!-- FORM -->
<form method="POST" class="mb-4">

<input type="hidden" name="id" value="<?= $edit_row['id'] ?? '' ?>">

<div class="mb-3">
<label>Staff</label>
<select name="staff_id" class="form-control" required>
<option value="">-- Select Staff --</option>
<?php while($s = $staff_list->fetch_assoc()): ?>
<option value="<?= $s['id'] ?>"
<?= (isset($edit_row) && $edit_row['staff_id']==$s['id'])?'selected':'' ?>>
<?= htmlspecialchars($s['name']) ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label>House Number</label>
<input type="text" name="house_number" class="form-control" required
value="<?= $edit_row['house_number'] ?? '' ?>">
</div>

<div class="mb-3">
<label>Owner Name</label>
<input type="text" name="owner_name" class="form-control" required
value="<?= $edit_row['owner_name'] ?? '' ?>">
</div>

<div class="mb-3">
<label>Amount</label>
<input type="number" step="0.01" name="amount" class="form-control" required
value="<?= $edit_row['amount'] ?? '' ?>">
</div>

<div class="mb-3">
<label>Collected On</label>
<input type="date" name="collected_on" class="form-control" required
value="<?= $edit_row['collected_on'] ?? '' ?>">
</div>

<?php if($edit_row): ?>
<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option value="Completed" <?= $edit_row['status']=='Completed'?'selected':'' ?>>Completed</option>
<option value="Pending" <?= $edit_row['status']=='Pending'?'selected':'' ?>>Pending</option>
<option value="Missed" <?= $edit_row['status']=='Missed'?'selected':'' ?>>Missed</option>
</select>
</div>
<?php endif; ?>

<button type="submit" name="<?= $edit_row?'update':'save' ?>" class="btn btn-<?= $edit_row?'warning':'primary' ?> w-100">
<?= $edit_row?'Update Collection':'Add Collection' ?>
</button>

<?php if($edit_row): ?>
<a href="collections.php" class="btn btn-secondary w-100 mt-2">Cancel Edit</a>
<?php endif; ?>

</form>

<!-- TABLE -->
<table class="table table-bordered bg-white">
<thead>
<tr>
<th>#</th>
<th>Staff</th>
<th>House</th>
<th>Owner</th>
<th>Amount</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php $i=1; while($row = $collections->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['staff_name']) ?></td>
<td><?= htmlspecialchars($row['house_number']) ?></td>
<td><?= htmlspecialchars($row['owner_name']) ?></td>
<td><?= number_format($row['amount'],2) ?></td>
<td><?= $row['collected_on'] ?></td>
<td>
<span class="badge bg-success"><?= $row['status'] ?></span>
</td>
<td>
<a href="?edit=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
<a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</body>
</html>   collections.php                                                                                                                                    <?php
require_once("db.php");

// Admin info
$username = "saara";
$password = "123"; // plain password

// Hash password sax ah
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new admin
$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if($stmt->execute()){
    echo "Admin created successfully!<br>";
    echo "Username: $username<br>";
    echo "Password: $password";
} else {
    echo "Database Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>     create_admin_saara.php                                                                                                                       body {
    padding-top: 70px;
    background-color: #f8f9fa;
}

.navbar-brand {
    font-weight: bold;
}

.table th, .table td {
    vertical-align: middle;
}

.card h3 {
    font-size: 2rem;
    margin: 0;
}     custom.css                                                                                                                                                             // Confirm delete action
$(document).on('click', '.delete-btn', function(){
    return confirm("Are you sure you want to delete this item?");
});

// Simple form validation example
$(document).ready(function(){
    $('form').submit(function(){
        let valid = true;
        $(this).find('input[required]').each(function(){
            if($(this).val() === '') valid = false;
        });
        if(!valid) alert('Please fill all required fields!');
        return valid;
    });
});    custom.js                                                                                                                                                                                                       <?php
$servername = "localhost";
$username = "root";
$password = ""; // Haddii password MySQL uu jiro, ku dar
$database = "Tawfeak"; // MAGACA SAXDA AH

// Xiriirka MySQL
$conn = new mysqli($servername, $username, $password, $database);

// Hubi xiriirka
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>     db.php                                                                                                                                                       <?php
session_start();
require_once("db.php");

// Hubi in admin uu login yahay
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Hubi id
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_houses.php");
    exit();
}

$house_id = intval($_GET['id']);

// Soo qaado house info si invoice loo tirtirayo
$stmt = $conn->prepare("SELECT * FROM houses WHERE id=?");
$stmt->bind_param("i", $house_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    // Haddii house-ka uusan jirin
    header("Location: view_houses.php");
    exit();
}

$house = $result->fetch_assoc();
$stmt->close();

// Tirtir payments (invoice) la xiriira house-kan
$stmt2 = $conn->prepare("DELETE FROM payments WHERE house_number=? AND owner_name=?");
$stmt2->bind_param("ss", $house['house_number'], $house['owner_name']);
$stmt2->execute();
$stmt2->close();

// Tirtir house-ka
$stmt3 = $conn->prepare("DELETE FROM houses WHERE id=?");
$stmt3->bind_param("i", $house_id);
$stmt3->execute();
$stmt3->close();

// Dib ugu laabo liiska guryaha
header("Location: view_houses.php");
exit();
?>   delete_house.php                                                                                                                                           <?php
session_start();
require_once("db.php");
if(!isset($_SESSION['admin_id'])) header("Location: login.php");

$id = $_GET['id'] ?? null;
if($id){
    $stmt = $conn->prepare("DELETE FROM neighborhoods WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: view_neighborhoods.php");
exit;   delete_neighbor.php                                                                                                                                                     <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Hubi payment ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_payments.php");
    exit();
}

$payment_id = intval($_GET['id']);

// Delete payment
$stmt = $conn->prepare("DELETE FROM payments WHERE id=?");
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$stmt->close();

// Dib ugu laabo liiska payments
header("Location: view_payments.php");
exit();
?>    delete_payment.php                                                                                                                                <?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Hubi in ID la soo diray
if(!isset($_GET['id'])){
    header("Location: view_complaints.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch complaint
$stmt = $conn->prepare("SELECT * FROM complaints WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    $stmt->close();
    header("Location: view_complaints.php");
    exit();
}
$complaint = $result->fetch_assoc();
$stmt->close();

// Update complaint
if(isset($_POST['save'])){
    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $description  = trim($_POST['description']);
    $status       = $_POST['status'];

    if(empty($house_number) || empty($owner_name) || empty($description) || empty($status)){
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("UPDATE complaints SET house_number=?, owner_name=?, description=?, status=? WHERE id=?");
        $stmt->bind_param("ssssi", $house_number, $owner_name, $description, $status, $id);

        if($stmt->execute()){
            $success = "Complaint updated successfully!";
        } else {
            $error = "Database error: ".$stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<h3>Edit Complaint</h3>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>
<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>House Number</label>
        <input type="text" name="house_number" class="form-control" required value="<?= htmlspecialchars($complaint['house_number']) ?>">
    </div>
    <div class="mb-3">
        <label>Owner Name</label>
        <input type="text" name="owner_name" class="form-control" required value="<?= htmlspecialchars($complaint['owner_name']) ?>">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($complaint['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="Pending" <?= ($complaint['status']=='Pending')?'selected':'' ?>>Pending</option>
            <option value="Resolved" <?= ($complaint['status']=='Resolved')?'selected':'' ?>>Resolved</option>
        </select>
    </div>
    <button type="submit" name="save" class="btn btn-primary w-100">Update Complaint</button>
</form>

<div class="mt-3">
    <a href="view_complaints.php" class="btn btn-secondary">Back to Complaints</a>
</div>

</div>
</body>
</html>   edit_complaint.php                                                                                                                             <?php 
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Hubi id
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_houses.php");
    exit();
}

$house_id = intval($_GET['id']);

// Fetch house info
$stmt = $conn->prepare("SELECT * FROM houses WHERE id=?");
$stmt->bind_param("i", $house_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows === 0){
    header("Location: view_houses.php");
    exit();
}
$house = $result->fetch_assoc();
$stmt->close();

// Fetch neighborhoods
$neighborhoods = $conn->query("SELECT * FROM neighborhoods ORDER BY name ASC");

// Marka foomka la submit-gareeyo
if(isset($_POST['update'])){
    $house_number = strtoupper(trim($_POST['house_number']));
    $owner_name = trim($_POST['owner_name']);
    $phone = trim($_POST['phone']);
    $neighborhood_id = $_POST['neighborhood_id'];

    // Hubi haddii house_number uu horay u jiro (oo aan ahayn kii hadda la edit-gareynayo)
    $check = $conn->prepare("SELECT id FROM houses WHERE house_number=? AND id != ?");
    $check->bind_param("si", $house_number, $house_id);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $error = "House number already exists!";
    } else {
        $stmt = $conn->prepare("UPDATE houses SET house_number=?, owner_name=?, phone=?, neighborhood_id=? WHERE id=?");
        $stmt->bind_param("sssii", $house_number, $owner_name, $phone, $neighborhood_id, $house_id);

        if($stmt->execute()){
            // Update payment table too (sync name/number)
            $stmt2 = $conn->prepare("UPDATE payments SET house_number=?, owner_name=? WHERE house_number=? AND owner_name=?");
            $stmt2->bind_param("ssss", $house_number, $owner_name, $house['house_number'], $house['owner_name']);
            $stmt2->execute();
            $stmt2->close();

            $success = "House updated successfully!";
            // Refresh house info
            $house['house_number'] = $house_number;
            $house['owner_name'] = $owner_name;
            $house['phone'] = $phone;
            $house['neighborhood_id'] = $neighborhood_id;
        } else {
            $error = "Error updating house: ".$stmt->error;
        }
        $stmt->close();
    }
    $check->close();
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5>Edit House</h5>
                </div>
                <div class="card-body">

                    <?php if($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>

                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">House Number</label>
                            <input type="text" name="house_number" class="form-control" required value="<?= htmlspecialchars($house['house_number']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="owner_name" class="form-control" required value="<?= htmlspecialchars($house['owner_name']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($house['phone']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Neighborhood</label>
                            <select name="neighborhood_id" class="form-select" required>
                                <option value="">-- Select Neighborhood --</option>
                                <?php while($row = $neighborhoods->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= $house['neighborhood_id']==$row['id']?'selected':'' ?>><?= htmlspecialchars($row['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="update" class="btn btn-warning">Update House</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?> edit_house.php                                                                                            <?php
session_start();
require_once("db.php");
if(!isset($_SESSION['admin_id'])) header("Location: login.php");

$page_title = "Edit Neighborhood";

$id = $_GET['id'] ?? null;
if(!$id) {
    header("Location: view_neighborhoods.php");
    exit;
}

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM neighborhoods WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$neigh = $result->fetch_assoc();

if(!$neigh){
    echo "<p class='text-center mt-5'>Neighborhood not found.</p>";
    exit;
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    if($name !== ''){
        $update = $conn->prepare("UPDATE neighborhoods SET name = ? WHERE id = ?");
        $update->bind_param("si", $name, $id);
        $update->execute();
        header("Location: view_neighborhoods.php");
        exit;
    } else {
        $error = "Name cannot be empty.";
    }
}

include("header.php");
?>

<div class="container py-5">
<h3 class="text-center mb-4">Edit Neighborhood</h3>

<?php if(!empty($error)): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="mx-auto" style="max-width:400px;">
    <div class="mb-3">
        <label for="name" class="form-label">Neighborhood Name</label>
        <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($neigh['name']) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Update</button>
    <a href="view_neighborhoods.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
</form>
</div>

<?php include("footer.php"); ?>  edit_neighborhood.php                                                                                                    <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Hubi payment ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_payments.php");
    exit();
}

$payment_id = intval($_GET['id']);

// Fetch payment info
$stmt = $conn->prepare("SELECT * FROM payments WHERE id=?");
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows === 0){
    header("Location: view_payments.php");
    exit();
}
$payment = $result->fetch_assoc();
$stmt->close();

// Handle form submit
if(isset($_POST['update'])){
    $house_number = trim($_POST['house_number']);
    $owner_name   = trim($_POST['owner_name']);
    $amount       = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];
    $status       = $_POST['status'];

    if(empty($house_number) || empty($owner_name) || empty($amount) || empty($payment_date) || empty($status)){
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("
            UPDATE payments
            SET house_number=?, owner_name=?, amount=?, payment_date=?, status=?
            WHERE id=?
        ");
        $stmt->bind_param("ssdssi", $house_number, $owner_name, $amount, $payment_date, $status, $payment_id);

        if($stmt->execute()){
            $success = "Payment updated successfully!";
            // Refresh payment data
            $payment['house_number'] = $house_number;
            $payment['owner_name'] = $owner_name;
            $payment['amount'] = $amount;
            $payment['payment_date'] = $payment_date;
            $payment['status'] = $status;
        } else {
            $error = "Error updating payment: ".$stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f4f4;}
.container{
    max-width:500px;
    background:#fff;
    padding:30px;
    margin-top:50px;
    border-radius:10px;
}
</style>
</head>
<body>

<div class="container">
<h3 class="text-center mb-4">Edit Payment</h3>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

    <div class="mb-3">
        <label>House Number</label>
        <input type="text" name="house_number" class="form-control" required
               value="<?= htmlspecialchars($payment['house_number']) ?>">
    </div>

    <div class="mb-3">
        <label>Owner Name</label>
        <input type="text" name="owner_name" class="form-control" required
               value="<?= htmlspecialchars($payment['owner_name']) ?>">
    </div>

    <div class="mb-3">
        <label>Amount</label>
        <input type="number" step="0.01" name="amount" class="form-control" required
               value="<?= $payment['amount'] ?>">
    </div>

    <div class="mb-3">
        <label>Payment Date</label>
        <input type="date" name="payment_date" class="form-control" required
               value="<?= $payment['payment_date'] ?>">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="Pending" <?= $payment['status']=="Pending"?"selected":"" ?>>Pending</option>
            <option value="Paid" <?= $payment['status']=="Paid"?"selected":"" ?>>Paid</option>
        </select>
    </div>

    <button type="submit" name="update" class="btn btn-warning w-100">Update Payment</button>
</form>
</div>

</body>
</html>      edit_payment.php                                                                                                                             <?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Error/Success messages
$success = "";
$error = "";

// Hubi in ID la soo diray
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: view_schedule.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing schedule
$stmt = $conn->prepare("SELECT * FROM schedules WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    $stmt->close();
    header("Location: view_schedule.php");
    exit();
}
$schedule = $result->fetch_assoc();
$stmt->close();

// Fetch neighborhoods & vehicles
$neighborhoods = $conn->query("SELECT * FROM neighborhoods ORDER BY name ASC");
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY vehicle_name ASC");

// Handle form submission
if(isset($_POST['save'])){
    $neighborhood_id = intval($_POST['neighborhood_id']);
    $vehicle_id      = intval($_POST['vehicle_id']);
    $day_of_week     = $_POST['day_of_week'];
    $shift           = $_POST['shift'];

    // Basic validation
    if(empty($neighborhood_id) || empty($vehicle_id) || empty($day_of_week) || empty($shift)){
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("UPDATE schedules SET neighborhood_id=?, vehicle_id=?, day_of_week=?, shift=? WHERE id=?");
        $stmt->bind_param("iissi", $neighborhood_id, $vehicle_id, $day_of_week, $shift, $id);
        if($stmt->execute()){
            $success = "Schedule updated successfully!";
            // Refresh data
            $schedule['neighborhood_id'] = $neighborhood_id;
            $schedule['vehicle_id'] = $vehicle_id;
            $schedule['day_of_week'] = $day_of_week;
            $schedule['shift'] = $shift;
        } else {
            $error = "Database error: ".$stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Schedule</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5>Edit Schedule</h5>
                </div>
                <div class="card-body">

                    <?php if($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Neighborhood</label>
                            <select name="neighborhood_id" class="form-select" required>
                                <option value="">-- Select Neighborhood --</option>
                                <?php while($row = $neighborhoods->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= ($schedule['neighborhood_id']==$row['id']) ? "selected" : "" ?>>
                                        <?= htmlspecialchars($row['name']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Vehicle</label>
                            <select name="vehicle_id" class="form-select" required>
                                <option value="">-- Select Vehicle --</option>
                                <?php while($row = $vehicles->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= ($schedule['vehicle_id']==$row['id']) ? "selected" : "" ?>>
                                        <?= htmlspecialchars($row['vehicle_name']) ?> - <?= htmlspecialchars($row['vehicle_number']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Day of Week</label>
                            <select name="day_of_week" class="form-select" required>
                                <?php 
                                $days = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];
                                foreach($days as $day): ?>
                                    <option value="<?= $day ?>" <?= ($schedule['day_of_week']==$day) ? "selected" : "" ?>><?= $day ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Shift</label>
                            <select name="shift" class="form-select" required>
                                <?php $shifts = ['Morning','Afternoon','Night']; ?>
                                <?php foreach($shifts as $s): ?>
                                    <option value="<?= $s ?>" <?= ($schedule['shift']==$s) ? "selected" : "" ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="save" class="btn btn-success">Update Schedule</button>
                        </div>
                    </form>

                    <a href="view_schedule.php" class="btn btn-secondary mt-3">Back to Schedules</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>   edit_schedule.php                                                                                                                  <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";

// Get staff ID from GET
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_staff.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch staff data
$stmt = $conn->prepare("SELECT * FROM staff WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows===0){ header("Location: view_staff.php"); exit(); }
$staff = $result->fetch_assoc();
$stmt->close();

// Fetch staff invoice (Monthly Salary)
$stmt2 = $conn->prepare("SELECT * FROM staff_invoices WHERE staff_id=? AND description='Monthly Salary' LIMIT 1");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$invoice_result = $stmt2->get_result();
$invoice = $invoice_result->fetch_assoc();
$stmt2->close();

// Handle form submission
if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']);
    $salary = floatval($_POST['salary']);
    $status = $_POST['status']; // New field

    if(empty($name) || empty($role) || $salary<=0){
        $error = "Name, Role and Salary are required!";
    } else {
        // Update staff
        $stmt = $conn->prepare("UPDATE staff SET name=?, phone=?, role=?, salary=? WHERE id=?");
        $stmt->bind_param("sssdi",$name,$phone,$role,$salary,$id);
        $stmt->execute();
        $stmt->close();

        // Update invoice
        if($invoice){
            $stmt2 = $conn->prepare("UPDATE staff_invoices SET amount=?, status=? WHERE id=?");
            $stmt2->bind_param("dsi",$salary,$status,$invoice['id']);
            $stmt2->execute();
            $stmt2->close();
        }

        $success = "Staff and invoice updated successfully!";
        $staff['name']=$name;
        $staff['phone']=$phone;
        $staff['role']=$role;
        $staff['salary']=$salary;
        $invoice['amount']=$salary;
        $invoice['status']=$status;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Staff</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow-lg border-0 rounded-4">
<div class="card-header bg-warning text-dark rounded-top-4">
    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Staff</h4>
</div>

<div class="card-body p-4">
<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($staff['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($staff['phone']) ?>">
    </div>
    <div class="mb-3">
        <label>Role</label>
        <input type="text" name="role" class="form-control" value="<?= htmlspecialchars($staff['role']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Salary</label>
        <input type="number" step="0.01" name="salary" class="form-control" value="<?= htmlspecialchars($staff['salary']) ?>" required>
    </div>

    <h5>Monthly Salary Invoice</h5>
    <?php if($invoice): ?>
        <div class="mb-3">
            <label>Amount</label>
            <input type="number" step="0.01" class="form-control" value="<?= number_format($invoice['amount'],2) ?>" disabled>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Pending" <?= $invoice['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option value="Paid" <?= $invoice['status']=='Paid'?'selected':'' ?>>Paid</option>
            </select>
        </div>
    <?php else: ?>
        <p>No invoice found.</p>
    <?php endif; ?>

    <button type="submit" name="update" class="btn btn-primary w-100">
        <i class="bi bi-save"></i> Update Staff
    </button>
    <a href="view_staff.php" class="btn btn-secondary w-100 mt-2">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>    edit_staff.php                                                                                                                                                             <?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// -----------------------------
// GET ID
// -----------------------------
if(!isset($_GET['id'])){
    header("Location: view_staff_invoices.php");
    exit();
}

$id = intval($_GET['id']);

// -----------------------------
// UPDATE FORM
// -----------------------------
if(isset($_POST['update'])){

    $amount = floatval($_POST['amount']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        UPDATE staff_invoices 
        SET amount=?, description=?, status=? 
        WHERE id=?
    ");

    $stmt->bind_param("dssi", $amount, $description, $status, $id);

    if($stmt->execute()){
        $success = "Invoice updated successfully!";
    } else {
        $error = $stmt->error;
    }

    $stmt->close();
}

// -----------------------------
// FETCH INVOICE
// -----------------------------
$stmt = $conn->prepare("
    SELECT si.*, s.name AS staff_name
    FROM staff_invoices si
    JOIN staff s ON si.staff_id = s.id
    WHERE si.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    echo "Invoice not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Invoice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow-lg border-0 rounded-4">

    <div class="card-header bg-primary text-white">
        <h4>Edit Staff Invoice</h4>
    </div>

    <div class="card-body">

        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">

            <!-- Staff (read only) -->
            <div class="mb-3">
                <label class="form-label">Staff</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($data['staff_name']) ?>" readonly>
            </div>

            <!-- Amount -->
            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" class="form-control" 
                       value="<?= $data['amount'] ?>" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($data['description']) ?></textarea>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="Pending" <?= $data['status']=='Pending'?'selected':''; ?>>Pending</option>
                    <option value="Paid" <?= $data['status']=='Paid'?'selected':''; ?>>Paid</option>
                </select>
            </div>

            <!-- Buttons -->
            <button type="submit" name="update" class="btn btn-success">
                Update Invoice
            </button>

            <a href="view_staff_invoices.php" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>
</div>

</div>

</body>
</html>   edit_staff_invoice.php                                                                                                                         <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";

// Get vehicle ID from GET
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: view_vehicles.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch current vehicle data
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    header("Location: view_vehicles.php");
    exit();
}

$vehicle = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if(isset($_POST['update'])){
    $vehicle_name   = trim($_POST['vehicle_name']);
    $vehicle_number = trim($_POST['vehicle_number']);
    $capacity       = intval($_POST['capacity']);

    if(empty($vehicle_name) || empty($vehicle_number) || $capacity <= 0){
        $error = "All fields are required and capacity must be greater than 0!";
    } else {
        $stmt = $conn->prepare("UPDATE vehicles SET vehicle_name = ?, vehicle_number = ?, capacity = ? WHERE id = ?");
        $stmt->bind_param("ssii", $vehicle_name, $vehicle_number, $capacity, $id);
        if($stmt->execute()){
            $success = "Vehicle updated successfully!";
            // Refresh vehicle data
            $vehicle['vehicle_name'] = $vehicle_name;
            $vehicle['vehicle_number'] = $vehicle_number;
            $vehicle['capacity'] = $capacity;
        } else {
            $error = "Database error: ".$conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Vehicle</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-warning text-dark rounded-top-4">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Vehicle</h4>
        </div>

        <div class="card-body p-4">
            <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Vehicle Name</label>
                    <input type="text" name="vehicle_name" class="form-control" value="<?= htmlspecialchars($vehicle['vehicle_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Vehicle Number</label>
                    <input type="text" name="vehicle_number" class="form-control" value="<?= htmlspecialchars($vehicle['vehicle_number']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Capacity (kg)</label>
                    <input type="number" name="capacity" class="form-control" value="<?= htmlspecialchars($vehicle['capacity']) ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-primary w-100"><i class="bi bi-save"></i> Update Vehicle</button>
                <a href="view_vehicles.php" class="btn btn-secondary w-100 mt-2"><i class="bi bi-arrow-left"></i> Back</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>   edit_vehicle.php                                                         </body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</html>  footer.php                                                                                          <?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="so">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) : "GCS Admin"; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{ font-family:'Segoe UI',sans-serif; background:#f4f6f9; padding-top:70px; }
.navbar{ box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.card{ border-radius:15px; }
.dashboard-card{ border:none; border-radius:15px; padding:20px; color:white; cursor:pointer; transition:.3s;}
.dashboard-card:hover{ transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.3);}
.gradient1{background: linear-gradient(45deg,#ff512f,#dd2476);}
.gradient2{background: linear-gradient(45deg,#f7971e,#ffd200);}
.gradient3{background: linear-gradient(45deg,#11998e,#38ef7d);}
.gradient4{background: linear-gradient(45deg,#396afc,#2948ff);}
.icon-large{ font-size:35px; margin-bottom:10px;}
.btn-modern{ border-radius:30px; font-size:14px; margin:2px;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">GCS Admin</a>
    <div class="d-flex align-items-center">
        <span class="text-white me-3">
            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($admin_name); ?>
        </span>
        <a href="logout.php" class="btn btn-danger btn-sm btn-modern">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
  </div>
</nav>    header.php                                                                                                                                                      <?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Garbage Collection System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: Arial, sans-serif;
    background: url('assets/garbage-bg.jpg') no-repeat center center fixed;
    background-size: cover;
}
.overlay {
    background-color: rgba(0,0,0,0.6);
    position: absolute;
    top: 0; left:0;
    width: 100%; height: 100%;
}
.hero {
    height: 100vh;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    text-align: center;
    position: relative;
    z-index: 2;
}
.hero h1 {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 20px;
}
.hero p {
    font-size: 1.3rem;
    margin-bottom: 30px;
}
.hero .btn {
    padding: 10px 30px;
    font-size: 1.2rem;
}
</style>
</head>
<body>
<div class="overlay"></div>

<div class="hero">
    <h1>Welcome to Tawfiq Garbage Collection System</h1>
    <p>Manage neighborhoods, payments, staff, vehicles and schedules easily.</p>
    <?php if(isset($_SESSION['admin'])){ ?>
        <a href="admin/dashboard.php" class="btn btn-success">Go to Dashboard</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    <?php } else { ?>
        <a href="login.php" class="btn btn-primary">Admin Login</a>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>   index.php                                                                                                                                                                               <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

$success = "";
$error = "";

// Add Invoice AUTO
if(isset($_POST['save'])){

    $staff_id = intval($_POST['staff_id']);

    if($staff_id){

        // soo qaado salary
        $stmt = $conn->prepare("SELECT salary FROM staff WHERE id = ?");
        $stmt->bind_param("i", $staff_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $amount = $row['salary']; // 🔥 AUTO
        $description = "Salary Payment";

        $stmt = $conn->prepare("INSERT INTO staff_invoices (staff_id, amount, description, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("ids", $staff_id, $amount, $description);

        if($stmt->execute()){
            $success = "Invoice created automatically!";
        } else {
            $error = "Error!";
        }

    } else {
        $error = "Select staff!";
    }
}

// fetch staff
$staff = $conn->query("SELECT id, name FROM staff");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Staff Invoice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg rounded-4">

        <div class="card-header bg-primary text-white">
            <h4><i class="bi bi-receipt"></i> Create Invoice</h4>
        </div>

        <div class="card-body">

            <?php if($success){ ?><div class="alert alert-success"><?= $success; ?></div><?php } ?>
            <?php if($error){ ?><div class="alert alert-danger"><?= $error; ?></div><?php } ?>

            <form method="POST">

                <select name="staff_id" class="form-control mb-3" required>
                    <option value="">Select Staff</option>
                    <?php while($row = $staff->fetch_assoc()){ ?>
                        <option value="<?= $row['id']; ?>">
                            <?= $row['name']; ?>
                        </option>
                    <?php } ?>
                </select>

                <button class="btn btn-primary w-100" name="save">
                    Create Invoice (Auto Salary)
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>   invoice_staff.php                                                                                                             <?php
session_start();
require_once("db.php");

$error = "";

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Query admin table
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $admin = $result->fetch_assoc();
        if(password_verify($password, $admin['password'])){
            // Success - set session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Garbage Collection System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f4f4;">

<div class="container mt-5" style="max-width:400px; background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
<h3 class="text-center mb-3">Admin Login</h3>

<?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">
    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
    <button type="submit" name="login" class="btn btn-success w-100">Login</button>
</form>



</body>
</html>   login.php                                                                                                                                   <?php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit();
?>    logout.php                                                                                                                                                                                           <?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">GCS Admin</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="add_payment.php">Add Payment</a></li>
        <li class="nav-item"><a class="nav-link" href="add_staff.php">Add Staff</a></li>
        <li class="nav-item"><a class="nav-link" href="add_vehicle.php">Add Vehicle</a></li>
        <li class="nav-item"><a class="nav-link" href="schedule.php">Schedule</a></li>
        <li class="nav-item"><a class="nav-link" href="complaint.php">Complaints</a></li>
        <li class="nav-item"><a class="nav-link" href="report.php">Reports</a></li>
      </ul>

      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link text-danger" href="logout.php">Logout</a>
        </li>
      </ul>

    </div>
  </div>
</nav>    navbar.php                                                                                                                                                                                                         <?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Hubi in id la siiyay
if(!isset($_GET['id']) || intval($_GET['id']) <= 0){
    die("Invalid collection ID.");
}

$id = intval($_GET['id']);

// Fetch collection
$stmt = $conn->prepare("SELECT * FROM collections WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Collection not found.");
}

$collection = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Collection Receipt</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f4f4; }
.receipt {
    max-width: 600px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 10px;
}
h2 { text-align: center; margin-bottom: 30px; }
.table td { padding: .5rem; }
@media print {
    body { background: #fff; }
    .receipt { box-shadow: none; border: none; margin: 0; }
    a { display: none; }
}
</style>
</head>
<body>

<div class="receipt">
    <h2>Collection Receipt</h2>
    <table class="table table-borderless">
        <tr>
            <td><strong>House Number:</strong></td>
            <td><?= htmlspecialchars($collection['house_number']) ?></td>
        </tr>
        <tr>
            <td><strong>Owner Name:</strong></td>
            <td><?= htmlspecialchars($collection['owner_name']) ?></td>
        </tr>
        <tr>
            <td><strong>Amount:</strong></td>
            <td><?= number_format($collection['amount'],2) ?></td>
        </tr>
        <tr>
            <td><strong>Collected On:</strong></td>
            <td><?= htmlspecialchars($collection['collected_on']) ?></td>
        </tr>
        <tr>
            <td><strong>Receipt ID:</strong></td>
            <td><?= $collection['id'] ?></td>
        </tr>
    </table>

    <p class="text-center mt-4">Thank you for your payment!</p>

    <div class="text-center mt-3">
        <a href="collections.php" class="btn btn-secondary">Back</a>
        <button onclick="window.print()" class="btn btn-success">Print Receipt</button>
    </div>
</div>

</body>
</html>   print_collection.php<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Hubi in ID la soo diray
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "Payment ID missing.";
    exit();
}

$id = intval($_GET['id']);

// Fetch payment
$stmt = $conn->prepare("SELECT * FROM payments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    echo "Payment not found.";
    exit();
}
$payment = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Invoice - Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f4f4; }
.invoice-box {
    max-width: 600px;
    margin: auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
}
@media print {
    .no-print { display: none; }
}
</style>
</head>
<body>

<div class="invoice-box mt-5">
    <h2 class="text-center mb-4">Payment Invoice</h2>

    <table class="table table-borderless">
        <tr>
            <th>House Number:</th>
            <td><?= htmlspecialchars($payment['house_number']) ?></td>
        </tr>
        <tr>
            <th>Owner Name:</th>
            <td><?= htmlspecialchars($payment['owner_name']) ?></td>
        </tr>
        <tr>
            <th>Amount:</th>
            <td>$<?= number_format($payment['amount'], 2) ?></td>
        </tr>
        <tr>
            <th>Payment Date:</th>
            <td><?= $payment['payment_date'] ?></td>
        </tr>
        <tr>
            <th>Status:</th>
            <td><?= $payment['status'] ?></td>
        </tr>
    </table>

    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-success no-print">Print Invoice</button>
        <a href="view_payments.php" class="btn btn-secondary no-print">Back</a>
    </div>
</div>

</body>
</html>   print_invoice_payment.php                                                                                                       <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// -----------------------------
// FILTER
// -----------------------------
$filter_type = $_GET['filter_type'] ?? 'range';
$from  = $_GET['from'] ?? '';
$to    = $_GET['to'] ?? '';
$month = $_GET['month'] ?? '';
$year  = $_GET['year'] ?? '';

$where = "";

if($filter_type == 'day' && !empty($from)){
    $where = "WHERE DATE(collected_on) = '$from'";
}
elseif($filter_type == 'month' && !empty($month)){
    $where = "WHERE DATE_FORMAT(collected_on, '%Y-%m') = '$month'";
}
elseif($filter_type == 'year' && !empty($year)){
    $where = "WHERE YEAR(collected_on) = '$year'";
}
elseif($filter_type == 'range' && !empty($from) && !empty($to)){
    $where = "WHERE collected_on BETWEEN '$from' AND '$to'";
}

// -----------------------------
// DATA
// -----------------------------
$query = "SELECT * FROM collections $where ORDER BY collected_on DESC";
$res = $conn->query($query);

// -----------------------------
// STATS
// -----------------------------
$totalCollections = $conn->query("SELECT COUNT(*) as total FROM collections $where")->fetch_assoc()['total'];

$totalRevenueQuery = "SELECT IFNULL(SUM(amount),0) as total FROM collections WHERE status='Completed' ".
    ($where ? str_replace("WHERE","AND",$where) : "");

$totalRevenue = $conn->query($totalRevenueQuery)->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

.card-stats {
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.table thead th,
.table tbody td {
    text-align: center;
    vertical-align: middle;
}

.badge-status {
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 12px;
}

/* PRINT STYLE */
@media print {
    body {
        background: white;
    }

    .btn,
    form,
    .no-print {
        display: none !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    h3 {
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        font-size: 12px;
    }
}
</style>

</head>

<body>

<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <h3 class="fw-bold">Reports</h3>
</div>

<!-- FILTER -->
<div class="card card-stats p-3 mb-4 no-print">
<form method="GET">

<div class="row g-2 align-items-end">

<div class="col-md-3">
<label class="form-label">Filter Type</label>
<select name="filter_type" class="form-select" onchange="this.form.submit()">
    <option value="range" <?= $filter_type=='range'?'selected':'' ?>>Date Range</option>
    <option value="day" <?= $filter_type=='day'?'selected':'' ?>>Day</option>
    <option value="month" <?= $filter_type=='month'?'selected':'' ?>>Month</option>
    <option value="year" <?= $filter_type=='year'?'selected':'' ?>>Year</option>
</select>
</div>

<div class="col-md-3">
<label class="form-label">From</label>
<input type="date" name="from" class="form-control" value="<?= $from ?>">
</div>

<div class="col-md-3">
<label class="form-label">To</label>
<input type="date" name="to" class="form-control" value="<?= $to ?>">
</div>

<div class="col-md-2">
<label class="form-label">Month</label>
<input type="month" name="month" class="form-control" value="<?= $month ?>">
</div>

<div class="col-md-1">
<label class="form-label">Year</label>
<input type="number" name="year" class="form-control" value="<?= $year ?>">
</div>

</div>

<div class="mt-3 d-flex gap-2">
<button class="btn btn-primary">Apply</button>
<a href="reports.php" class="btn btn-secondary">Reset</a>
<button type="button" onclick="window.print()" class="btn btn-success">🖨 Print</button>
</div>

</form>
</div>

<!-- STATS -->
<div class="row mb-4">

<div class="col-md-6">
<div class="card card-stats p-3 text-center">
<h6 class="text-muted">Total Collections</h6>
<h3 class="fw-bold"><?= $totalCollections ?></h3>
</div>
</div>

<div class="col-md-6">
<div class="card card-stats p-3 text-center">
<h6 class="text-muted">Total Revenue</h6>
<h3 class="fw-bold">$<?= number_format($totalRevenue,2) ?></h3>
</div>
</div>

</div>

<!-- TABLE -->
<div class="card card-stats p-3">

<div class="table-responsive">
<table class="table table-hover align-middle">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Staff</th>
<th>House</th>
<th>Owner</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php if($res && $res->num_rows > 0): ?>
    <?php while($row = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['staff_id'] ?></td>
        <td><?= $row['house_number'] ?></td>
        <td><?= $row['owner_name'] ?></td>
        <td>$<?= number_format($row['amount'],2) ?></td>
        <td>
            <span class="badge bg-<?= $row['status']=='Completed'?'success':'warning' ?> badge-status">
                <?= $row['status'] ?>
            </span>
        </td>
        <td><?= $row['collected_on'] ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="7" class="text-center text-muted py-4">No data found</td>
</tr>
<?php endif; ?>

</tbody>

</table>
</div>

</div>

</div>

</body>
</html>  report.php                                                                                                                                                                      CREATE DATABASE Tawfeak;
USE Tawfeak;

-- =========================
-- ADMINS
-- =========================
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- NEIGHBORHOODS
-- =========================
CREATE TABLE neighborhoods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- HOUSES
-- =========================
CREATE TABLE houses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    house_number VARCHAR(50) NOT NULL UNIQUE,
    owner_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    neighborhood_id INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods(id) ON DELETE SET NULL
);

-- =========================
-- STAFF
-- =========================
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role VARCHAR(50) DEFAULT 'Staff',
    salary DECIMAL(10,2) DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- PAYMENTS
-- =========================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    house_number VARCHAR(50) NOT NULL,
    owner_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('Paid','Pending') DEFAULT 'Pending',
    payment_date DATE NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- COLLECTIONS (UPDATED WITH owner_name)
-- =========================
CREATE TABLE collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    house_number VARCHAR(50) NOT NULL,
    owner_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    collected_on DATE NOT NULL,
    status ENUM('Completed','Pending','Missed') DEFAULT 'Pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
);

-- =========================
-- STAFF INVOICES
-- =========================
CREATE TABLE staff_invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description VARCHAR(255),
    status ENUM('Paid','Pending') DEFAULT 'Pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
);

-- =========================
-- COMPLAINTS
-- =========================
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    house_number VARCHAR(50) NOT NULL,
    owner_name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending','Resolved') DEFAULT 'Pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- VEHICLES
-- =========================
CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_name VARCHAR(100) NOT NULL,
    vehicle_number VARCHAR(50) NOT NULL UNIQUE,
    capacity INT NOT NULL,
    driver_id INT,
    FOREIGN KEY (driver_id) REFERENCES staff(id) ON DELETE SET NULL
);

-- =========================
-- SCHEDULES
-- =========================
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    neighborhood_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    day_of_week ENUM('Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday') NOT NULL,
    shift ENUM('Morning','Afternoon','Night') NOT NULL,

    FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods(id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
);
sql                                                                                                                                                             <?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Handle delete
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM complaints WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: view_complaints.php");
    exit();
}

// Fetch all complaints
$result = $conn->query("SELECT * FROM complaints ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Complaints</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
table.dataTable tbody tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}
</style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>All Complaints</h3>

    <table id="complaintsTable" class="table table-bordered table-striped bg-white display">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>House Number</th>
                <th>Owner Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $i=1; while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($row['house_number']) ?></td>
                <td><?= htmlspecialchars($row['owner_name']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
                <td>
                    <a href="edit_complaint.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning mb-1">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="?delete_id=<?= $row['id']; ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Are you sure you want to delete this complaint?')">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#complaintsTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true
    });
});
</script>
</body>
</html>   view_complaints.php                                                                                                                               <?php
session_start();
require_once("db.php");

// Hubi in admin uu login yahay
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Soo qaado dhammaan guryaha iyo magaca xaafada
$result = $conn->query("
    SELECT houses.*, neighborhoods.name AS neighborhood_name 
    FROM houses
    JOIN neighborhoods ON houses.neighborhood_id = neighborhoods.id
    ORDER BY houses.id DESC
");
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h4>All Houses</h4>

    <div class="table-responsive">
        <table id="housesTable" class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>House Number</th>
                    <th>Owner</th>
                    <th>Phone</th>
                    <th>Neighborhood</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php $i=1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= htmlspecialchars($row['house_number']) ?></td>
                            <td><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['neighborhood_name']) ?></td>
                            <td>
                                <a href="edit_house.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning mb-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="delete_house.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Are you sure you want to delete this house?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No houses found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#housesTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true
    });
});
</script>

<?php include 'footer.php'; ?>    view_houses.php                                                                                                                                                  <?php
session_start();
require_once("db.php");
if(!isset($_SESSION['admin_id'])) header("Location: login.php");

$page_title="View Neighborhoods";
include("header.php");

$result = $conn->query("SELECT id, name, created_at FROM neighborhoods ORDER BY created_at DESC");
?>

<div class="container py-5">
<h3 class="mb-4 text-center">Neighborhoods List</h3>

<table class="table table-bordered table-striped align-middle">
<thead class="table-dark text-center">
<tr>
<th>ID</th>
<th>Name</th>
<th>Created At</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($result && $result->num_rows > 0): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr class="text-center">
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= $row['created_at'] ?></td>
<td>
    <a href="edit_neighborhood.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <a href="delete_neighborhood.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this neighborhood?');">
        <i class="bi bi-trash"></i> Delete
    </a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="4" class="text-center">No neighborhoods found</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

<?php include("footer.php"); ?>   view_neighborhoods.php                                                   <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Fetch all payments
$result = $conn->query("SELECT * FROM payments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>View Payments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body style="background:#f4f4f4;">

<div class="container mt-5">
<h3 class="mb-4">All Payments</h3>

<table id="paymentTable" class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>House Number</th>
            <th>Owner Name</th>
            <th>Amount</th>
            <th>Payment Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if($result->num_rows > 0): $i=1; ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['house_number']); ?></td>
                    <td><?= htmlspecialchars($row['owner_name']); ?></td>
                    <td><?= number_format($row['amount'],2); ?></td>
                    <td><?= $row['payment_date']; ?></td>
                    <td>
                        <?php if($row['status'] == 'Paid'): ?>
                            <span class="badge bg-success">Paid</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <!-- Edit -->
                        <a href="edit_payment.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary mb-1">Edit</a>

                        <!-- Delete -->
                        <a href="delete_payment.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Are you sure?')">Delete</a>

                        <!-- Print Invoice -->
                        <a href="print_invoice_payment.php?id=<?= $row['id']; ?>" target="_blank" class="btn btn-sm btn-success mb-1">Print</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" class="text-center">No payments found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function(){
    $('#paymentTable').DataTable({
        "order": [[0, "desc"]],
        "pageLength": 10
    });
});
</script>

</body>
</html>  view_payments.php                                                                                                                                                                            <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Handle delete
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM schedules WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: view_schedule.php");
    exit();
}

// Fetch schedules with neighborhood and vehicle info
$result = $conn->query("
SELECT s.id, s.day_of_week, s.shift,
       n.name AS neighborhood_name,
       v.vehicle_number, v.vehicle_name
FROM schedules s
JOIN neighborhoods n ON s.neighborhood_id = n.id
JOIN vehicles v ON s.vehicle_id = v.id
ORDER BY s.day_of_week ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>View Schedules</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
/* Hover effect */
table.dataTable tbody tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}
</style>
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Weekly Collection Schedules</h3>
    <a href="add_schedule.php" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle"></i> Add Schedule
    </a>
</div>

<table id="scheduleTable" class="table table-bordered table-striped display">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Neighborhood</th>
<th>Vehicle</th>
<th>Day</th>
<th>Shift</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['neighborhood_name']); ?></td>
<td><?= htmlspecialchars($row['vehicle_number']); ?> - <?= htmlspecialchars($row['vehicle_name']); ?></td>
<td><?= htmlspecialchars($row['day_of_week']); ?></td>
<td><?= htmlspecialchars($row['shift']); ?></td>
<td>
    <a href="edit_schedule.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning mb-1">
        <i class="bi bi-pencil-square"></i> Edit
    </a>
    <a href="view_schedule.php?delete_id=<?= $row['id']; ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Are you sure you want to delete this schedule?')">
        <i class="bi bi-trash"></i> Delete
    </a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>

<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('#scheduleTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true
    });
});
</script>
</body>
</html>    view_schedule.php                                                                                                                                                                                   <?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

$success = "";
$error = "";

// -----------------------------
// DELETE STAFF
// -----------------------------
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);

    // Delete staff invoices
    $stmt = $conn->prepare("DELETE FROM staff_invoices WHERE staff_id = ?");
    $stmt->bind_param("i", $id);
    if(!$stmt->execute()){
        $error = "Error deleting invoices: " . $stmt->error;
    }
    $stmt->close();

    // Delete collections
    $stmt = $conn->prepare("DELETE FROM collections WHERE staff_id = ?");
    $stmt->bind_param("i", $id);
    if(!$stmt->execute()){
        $error = "Error deleting collections: " . $stmt->error;
    }
    $stmt->close();

    // Delete staff
    $stmt = $conn->prepare("DELETE FROM staff WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $success = "Staff deleted successfully!";
    } else {
        $error = "Error deleting staff: " . $stmt->error;
    }
    $stmt->close();
}

// -----------------------------
// FETCH STAFF
// -----------------------------
$result = $conn->query("SELECT * FROM staff ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Members</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg border-0 rounded-4">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4><i class="bi bi-people-fill"></i> Staff Members</h4>
            <a href="add_staff.php" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle"></i> Add New
            </a>
        </div>

        <div class="card-body">

            <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <?php if($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Salary</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $i=1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['role']) ?></td>
                            <td>$<?= number_format($row['salary'],2) ?></td>

                            <td>
                                <!-- Edit -->
                                <a href="edit_staff.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm mb-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- Delete -->
                                <a href="?delete_id=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm mb-1"
                                   onclick="return confirm('Are you sure you want to delete this staff?')">
                                   <i class="bi bi-trash"></i>
                                </a>

                                <!-- View Invoices -->
                                <a href="view_staff_invoices.php?staff_id=<?= $row['id'] ?>" class="btn btn-info btn-sm mb-1">
                                    <i class="bi bi-receipt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>

                </table>
            </div>
            <?php else: ?>
                <div class="alert alert-info">No staff members found.</div>
            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>   view_staff.php                                                                                                                                                                <?php
session_start();
require_once("db.php");

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// -----------------------------
// DELETE INVOICE
// -----------------------------
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("DELETE FROM staff_invoices WHERE id = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        $success = "Invoice deleted successfully!";
    } else {
        $error = $stmt->error;
    }
    $stmt->close();
}

// -----------------------------
// MARK AS PAID
// -----------------------------
if(isset($_GET['mark_paid'])){
    $id = intval($_GET['mark_paid']);

    $stmt = $conn->prepare("UPDATE staff_invoices SET status='Paid' WHERE id=?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        $success = "Invoice marked as Paid!";
    } else {
        $error = $stmt->error;
    }
    $stmt->close();
}

// -----------------------------
// FETCH INVOICES
// -----------------------------
$query = "
SELECT si.*, s.name AS staff_name
FROM staff_invoices si
JOIN staff s ON si.staff_id = s.id
ORDER BY si.created_at DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Staff Invoices</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow-lg border-0 rounded-4">

    
    </div>

    <div class="card-body">

        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Staff</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i=1; while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['staff_name']) ?></td>
                        <td>$<?= number_format($row['amount'],2) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>
                            <?php if($row['status']=='Paid'): ?>
                                <span class="badge bg-success">Paid</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['created_at'] ?></td>

                        <td>

                            <!-- EDIT -->
                            <a href="edit_staff_invoice.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <!-- DELETE -->
                            <a href="?delete_id=<?= $row['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this invoice?')">
                                <i class="bi bi-trash"></i>
                            </a>

                            <!-- MARK PAID -->
                            <?php if($row['status']!='Paid'): ?>
                                <a href="?mark_paid=<?= $row['id'] ?>" 
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Mark as Paid?')">
                                    <i class="bi bi-check-circle"></i>
                                </a>
                            <?php endif; ?>

                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>
        <?php else: ?>
            <div class="alert alert-info">No invoices found.</div>
        <?php endif; ?>

    </div>
</div>

</div>

</body>
</html>          view_staff_invoices.php                                                                                                          <?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

// Handle delete
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM vehicles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: view_vehicles.php");
    exit();
}

// Fetch all vehicles
$result = $conn->query("SELECT * FROM vehicles ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Vehicles</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
/* Hover effect for table rows */
table.dataTable tbody tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}
</style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4 d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-truck-front-fill"></i> Vehicles</h4>
            <a href="add_vehicle.php" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle"></i> Add New
            </a>
        </div>

        <div class="card-body p-4">
            <?php if($result->num_rows > 0){ ?>
                <div class="table-responsive">
                    <table id="vehiclesTable" class="table table-hover align-middle display">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Vehicle Name</th>
                                <th>Vehicle Number</th>
                                <th>Capacity (kg)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; while($row = $result->fetch_assoc()){ ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= htmlspecialchars($row['vehicle_name']); ?></td>
                                    <td><?= htmlspecialchars($row['vehicle_number']); ?></td>
                                    <td><?= htmlspecialchars($row['capacity']); ?></td>
                                    <td>
                                        <a href="edit_vehicle.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning mb-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="view_vehicles.php?delete_id=<?= $row['id']; ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Are you sure you want to delete this vehicle?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="alert alert-info">No vehicles found.</div>
            <?php } ?>
        </div>
    </div>
</div>

<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#vehiclesTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true
    });
});
</script>

</body>
</html>  view_vehicles.php                              