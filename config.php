<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "project_users";  // THIS MUST MATCH phpMyAdmin EXACTLY

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
