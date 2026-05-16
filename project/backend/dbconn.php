<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "simpledb";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Database Failed");
}
else{
    echo 'the database works';
}

?>