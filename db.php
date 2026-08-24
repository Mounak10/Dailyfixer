<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "daily";

$conn = mysqli_connect($host,$user,$password,$database);

if(!$conn){
    die("Connection Failed");
}

?>