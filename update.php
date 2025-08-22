<?php include 'header.php';
include 'dbcon.php';

    if(isset($_GET['id'])){
    $id=$_GET['id'];
    $query="select * from `students` where `id`='$id'";
    $result=mysqli_query($conn, $query);
    // var_dump($result);

    if(!$result){
        die("not displayed".mysqli_error());
    }
    else{
       $row = mysqli_fetch_assoc($result);
       print_r($row);
    }
} 


  if(isset($_POST["update_students"])){
    if(isset($_GET['id_new'])){
        $idnew=$_GET['id_new'];
    }
    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $age = $_POST['age'];

    $query="update `students` SET `firstname`='$fname',`lastname`='$lname',`age`='$age' where `id`='$idnew'";
    $result=mysqli_query($conn, $query);
    // var_dump($result);
    if(!$result){
        die("not updated".mysqli_error());
    }
    else{
        header('location:index.php?message=column has been updated');
    }
  }

  ?>
<form action="update.php?id_new=<?php echo $id; ?>" method="post">
<div>
    <label for="first">firstname</label>
    <input type="text" name="f_name" id="first" value="<?php echo $row['firstname'];?>">
    </div>
    <div>
    <label for="last">lastname</label>
    <input type="text" name="l_name" id="last" value="<?php echo $row['lastname'];?>">
    </div>
    <div>
    <label for="age">age</label>
    <input type="text" name="age" id="age" value="<?php echo $row['age'];?>"> 
    </div><br>
    <div>
    <input type="submit" class="btn btn-success" name="update_students" value="UPDATE">
    </div>
    </form>

<?php include 'footer.php' ?>