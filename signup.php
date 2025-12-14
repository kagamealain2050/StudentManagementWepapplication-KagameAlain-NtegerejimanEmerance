<?php
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signup page</title>
    <style>
         body{
            background:rgba(74, 69, 69, 0.1);
        }
        fieldset{
            width: 30%;
            height:65%;
            border-radius:5px;
            margin: 0 auto;
            margin-top:4rem;
            padding: 10px;
            box-shadow:1px 2px 5px 5px rgba(1, 1, 1, 0.1);
            border:none;
            
        }
        .button{
            background:green;
            color: white;
            padding: 8px;
            margin:0 auto;
            width: 40%;
            border-radius:5px;
            display: block;
            border:none;
            
        }
        table{
            height:320px;
            width: 350px;
            margin-left:3rem;
        }
        .button:hover{
            background:black;
            color:white;
            transition:0.5s;
            padding: 5px;
            cursor: pointer;
            transform:scale(1.2);
            
        }
        input{
            border:none;
            border-bottom: 1px solid green;
            margin:5px;
            outline:none;
        }
        .legend{
            color:green;
            margin:5px;
            padding: 5px;
            font-size:20px;
        }
    </style>
</head>
<body>
    <fieldset>
        
    <form action="" method="POST">
    <table border="0" align="center">
        <tr>
            <td colspan='2' class='legend' align='center'>CREATE ACCOUNT</td>
        </tr> 
        <tr>
            <td>Username</td>
            <td><input type="text" name="uname" required></td>
        </tr>

        <tr>
            <td>Password</td>
            <td><input type="password" name="pword" required></td>
        </tr>
        <tr>
            <td>Retype-Password</td>
            <td><input type="password" name="pword2" required></td>
        </tr>
         <tr>
            <td colspan="2" align="center"><input type="submit" name="btn"  class='button'></td>
        </tr>
        <tr>
            <td colspan="2" align="center">Want to go Back?<a href="login.php">Login page</a></td>
        </tr>
    </table>
    </form>
    </fieldset>
</body>
</html>
<?php
if (isset($_POST['btn'])){
   
  $uname = $_POST['uname'];
  $pword = $_POST['pword'];
  $pword2 = $_POST['pword2'];

  if($pword != $pword2){
     die("Unmatched password");
  }
  //$hashedPassword = password_hash($pword, PASSWORD_DEFAULT);
  
  $sql = "INSERT INTO `accounts` (`ac_id`, `username`, `password`) VALUES (NULL, '$uname', '$pword')";

  
  $result = mysqli_query($con,$sql);
  if($result ==  true){
     echo "Account creation successful !!";
  }
}
mysqli_close($con);
?>
