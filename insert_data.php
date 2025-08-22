<?php include 'dbcon.php' ?>
<?php
        // $ID=$_post['ID'];
    $fname=$_POST['f_name'];
    $lname=$_POST['l_name'];
    $age=$_POST['age'];

    if($fname == " " || empty($fname)){
        header('location:index.php?mesaage=you need to fill firstname');
    }
    elseif($lname == " " || empty($lname)){
        header('location:index.php?message=You need to fill the last name!');
    }
    elseif($age == " " || empty($age)){
        header('location:index.php?message=You need to fill the age!');
    }
    else {
        $query="insert into `students` (`firstname`, `lastname`, `age`) values ('$fname','$lname','$age')";
        $result= mysqli_query($conn, $query);
        if(!$result){
            die ("insertion failed".mysqli_error());
        }
        else{
            header('location:index.php?message=you msg inserted');
        }

    }
?>
