<?php
$server = "localhost";
$user   = "root";
$pass   = "";
$dbname = "fyp_db";

$conn = new mysqli($server, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
