<?php
include('dbcon.php');
$sql="create table `students`(id int(10) auto_increment primary key,firstname varchar(255),lastname varchar(255), age int(10))";
if(mysqli_query($conn,$sql))
{
    echo "table successfully created";
}
else {
    die ('table not created');
}
?>