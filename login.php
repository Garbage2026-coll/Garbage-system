<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("db.php");

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role     = trim($_POST['role']);

    if(empty($role)){

        $error = "Please select role!";

    }

    /* ================= ADMIN LOGIN ================= */

    elseif($role == "admin"){

        $stmt = $conn->prepare("
            SELECT id, username, password
            FROM admins
            WHERE username=?
            LIMIT 1
        ");

        $stmt->bind_param("s",$username);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $row = $result->fetch_assoc();

            if($password == $row['password']){

                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_username'] = $row['username'];

                header("Location: admin_dashboard.php");
                exit();

            }else{
                $error = "Admin password incorrect!";
            }

        }else{
            $error = "Admin not found!";
        }

    }

    /* ================= USER LOGIN ================= */

    elseif($role == "user"){

        $stmt = $conn->prepare("
            SELECT 
                users.id,
                users.name,
                users.password,
                user_profiles.house_number,
                user_profiles.owner_name
            FROM users
            LEFT JOIN user_profiles
            ON users.id = user_profiles.user_id
            WHERE user_profiles.house_number = ?
            LIMIT 1
        ");

        $stmt->bind_param("s",$username);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $row = $result->fetch_assoc();

            if($password == $row['password']){

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['name'];
                $_SESSION['house_number'] = $row['house_number'];
                $_SESSION['owner_name'] = $row['owner_name'];

                header("Location: user_dashboard.php");
                exit();

            }else{
                $error = "User password incorrect!";
            }

        }else{
            $error = "User not found!";
        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f3f4f6;
    padding:20px;
}

.login-box{
    width:500px;
    max-width:100%;
    background:#fff;
    padding:70px 55px;
    border-radius:25px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    text-align:center;
}

.login-box h1{
    font-size:55px;
    color:#222;
    margin-bottom:25px;
    font-weight:bold;
}

.logo{
    width:90px;
    height:90px;
    background:#222;
    color:#fff;
    margin:0 auto 40px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:45px;
    font-weight:bold;
}

.error{
    background:#ffe4e6;
    color:#e11d48;
    padding:16px;
    border-radius:12px;
    margin-bottom:25px;
    font-size:16px;
    font-weight:600;
}

.input-box{
    margin-bottom:30px;
    position:relative;
}

.input-box input,
.input-box select{
    width:100%;
    border:none;
    border-bottom:2px solid #d1d5db;
    padding:18px 0;
    font-size:18px;
    outline:none;
    background:transparent;
    transition:0.3s;
}

.input-box input:focus,
.input-box select:focus{
    border-color:#9333ea;
}

.eye{
    position:absolute;
    right:0;
    top:22px;
    color:#999;
    font-size:18px;
}

.login-btn{
    width:100%;
    border:none;
    height:65px;
    border-radius:50px;
    background:linear-gradient(90deg,#22d3ee,#c026d3);
    color:white;
    font-size:20px;
    font-weight:bold;
    cursor:pointer;
    margin-top:15px;
    transition:0.3s;
}

.login-btn:hover{
    transform:scale(1.02);
    opacity:0.95;
}

.bottom-text{
    margin-top:40px;
    color:#666;
    font-size:17px;
}

.bottom-text a{
    text-decoration:none;
    color:#111827;
    font-weight:bold;
}

@media(max-width:600px){

.login-box{
    padding:50px 30px;
}

.login-box h1{
    font-size:42px;
}

.logo{
    width:75px;
    height:75px;
    font-size:38px;
}

}

</style>

</head>

<body>

<div class="login-box">

    <h1>Login</h1>

    <div class="logo">
        G
    </div>

    <?php if($error != ""){ ?>

    <div class="error">
        <?= $error; ?>
    </div>

    <?php } ?>

    <form method="POST">

        <div class="input-box">

            <select
            name="role"
            required>

                <option value="">Select Role</option>

                <option value="admin"
                <?= (isset($_POST['role']) && $_POST['role']=="admin") ? "selected" : ""; ?>>
                Admin
                </option>

                <option value="user"
                <?= (isset($_POST['role']) && $_POST['role']=="user") ? "selected" : ""; ?>>
                User
                </option>

            </select>

        </div>

        <div class="input-box">

            <input
            type="text"
            name="username"
            placeholder="Email / House Number"
            value="<?= isset($_POST['username']) ? $_POST['username'] : ''; ?>"
            required>

        </div>

        <div class="input-box">

            <input
            type="password"
            name="password"
            placeholder="Password"
            required>

            <i class="fa fa-eye eye"></i>

        </div>

        <button
        type="submit"
        name="login"
        class="login-btn">

            LOGIN

        </button>

    </form>

    <div class="bottom-text">
        Don’t have an account?
        <a href="#">Sign Up</a>
    </div>

</div>

</body>
</html>