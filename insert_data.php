<?php
include 'db_con.php';
if (isset($_POST['add_students'])) {

    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $age = $_POST['age'];

    if ($fname == "" || empty($fname)) {
        header('location:index.php?message=you need to fill in the first name!');
        exit();
    } else {
        $query = "insert into `students`(`first_name`,`last_name`,`age`) values('$fname','$lname','$age')";

        $result = mysqli_query($con, $query);


        if (!$result) {
            die("query failed" . mysqli_error($con));
        } else {
            header('location:index.php?message=your add data successfully');
            
        }
    }
}
