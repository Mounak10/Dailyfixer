<?php
session_start();

include 'db.php';
$email = $_SESSION['email'];
$service = $_POST['service'];
$provider = $_POST['provider'];
$date = $_POST['date'];
$time = $_POST['time'];



$sql = "INSERT INTO bookings
(email,service,provider,booking_date,booking_time)

VALUES
('$email','$service','$provider','$date','$time')";

if(mysqli_query($conn,$sql)){

?>

<!DOCTYPE html>
<html>
<head>

<title>Booking Confirmation</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    padding:30px;
}

.container{
    background:white;
    max-width:500px;
    margin:auto;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h1{
    color:green;
    text-align:center;
}

.details{
    margin-top:20px;
    line-height:2;
}

input,button{
    width:100%;
    padding:12px;
    margin-top:15px;
}

button{
    background:#6200EE;
    color:white;
    border:none;
    cursor:pointer;
}
.back-btn{
    position:fixed;
    top:20px;
    left:20px;
    background:#6200EE;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:25px;
    z-index:9999;
    width:auto !important;
    display:inline-block;
}

.back-btn:hover{
    background:#7b2cff;
    color:white;
}
</style>

</style>

</head>

<body>
   <a href="javascript:history.back()" class="back-btn"> Back</a>
<div class="container">

<h1>
 Booking Successful
</h1>

<div class="details">

<b>Service:</b>
<?php echo $service; ?>

<br>

<b>Provider:</b>
<?php echo $provider; ?>

<br>

<b>Date:</b>
<?php echo $date; ?>

<br>

<b>Time:</b>
<?php echo $time; ?>

<br><br>

<a href="feedback.html">
    <button type="button">
        Give Feedback
    </button>
</a>
<div style="text-align:center; margin-top:20px;">
    <a href="homepg.php">
        <button class="home-btn">
            Go To Home
        </button>
    </a>
</div>
</form>

</div>

</body>
</html>

<?php

}else{

    echo mysqli_error($conn);

}

?>