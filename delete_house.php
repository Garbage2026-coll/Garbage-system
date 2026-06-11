<?php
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
?>