<?php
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
?>