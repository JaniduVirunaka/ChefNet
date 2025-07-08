<?php

//database connection

$host = "localhost";
$username = "root";
$password = "";
$database = "chefnet";

$conn = mysqli_connect($host, $username, $password, $database);

//check connection

if(!$conn){
    die("connection faild :" .mysqli_connect_error());
}

?>
