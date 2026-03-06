<?php
include('connect.php');

if (isset($_POST['booking_id']) && isset($_POST['status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    $sql = "UPDATE booking SET status = '$status' WHERE booking_id = '$booking_id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo 'Status updated successfully';
    } else {
        echo 'Error updating status';
    }
}
?>