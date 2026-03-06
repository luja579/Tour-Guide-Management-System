<?php
$id= $_GET['booking_id'];
include('connect.php');
$sql = "DELETE FROM booking WHERE booking_id='$id'";

mysqli_query($conn,$sql);
mysqli_close($conn);
header("Location:book_index.php");
?>