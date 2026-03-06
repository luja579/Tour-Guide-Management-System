<?php
// Include database connection
include("connect.php");

session_start();

if(isset($_SESSION['user_id']))
{
	unset($_SESSION['user_id']);

}


header("Location:login.php");
// Close the database connection
$conn->close();
?>