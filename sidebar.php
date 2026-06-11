<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Users</title>
</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Users</h2>

<!-- TABLE -->

</div>

</body>
</html>