<?php
// Start the session if needed
session_start();

// Include the database connection
include('connect.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $id = $_POST['id'];
    $fromdate = $_POST['fromdate'];
    $uptodate = $_POST['uptodate'];
    $num_of_person = $_POST['num_of_person'];
    $message = $_POST['message'];

    // Prepare the SQL statement to update the booking
    $sql = "UPDATE booking 
            SET booking_from = ?, booking_upto = ?, no_of_people = ?, message = ? 
            WHERE booking_id = ?";
    $stmt = $conn->prepare($sql);

    // Check if the prepare() method succeeded
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ssssi", $fromdate, $uptodate, $num_of_person, $message, $id);

    // Execute the statement
    if ($stmt->execute()) {
        // Success, redirect to the bookings list
        header("Location: book_index.php?message=Booking updated successfully");
        exit(); // Always exit after a redirect
    } else {
        // Handle error
        echo "Error updating record: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
} else {
    echo "Invalid request method.";
}

// Close the database connection
$conn->close();
?>