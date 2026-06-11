<?php
session_start();
require_once("db.php");

if(!isset($_GET['id'])){
    die("Receipt ID Missing");
}

$id = intval($_GET['id']);

$query = $conn->query("
    SELECT *
    FROM user_receipts
    WHERE id='$id'
");

if(!$query || $query->num_rows == 0){
    die("Receipt Not Found");
}

$receipt = $query->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
</head>
<body>

<h2>Payment Receipt</h2>

<p>Receipt No:
<b><?php echo $receipt['receipt_number']; ?></b></p>

<p>Owner:
<b><?php echo $receipt['owner_name']; ?></b></p>

<p>House:
<b><?php echo $receipt['house_number']; ?></b></p>

<p>Amount:
<b>$<?php echo $receipt['amount']; ?></b></p>

<p>Method:
<b><?php echo $receipt['payment_method']; ?></b></p>

<p>Status:
<b><?php echo $receipt['status']; ?></b></p>

<button onclick="window.print()">Print</button>

</body>
</html>