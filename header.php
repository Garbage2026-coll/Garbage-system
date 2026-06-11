<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Hubi admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="so">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) : "GCS Admin"; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{ font-family:'Segoe UI',sans-serif; background:#f4f6f9; padding-top:70px; }
.navbar{ box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.card{ border-radius:15px; }
.dashboard-card{ border:none; border-radius:15px; padding:20px; color:white; cursor:pointer; transition:.3s;}
.dashboard-card:hover{ transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.3);}
.gradient1{background: linear-gradient(45deg,#ff512f,#dd2476);}
.gradient2{background: linear-gradient(45deg,#f7971e,#ffd200);}
.gradient3{background: linear-gradient(45deg,#11998e,#38ef7d);}
.gradient4{background: linear-gradient(45deg,#396afc,#2948ff);}
.icon-large{ font-size:35px; margin-bottom:10px;}
.btn-modern{ border-radius:30px; font-size:14px; margin:2px;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">GCS Admin</a>
    <div class="d-flex align-items-center">
        <span class="text-white me-3">
            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($admin_name); ?>
        </span>
        <a href="logout.php" class="btn btn-danger btn-sm btn-modern">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
  </div>
</nav>