<?php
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
</html>