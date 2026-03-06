<?php
$id= $_GET['package_id'];
include('connect.php');
$sql = "DELETE FROM package WHERE package_id='$id'";

mysqli_query($conn,$sql);
mysqli_close($conn);
header("Location:package_index.php");
?>