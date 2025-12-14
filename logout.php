<?php
session_start();
// $_SESSION = [];
session_unset();
session_destroy();

// Delete the cookie
setcookie("username", "", time() - 3600, "/");

header("Location: login.php");
exit();
?>
