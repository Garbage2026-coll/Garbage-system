<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

$success = "";
$error = "";

// Add Invoice AUTO
if(isset($_POST['save'])){

    $staff_id = intval($_POST['staff_id']);

    if($staff_id){

        // soo qaado salary
        $stmt = $conn->prepare("SELECT salary FROM staff WHERE id = ?");
        $stmt->bind_param("i", $staff_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $amount = $row['salary']; // 🔥 AUTO
        $description = "Salary Payment";

        $stmt = $conn->prepare("INSERT INTO staff_invoices (staff_id, amount, description, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("ids", $staff_id, $amount, $description);

        if($stmt->execute()){
            $success = "Invoice created automatically!";
        } else {
            $error = "Error!";
        }

    } else {
        $error = "Select staff!";
    }
}

// fetch staff
$staff = $conn->query("SELECT id, name FROM staff");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Staff Invoice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg rounded-4">

        <div class="card-header bg-primary text-white">
            <h4><i class="bi bi-receipt"></i> Create Invoice</h4>
        </div>

        <div class="card-body">

            <?php if($success){ ?><div class="alert alert-success"><?= $success; ?></div><?php } ?>
            <?php if($error){ ?><div class="alert alert-danger"><?= $error; ?></div><?php } ?>

            <form method="POST">

                <select name="staff_id" class="form-control mb-3" required>
                    <option value="">Select Staff</option>
                    <?php while($row = $staff->fetch_assoc()){ ?>
                        <option value="<?= $row['id']; ?>">
                            <?= $row['name']; ?>
                        </option>
                    <?php } ?>
                </select>

                <button class="btn btn-primary w-100" name="save">
                    Create Invoice (Auto Salary)
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>