<?php
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation</title>
    <style>
        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:rgba(68, 65, 65, 0.1);
        }
        .navbar{
            background:#0a8d20ff;
            color:#fff;
            height:70px;
        }
        .navbar .logo{
            font-size:24px;
            font-weight:bold;
            padding:5px;
        }
        .nav-links{
            list-style: none;
            display: flex;
            gap:25px;
            margin:0;
            padding:5px;
        }
        .nav-links li a{
            text-decoration:none;
            color:#fff;
            font-size: 16px;
            transition:0.3s;
        }
        .nav-links li a:hover{
            color: #050505ff;
        }
    </style>
</head>
<body>
    <nav class="navbar">
    <div class="logo">MyWeb</div>
    <ul class='nav-links'>
      <li><a href="home.php">Home</a></li>
      <li><a href="select.php">Records</a></li>
      <li><a href="registration.php">Registration</a></li>
      <li><a href="search.php">Search</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
    </nav>
    
</body>
</html>