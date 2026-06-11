<?php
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
</html>