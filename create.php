<?php
include 'config.php';

$name  = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event = $_POST['event_name'];
$hadir = 0;

$query = "INSERT INTO participants (name, email, phone, event_name, hadir)
          VALUES ('$name', '$email', '$phone', '$event', $hadir)";

mysqli_query($conn, $query);

header("Location: index.php");
?>
