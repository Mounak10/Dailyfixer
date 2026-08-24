<?php

include 'db.php';

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    padding:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ccc;
    padding:12px;
    text-align:center;
}

th{
    background:#6200EE;
    color:white;
}

h1{
    text-align:center;
}
.home-btn{
    position:absolute;
    top:20px;
    right:20px;
    background:#6200EE;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
}

.home-btn:hover{
    background:#4b00b5;
}

</style>

</head>

<body>
    <a href="homepg.php" class="home-btn">
    🏠 Home
</a>

<h1>Admin Dashboard</h1>

<table>

<tr>

<th>ID</th>
<th>Service</th>
<th>Provider</th>
<th>Date</th>
<th>Time</th>


</tr>

<?php

$sql = "SELECT * FROM bookings";

$result = mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['service']; ?></td>

<td><?php echo $row['provider']; ?></td>

<td><?php echo $row['booking_date']; ?></td>

<td><?php echo $row['booking_time']; ?></td>


</tr>

<?php

}

?>

</table>


<br><br>

<center>

<a href="admin_feedback.php">

<button style="
background:#6200EE;
color:white;
padding:12px 25px;
border:none;
border-radius:8px;
cursor:pointer;
font-size:16px;
">

Feedback Approval

</button>

</a>

</center>

</body>
</html>
</body>
</html>