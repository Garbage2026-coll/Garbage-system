<?php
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
</html>