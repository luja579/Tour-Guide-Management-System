<?php
session_start();
include 'connect.php';

// Check if the user is logged in

// Check if the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate required fields
    if (!isset($_POST['package_name']) || !isset($_POST['destination_title']) || !isset($_POST['username'])) {
        die("Required data is missing. Please ensure all fields are filled.");
    }

    // Retrieve form data
    $date = $_POST['fromdate'];
    $datetime = $_POST['uptodate'];
    $persons = $_POST['SelectPerson'];
    $special_request = $_POST['message'];
    $package_name = $_POST['package_name']; // Package name
    $destination_title = $_POST['destination_title']; // Destination title
    $username = $_POST['username']; // User name

    // Prepare SQL query using prepared statements
    $sql = "INSERT INTO booking (user_id, package_id, destination_id, booking_from, booking_upto, no_of_people, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    // Bind parameters to the prepared statement
    $stmt->bind_param("iiissis", $username, $package_name, $destination_title, $date, $datetime, $persons, $special_request);

    // Execute the query
    if ($stmt->execute()) {
        
        // header("Location: index.php"); 
        echo "<script type='text/javascript'>
                alert('Booking completed successfully!');
                window.location.href = 'destination.php';
              </script>";
        exit;
    } else {
        die("Error inserting booking: " . $stmt->error);
    }

    // Close the statement and connection
    $stmt->close();
    mysqli_close($conn);
}
?>