<?php include 'dbcon.php' ?>
<?php
if(isset($_GET['id'])){
   $id=$_GET['id'];

$query= "delete from `students` where `id`='$id'";
$result=mysqli_query($conn, $query);
if(!$result){
    die ('not deleted'.mysqli_error());
}
else 
{
    header('location:index.php?message=column deleted from table');
}
}
?>