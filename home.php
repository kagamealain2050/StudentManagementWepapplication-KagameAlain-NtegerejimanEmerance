<?php
session_start();
include "nav.php";
// If session is not set but cookie exists, log in automatically
if (!isset($_SESSION['username']) && isset($_COOKIE['username'])) {
    $_SESSION['username'] = $_COOKIE['username'];
}

// Protect page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        h3 {
            font-family: Arial, sans-serif;
            font-size: 2em;
        }
        body {
            font-family: Arial, sans-serif;
            background: rgba(68, 65, 65, 0.1);
        }
    </style>
</head>
<body>
    <center>
        <h3>Welcome Home, <?php echo htmlspecialchars($_SESSION['username']); ?></h3>
    </center>
</body>
</html>
