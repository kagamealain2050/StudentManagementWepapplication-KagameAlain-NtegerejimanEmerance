
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
         body {
            background: rgba(74, 69, 69, 0.1);
            font-family: Arial, sans-serif;
        }
        fieldset {
            width: 50%;
            height: 90%;
            border-radius: 5px;
            margin: 0 auto;
            margin-top: 4rem;
            padding: 15px;
            box-shadow: 1px 2px 5px 5px rgba(1,1,1,0.1);
            border: none;
        }
        .button {
            background: green;
            color: white;
            padding: 8px;
            margin: 0 auto;
            width: 80%;
            border-radius: 5px;
            display: block;
            border: none;
        }
        table {
            height: 350px;
            width: 300px;
            margin-left: 7rem;
        }
        .button:hover {
            background: black;
            color: white;
            transition: 0.5s;
            padding: 5px;
            cursor: pointer;
            transform: scale(1.2);
        }
        input {
            border: none;
            border-bottom: 1px solid green;
            margin: 5px;
            outline: none;
        }
        .legend {
            color: green;
            margin: 5px;
            padding: 5px;
            font-size: 20px;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <fieldset>
    <form action="" method="POST">
    <table border="0" align="">
        <tr>
            <td colspan='2' class='legend' align='center'>LOGIN FORM</td>
        </tr> 
        <?php if(!empty($error)) { ?>
        <tr>
            <td colspan="2" class="error"><?php echo $error; ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td>Username</td>
            <td><input type="text" name="uname" required></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="pword" required></td>
        </tr>
        <tr>
            <td colspan='2' align='center'>
              Remember Me  <input type="checkbox" name="remember" value="1"> 
           </td>
        </tr>
        <tr>
            <td colspan="2" align="center"><input type="submit" name="btn"  class='button'></td>
        </tr>
        <tr>
            <td colspan="2" align="center">Don't have an account? <a href="signup.php">Create account</a></td>
        </tr>
    </table>
    </form>
    </fieldset>
</body>
</html>


<?php
session_start();
include "connection.php";

if (isset($_POST['btn'])) {
    $uname = trim($_POST['uname']);
    $pass = trim($_POST['pword']);
    $remember = isset($_POST['remember']);

 
    $stmt = $con->prepare("SELECT * FROM accounts WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $uname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

    
        if ($pass === $row['password']) {

           
            $_SESSION['username'] = $row['username'];

            if ($remember) {
            
                setcookie("username", $row['username'], time() + (30 * 24 * 60 * 60), "/");
            }

            header("Location: home.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Username not found!";
    }
}
?>

