```php id="d7k2xa"
<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: user_payments.php");
    exit();
}

$id = intval($_GET['id']);

$msg = "";

/* GET PAYMENT */

$stmt = $conn->prepare("

SELECT *
FROM payment_requests
WHERE id=?
AND status='Pending'

");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){

    header("Location: user_payments.php");
    exit();

}

$row = $result->fetch_assoc();

/* UPDATE */

if(isset($_POST['update'])){

    $house  = trim($_POST['house_number']);
    $owner  = trim($_POST['owner_name']);
    $method = trim($_POST['payment_method']);
    $phone  = trim($_POST['phone']);

    $update = $conn->prepare("

    UPDATE payment_requests SET

    house_number=?,
    owner_name=?,
    payment_method=?,
    phone=?

    WHERE id=?

    ");

    $update->bind_param(
        "ssssi",
        $house,
        $owner,
        $method,
        $phone,
        $id
    );

    if($update->execute()){

        $msg = "Payment Updated Successfully";

        header("refresh:1;url=user_payments.php");

    }else{

        $msg = "Update Failed";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit User Payment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f5f6fa;
    font-family:Segoe UI;
}

.sidebar{
    width:260px;
    height:100vh;
    background:white;
    position:fixed;
    top:0;
    left:0;
    border-right:1px solid #eee;
}

.logo{
    padding:25px;
    font-size:40px;
    font-weight:bold;
    color:#2563eb;
}

.logo span{
    display:block;
    font-size:17px;
    color:#666;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:15px 20px;
    margin:10px;
    border-radius:12px;
    text-decoration:none;
    color:#222;
    transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:linear-gradient(90deg,#2563eb,#38bdf8);
    color:white;
}

.main{
    margin-left:260px;
    padding:30px;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.card-header{
    background:linear-gradient(90deg,#2563eb,#38bdf8);
    color:white;
    border:none;
    border-radius:18px 18px 0 0 !important;
}

.form-control,
.form-select{
    height:50px;
    border-radius:12px;
}

.btn{
    border-radius:12px;
    padding:10px 18px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
NUURA
<span>User Panel</span>
</div>

<a href="user_dashboard.php">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="user_payments.php" class="active">
<i class="fa fa-money-bill"></i> Payments
</a>

<a href="payment_request.php">
<i class="fa fa-credit-card"></i> Request Payment
</a>

<a href="user_receipts.php">
<i class="fa fa-file-invoice"></i> Receipts
</a>

<a href="user_complaints.php">
<i class="fa fa-comment"></i> Complaints
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i> Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<div class="card">

<div class="card-header p-3">

<h4>
<i class="fa fa-edit"></i>
 Edit Payment
</h4>

</div>

<div class="card-body">

<?php if($msg!=""){ ?>

<div class="alert alert-success">
<?= $msg; ?>
</div>

<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label>House Number</label>

<input
type="text"
name="house_number"
class="form-control"
value="<?= htmlspecialchars($row['house_number']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Owner Name</label>

<input
type="text"
name="owner_name"
class="form-control"
value="<?= htmlspecialchars($row['owner_name']); ?>"
required>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Amount</label>

<input
type="number"
name="amount"
class="form-control"
value="<?= $row['amount']; ?>"
readonly
style="background:#e9ecef; cursor:not-allowed;">

</div>

<div class="col-md-6 mb-3">

<label>Payment Method</label>

<select
name="payment_method"
class="form-select"
required>

<option value="ZAAD"
<?= ($row['payment_method']=="ZAAD") ? "selected" : ""; ?>>
ZAAD
</option>

<option value="EVC PLUS"
<?= ($row['payment_method']=="EVC PLUS") ? "selected" : ""; ?>>
EVC PLUS
</option>

<option value="CASH"
<?= ($row['payment_method']=="CASH") ? "selected" : ""; ?>>
CASH
</option>

</select>

</div>

</div>

<div class="mb-3">

<label>Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($row['phone']); ?>"
required>

</div>

<div class="d-flex gap-2">

<button
type="submit"
name="update"
class="btn btn-warning">

<i class="fa fa-save"></i>
 Update

</button>

<a href="user_payments.php"
class="btn btn-dark">

<i class="fa fa-arrow-left"></i>
 Back

</a>

</div>

</form>

</div>

</div>

</div>

</body>
</html>
```
