<?php

session_start();

$conn = new mysqli("localhost","root","","dailyfixers");

if($conn->connect_error){
    die("Connection Failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$rating = $_POST['rating'];
$feedback = $_POST['feedback'];
$service = $_POST['service'];
// Check whether user booked a service

$check = $conn->query("
SELECT *
FROM bookings
WHERE email='$email'
");

if($check->num_rows == 0){

    echo "<script>
    alert('Only customers who booked a service can give feedback');
    window.location.href='feedback.html';
    </script>";

    exit();

}

$sql = "INSERT INTO feedback
(name,email,service,rating,feedback)

VALUES

('$name','$email','$service','$rating','$feedback')";
if($conn->query($sql)==TRUE){
    echo "<h2>Thank You!</h2>";
    header("Location:feedback_success.html");
exit();
}
else{
    echo "Error: ".$conn->error;
}

$conn->close();

?>