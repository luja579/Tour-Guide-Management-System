<?php
include 'connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    
    // Update booking status to "Cancelled" and add a cancellation message
    $cancel_message = "User has cancelled the booking.";
    $sql = "UPDATE booking SET status='Cancelled', message=? WHERE booking_id=?";
    
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "si", $cancel_message, $booking_id);
        mysqli_stmt_execute($stmt);
        
        $_SESSION['success'] = "Booking cancelled successfully.";
    } else {
        $_SESSION['error'] = "Error cancelling the booking.";
    }
    
    mysqli_close($conn);
    header("Location: booking_status.php");
    exit();
}
?>
