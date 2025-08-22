<?php include 'header.php' ?>
<?php include 'dbcon.php' ?>
<div class="box1">
<h2>All Students</h2>
<button class="btn btn-blue"><a href="addstudents.php">ADD STUDENTS</a></button>
</div>
<table class="table table-hover table-bordered table-striped">
<thead>
<tr>
<th>ID</th>
<th>firstname</th>
<th>lastname</th>
<th>age</th>
<th>Update</th>
<th>delete</th>
</tr>
</thead>
<tbody>
    <?php
    $query="select * from `students`";
    $result=mysqli_query($conn, $query);
    if(!$result){
        die ('not displayed'.mysqli_error());
    }
    else{
        while($row= mysqli_fetch_assoc($result)){
            ?>
     <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['firstname']; ?></td>
        <td><?php echo $row['lastname']; ?></td>
        <td><?php echo $row['age']; ?></td>
        <td><a href="update.php?id=<?php echo $row['id'];?>" class="btn btn-success">Update</a></td>
        <td><a href="delete.php?id=<?php echo $row['id'];?>" class="btn btn-danger">Delete</a></td>
    </tr>
<?php
        }
    }
    ?> 

</tbody>
</table>
<?php
if(isset($_GET['message'])){
    echo "<h4>".$_GET['message']."</h4>";
}
// if(isset($_GET['insert_message'])){
//     echo "<h6>".$_GET['insert_message']."</h6>";
// }
?>
<?php include 'footer.php' ?>
