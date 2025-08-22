<?php
include('dbcon.php');
$result="insert into students(id, firstname, lastname, age)values(1, 'shashank', 'ragula', 21)";
if(mysqli_query($conn, $result)){
    echo "data inserted into table";
}
else {
    die ('data not inserted');
}
?>