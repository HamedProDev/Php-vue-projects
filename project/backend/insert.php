<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include "dbconn.php";

$fullname = $_POST['fullname'];
$gender = $_POST['gender'];

$sql = "INSERT INTO users(fullname, gender)
VALUES('$fullname', '$gender')";

if(mysqli_query($conn, $sql)){
    echo " ";
}else{
    echo "Insert Failed";
}

?>
