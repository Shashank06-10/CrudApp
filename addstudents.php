<?php include 'dbcon.php' ?>
<?php include 'header.php'?>

    <h2>ADD STUDENTS</h2>
    <form method="POST" action="insert_data.php">
    <!-- <div>
    <label for="id">ID</label>
    <input type="text" name="ID" id="id">
    </div> -->
    <div>
    <label for="first">firstname</label>
    <input type="text" name="f_name" id="first">
    </div>
    <div>
    <label for="last">lastname</label>
    <input type="text" name="l_name" id="last">
    </div>
    <div>
    <label for="age">age</label>
    <input type="text" name="age" id="age">
    </div>
    <div>
    <input type="submit" value="Submit">
    </div>
</form>



<?php include 'footer.php' ?>