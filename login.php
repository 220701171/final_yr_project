<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("invalid_request");
}

if (!isset($_POST['email']) || !isset($_POST['password'])) {
    die("missing_fields");
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);

if ($email === "" || $password === "") {
    die("empty_fields");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {

    $row = $res->fetch_assoc();
    $dbPass = $row['password'];
    $name   = $row['name'];

    if (password_verify($password, $dbPass) || $password === $dbPass) {

        $_SESSION['user'] = $email;
        $_SESSION['user_name'] = $name;

        echo "success";
        exit;
    } 
    else {
        die("wrong_password");
    }
}

// Auto register new user
$defaultName = "New User";
$hashed = password_hash($password, PASSWORD_DEFAULT);

$new = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$new->bind_param("sss", $defaultName, $email, $hashed);

if ($new->execute()) {

    $_SESSION['user'] = $email;
    $_SESSION['user_name'] = $defaultName;

    echo "success";
    exit;
}

die("db_error");
?>
