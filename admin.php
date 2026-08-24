<?php

if(!isset($_POST['username']) || !isset($_POST['password'])){
    header("Location: admin.html");
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

if($username=="admin" && $password=="admin123"){

    header("Location: dashboard.php");
    exit();

}else{

    header("Location: admin.html?error=1");
    exit();

}

?>