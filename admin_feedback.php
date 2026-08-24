<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost","root","","dailyfixers");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM feedback");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Management</title>

    <style>
        body{
            font-family:Arial;
            padding:30px;
            background:#f5f5f5;
        }

        h2{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th,td{
            border:1px solid #ddd;
            padding:12px;
            text-align:center;
        }

        th{
            background:#6200EE;
            color:white;
        }

        a{
            text-decoration:none;
            color:green;
            font-weight:bold;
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
        
    </style>

</head>

<body>

<h2>Feedback Management</h2>
<a href="homepg.php" class="home-btn">
    🏠 Home
</a>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Feedback</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['feedback']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<?php

if($row['status']=="Pending"){

?>

<a href="approve.php?id=<?php echo $row['id']; ?>">
Approve
</a>

<?php

}else{

echo "Approved";

}

?>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>