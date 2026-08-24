<?php

session_start();

include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
        WHERE email='$email'
        AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    $_SESSION['email'] = $row['email'];

    echo "
    <script>
    alert('Login Successful');
    window.location.href='ser.html';
    </script>
    ";

}else{

    echo "
    <script>
    alert('Invalid Email or Password');
    window.location.href='login.html';
    </script>
    ";

}

?>