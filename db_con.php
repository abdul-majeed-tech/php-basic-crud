<?php
$server= "localhost";
$username = "root";
$password = "";
$database = "crud-operation";

$con = mysqli_connect($server,$username,$password,$database);

if (!$con) {
    die ("connection failed:" . mysqli_connect_error());
}

?>