<?php include('db_con.php');  ?>




<?php

if (isset($_GET['id'])) {
    $id = $_GET['id'];

}
$query = "delete from `students`where `id` = '$id' ";

$result = mysqli_query($con,$query);

if (!$result) {
    die("query failed". mysqli_error($con));
}
else{
    header('location:index.php?message= you have deleted the record.');
}

?>