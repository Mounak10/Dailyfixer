<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$check = "SELECT * FROM users WHERE email='$email'";

$result = mysqli_query($conn,$check);

if(mysqli_num_rows($result)>0){

    echo "<script>
    alert('User already registered');
    window.location.href='register.html';
    </script>";

}else{

$sql = "INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

if(mysqli_query($conn,$sql)){

    echo "<script>
    alert('Registration Successful');
    window.location.href='login.html';
    </script>";

}else{

    echo 'Database Error';

}

}

}

?>