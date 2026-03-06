<?php
$id= $_GET['destination_id'];
include('connect.php');
$sql = "DELETE FROM destination WHERE destination_id='$id'";

mysqli_query($conn,$sql);
mysqli_close($conn);
header("Location:destination_index.php");
?>