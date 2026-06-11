<?php
require_once("db.php");

// Admin info
$username = "saara";
$password = "123";

// Check haddii username jiro
$check = $conn->prepare("SELECT id FROM admins WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();

$result = $check->get_result();

if($result->num_rows > 0){

    echo "Username already exists!";

} else {

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert admin
    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");

    $stmt->bind_param("ss", $username, $hashed_password);

    if($stmt->execute()){

        echo "Admin created successfully!<br>";
        echo "Username: $username <br>";
        echo "Password: $password";

    } else {

        echo "Database Error: " . $stmt->error;
    }

    $stmt->close();
}

$check->close();
$conn->close();
?>