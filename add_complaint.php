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
</html>