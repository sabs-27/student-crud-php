<?php
$host = "localhost";
$user = "root";   // default user in XAMPP
$pass = "";       // default has no password
$db   = "student_system";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
