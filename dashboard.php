<?php
session_start();
include "config.php";

// If no login → redirect
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

$email = $_SESSION['user'];

// Fetch username
$stmt = $conn->prepare("SELECT name FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

$name = "User";

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $name = $row['name'];
}

// Safely encode for JS
$safe_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
?>

<script>
// Store name in localStorage
localStorage.setItem("loggedUser", "<?php echo $safe_name; ?>");

// Redirect to HTML UI
window.location.href = "dashboard.html";
</script>
