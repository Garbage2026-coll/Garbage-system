<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";
$error = "";

/* =========================
   CREATE UPLOADS FOLDER
========================= */

if(!is_dir("uploads")){
    mkdir("uploads",0777,true);
}

/* =========================
   UPDATE PROFILE
========================= */

if(isset($_POST['save'])){

    $name          = trim($_POST['name']);
    $email         = trim($_POST['email']);
    $telephone     = trim($_POST['telephone']);
    $location      = trim($_POST['location']);

    $house_number  = trim($_POST['house_number']);
    $owner_name    = trim($_POST['owner_name']);
    $phone         = trim($_POST['phone']);
    $address       = trim($_POST['address']);

    /* =========================
       IMAGE UPLOAD
    ========================= */

    if(!empty($_FILES['profile_image']['name'])){

        $imageName = time() . "_" . $_FILES['profile_image']['name'];

        $target = "uploads/" . $imageName;

        if(move_uploaded_file($_FILES['profile_image']['tmp_name'],$target)){

            $updateImage = $conn->prepare("
                UPDATE user_profiles
                SET profile_image=?
                WHERE user_id=?
            ");

            $updateImage->bind_param(
                "si",
                $imageName,
                $user_id
            );

            $updateImage->execute();

        }else{
            $error = "Image Upload Failed!";
        }
    }

    /* =========================
       UPDATE USERS TABLE
    ========================= */

    $stmt1 = $conn->prepare("
        UPDATE users
        SET
            name=?,
            email=?,
            telephone=?,
            location=?
        WHERE id=?
    ");

    $stmt1->bind_param(
        "ssssi",
        $name,
        $email,
        $telephone,
        $location,
        $user_id
    );

    $stmt1->execute();

    /* =========================
       CHECK PROFILE
    ========================= */

    $check = $conn->prepare("
        SELECT id
        FROM user_profiles
        WHERE user_id=?
    ");

    $check->bind_param("i",$user_id);
    $check->execute();

    $resultCheck = $check->get_result();

    if($resultCheck->num_rows > 0){

        $stmt2 = $conn->prepare("
            UPDATE user_profiles
            SET
                house_number=?,
                owner_name=?,
                phone=?,
                address=?
            WHERE user_id=?
        ");

        $stmt2->bind_param(
            "ssssi",
            $house_number,
            $owner_name,
            $phone,
            $address,
            $user_id
        );

        $stmt2->execute();

    }else{

        /* DEFAULT IMAGE */

        $defaultImage = "lena.jpeg";

        $stmt2 = $conn->prepare("
            INSERT INTO user_profiles
            (
                user_id,
                house_number,
                owner_name,
                phone,
                address,
                profile_image
            )

            VALUES(?,?,?,?,?,?)
        ");

        $stmt2->bind_param(
            "isssss",
            $user_id,
            $house_number,
            $owner_name,
            $phone,
            $address,
            $defaultImage
        );

        $stmt2->execute();
    }

    if($error == ""){
        $msg = "Settings Updated Successfully";
    }
}

/* =========================
   GET USER DATA
========================= */

$user = null;

$stmt = $conn->prepare("
    SELECT
        users.*,
        user_profiles.house_number,
        user_profiles.owner_name,
        user_profiles.phone,
        user_profiles.address,
        user_profiles.profile_image

    FROM users

    LEFT JOIN user_profiles
    ON users.id = user_profiles.user_id

    WHERE users.id=?
");

$stmt->bind_param("i",$user_id);
$stmt->execute();

$q = $stmt->get_result();

if($q && $q->num_rows > 0){
    $user = $q->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Settings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI;
}

body{
background:#f5f6fa;
}

/* SIDEBAR */

.sidebar{
width:250px;
height:100vh;
background:white;
position:fixed;
top:0;
left:0;
border-right:1px solid #eee;
}

.logo{
padding:25px;
text-align:center;
}

.logo h1{
color:red;
font-size:40px;
font-weight:bold;
}

.logo span{
color:#666;
font-size:16px;
}

.sidebar a{
display:flex;
align-items:center;
gap:12px;
padding:14px 18px;
margin:10px;
border-radius:12px;
text-decoration:none;
color:#222;
font-size:16px;
transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
background:red;
color:white;
}

/* MAIN */

.main{
margin-left:250px;
padding:30px;
}

/* PROFILE BOX */

.profile-box{
max-width:750px;
margin:auto;
background:white;
border-radius:18px;
overflow:hidden;
box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

/* HEADER */

.profile-header{
background:linear-gradient(90deg,#ff0000,#ff4d4d);
padding:25px;
text-align:center;
color:white;
}

.profile-image{
width:90px;
height:90px;
border-radius:50%;
object-fit:cover;
border:4px solid white;
margin-bottom:10px;
}

.default-icon{
width:90px;
height:90px;
border-radius:50%;
background:white;
color:red;
display:flex;
align-items:center;
justify-content:center;
font-size:35px;
margin:auto;
margin-bottom:10px;
}

.profile-header h2{
font-size:26px;
font-weight:bold;
}

.profile-header p{
font-size:15px;
}

/* BODY */

.profile-body{
padding:30px;
}

.form-label{
font-weight:600;
margin-bottom:6px;
}

.form-control{
height:48px;
border-radius:10px;
}

textarea.form-control{
height:100px;
resize:none;
}

.btn-save{
background:red;
border:none;
color:white;
padding:12px 30px;
border-radius:10px;
font-weight:bold;
margin-top:10px;
}

.btn-save:hover{
background:#cc0000;
}

.alert{
border-radius:10px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
<h1>GMS</h1>
<span>User Panel</span>
</div>

<a href="user_dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="user_payments.php">
<i class="fa fa-money-bill"></i>
Payments
</a>

<a href="add_payment_user.php">
<i class="fa fa-plus-circle"></i>
Add Payment
</a>

<a href="user_receipts.php">
<i class="fa fa-file-invoice"></i>
Receipts
</a>

<a href="user_complaints.php">
<i class="fa fa-comment"></i>
Complaints
</a>

<a href="user_notifications.php">
<i class="fa fa-bell"></i>
Notifications
</a>

<a href="user_settings.php" class="active">
<i class="fa fa-cog"></i>
Settings
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="profile-box">

<!-- HEADER -->

<div class="profile-header">

<?php if(!empty($user['profile_image'])){ ?>

<img
src="uploads/<?= htmlspecialchars($user['profile_image']); ?>"
class="profile-image">

<?php }else{ ?>

<img
src="uploads/lena.jpeg"
class="profile-image">

<?php } ?>

<h2>
<?= htmlspecialchars($user['name'] ?? 'User'); ?>
</h2>

<p>
<?= htmlspecialchars($user['email'] ?? 'example@gmail.com'); ?>
</p>

</div>

<!-- BODY -->

<div class="profile-body">

<?php if($msg!=""){ ?>

<div class="alert alert-success">
<?= $msg; ?>
</div>

<?php } ?>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Full Name
</label>

<input
type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($user['name'] ?? ''); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Email
</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($user['email'] ?? ''); ?>"
required>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Telephone
</label>

<input
type="text"
name="telephone"
class="form-control"
value="<?= htmlspecialchars($user['telephone'] ?? ''); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Location
</label>

<input
type="text"
name="location"
class="form-control"
value="<?= htmlspecialchars($user['location'] ?? ''); ?>">

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
House Number
</label>

<input
type="text"
name="house_number"
class="form-control"
value="<?= htmlspecialchars($user['house_number'] ?? ''); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Owner Name
</label>

<input
type="text"
name="owner_name"
class="form-control"
value="<?= htmlspecialchars($user['owner_name'] ?? ''); ?>">

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Phone
</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($user['phone'] ?? ''); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Profile Image
</label>

<input
type="file"
name="profile_image"
class="form-control">

</div>

</div>

<div class="mb-3">

<label class="form-label">
Address
</label>

<textarea
name="address"
class="form-control"><?= htmlspecialchars($user['address'] ?? ''); ?></textarea>

</div>

<button
type="submit"
name="save"
class="btn-save">

<i class="fa fa-save"></i>
 Save Changes

</button>

</form>

</div>

</div>

</div>

</body>
</html>