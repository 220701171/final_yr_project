<?php
session_start();

// If session missing → go back to login
if (!isset($_SESSION['user_name'])) {
    header("Location: login.html");
    exit;
}

// Get username from session
$name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html>
<head>
<script>
    // Store name in localStorage
    localStorage.setItem("loggedUser", "<?php echo $name; ?>");

    // Redirect to the dashboard UI
    window.location.href = "dashboard.html";
</script>
</head>
<body></body>
</html>
