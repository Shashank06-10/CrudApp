<?php

$servername="localhost:3307";
$username="root";
$password="";
$db_name="operations";

$conn= mysqli_connect($servername, $username, $password, $db_name);

if(!$conn){
    die('connection failed');
}
// else{
//     echo "successfully connected to database";
// }




?>

