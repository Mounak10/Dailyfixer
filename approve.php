<?php

$conn = new mysqli("localhost","root","","dailyfixers");

$id = $_GET['id'];

$conn->query("UPDATE feedback
SET status='Approved'
WHERE id='$id'");

header("Location: admin_feedback.php");

?>