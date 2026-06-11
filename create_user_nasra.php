<?php
$conn = new mysqli("localhost", "root", "", "Tawfeak");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = "nasra";
$password = "123";

// check user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "User already exists!";
    exit();
}

// hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// insert user
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed);

if ($stmt->execute()) {
    echo "User created successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>