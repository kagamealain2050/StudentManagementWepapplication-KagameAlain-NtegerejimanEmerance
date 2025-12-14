<?php
include "connection.php";
include "nav.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background:rgba(110, 108, 108, 0.1);
        }
        table{
            width: 30%;
            height:;
            margin-top:1rem;
        }
        input{
            padding: 3px;
            width: 95%;
        }
        button{
            width: 60px;
            padding:4px;
            border:none;
            background:black;
            color:white;
            border-radius:3px;
            cursor: pointer;
        }
        .tb2{
            width: 50%;
            height:100px;
            border-collapse:collapse;
            background:#fff;
            border-radius:6px;
            overflow:hidden;
            box-shadow:1px 2px 5px 5px rgba(1, 1, 1, 0.1);
            margin-top:3rem;
        }
        .re{
            color:red;
            padding:10px;
        }
    </style>
</head>
<body>
    <table align='center'>
    <form action="" method='GET'>
       <tr><td><input type="text" name='search' placeholder='search ...' required></td>
       <td><button type='submit'>Search</button></td></tr>
    </form>
    </table>
    <table class='tb2' border='1' cellpadding='8' cellspacing='0' align='center'>
    <tr><td colspan='2' align='center'><h3>SEARCH RESULTS </h3></td></tr>    
     <tr>
        <th>Firstname</th>
        <th>Gender</th>
    </tr>

<?php
if(isset($_GET['search'])){
$search = $_GET['search'];
$sql = "SELECT * FROM user WHERE names LIKE '%$search%' OR  gender LIKE '%$search%'";
$result = $con->query($sql);

if($result->num_rows>0){
    
    echo "";
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td align='center'> ".$row['names']." </td>
        <td align='center'> ".$row['gender']."</td>
        </tr>";
        

    }

}else{
    echo "<tr><td colspan='2' align='center' class='re'>No results Found!</td</tr>";
}


}

    ?>
</table>    
</body>
</html>
<?php


?>