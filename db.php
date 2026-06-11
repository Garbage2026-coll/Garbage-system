<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "Garbages";   // ✅ FIXED HERE
$port = 3306;

$conn = new mysqli($host, $user, $pass, $db, $port);

if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

?>