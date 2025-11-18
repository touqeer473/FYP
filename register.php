<?php
session_start();
require "db.php";

// Ensure form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("405 - Method Not Allowed");
}

// Check inputs exist
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    die("Error: Username and password are required.");
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

// REGEX validation
if (!preg_match("/^[A-Za-z0-9_]{4,20}$/", $username)) {
    die("Invalid username format.");
}

if (!preg_match("/^[A-Za-z0-9@#$%^&+=]{6,20}$/", $password)) {
    die("Invalid password format.");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if username already exists
$check = $conn->prepare("SELECT * FROM users WHERE username=?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    die("Username already exists.");
}

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    header("Location: index.html?status=registered");
    exit();
} else {
    die("Error registering user: " . $stmt->error);
}
?>
