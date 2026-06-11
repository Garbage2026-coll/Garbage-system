<?php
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
exit;