<?php
include "nav.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRATION FORM</title>
    <style>
         body{
            background:rgba(74, 69, 69, 0.1);
        }
        fieldset{
            width: 30%;
            height:60%;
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
            height:300px;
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
            <td colspan='2' class='legend' align='center'>REGISTRATION FORM</td>
        </tr> 
        <tr>
            <td>Full Name</td>
            <td><input type="text" name="names" required></td>
        </tr>

        <tr>
            <td>Phone</td>
            <td><input type="number" name="phone" required></td>
        </tr>

        <tr>
            <td>Gender</td>
            <td>
                <input type="radio" id="male" name="gender" value="male"> Male 
                <input type="radio" id="female" name="gender" value="female"> Female 
            </td>
        </tr>
         <tr>
            <td colspan="2" align="center"><input type="submit" name="btn"  class='button'></td>
            
        </tr>
    </table>
    </form>
    </fieldset>
</body>
</html>
<?php
include "connection.php";
if(isset($_POST['btn'])){
    $names=$_POST['names'];
    $number=$_POST['phone'];
    $gender=$_POST['gender'];

    // echo"Data received form Login Form <br>";
    // echo "-----------------------------------------<br>";
    // echo $fname."<br>";
    // echo $lastname."<br>";
    // echo $number."<br>";
    // echo $gender."<br>";

    $query =" INSERT  INTO user (user_id,names,phone,gender) VALUES ('','$names','$number','$gender')";
    $result = mysqli_query($con,$query);
    if($result == true){
        header("location:select.php");

    }else{
        echo "Insertion Failed ";
    }
}

?>