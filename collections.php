<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$success = $error = "";

/* ADD */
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
    $stmt->execute();
    $stmt->close();
}

/* UPDATE */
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
    $stmt->execute();
    $stmt->close();
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM collections WHERE id=$id");
}

/* EDIT */
$edit_row = null;
if(isset($_GET['edit'])){
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM collections WHERE id=$id LIMIT 1");
    if($res->num_rows > 0){
        $edit_row = $res->fetch_assoc();
    }
}

/* STAFF */
$staff_list = $conn->query("SELECT id, name FROM staff");

/* COLLECTIONS */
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

<!-- DATA TABLE CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h3 class="mb-4">Collections</h3>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<!-- FORM (same as yours unchanged) -->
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
<option value="Pending" <?= $edit_row['status']=='Pending'?'selected':'' ?>>Pending</option>
<option value="Completed" <?= $edit_row['status']=='Completed'?'selected':'' ?>>Completed</option>
<option value="Missed" <?= $edit_row['status']=='Missed'?'selected':'' ?>>Missed</option>
</select>
</div>
<?php endif; ?>

<button type="submit" name="<?= $edit_row?'update':'save' ?>" class="btn btn-primary w-100">
<?= $edit_row?'Update Collection':'Add Collection' ?>
</button>

</form>

<!-- TABLE -->
<table id="collectionTable" class="table table-bordered bg-white">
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

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function(){
    $('#collectionTable').DataTable({
        "pageLength": 10,
        "ordering": true
    });
});
</script>

</body>
</html>