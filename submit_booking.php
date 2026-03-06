<?php
session_start();
?>

<!-- Check Login Status Before Booking -->
<?php
session_start();
if (!isset($_SESSION['username'])) {
    // User is not logged in, redirect to login page
    header("Location: login.php");
    exit();
}
?>

<!-- Modify the Booking Form Submission -->
<?php
session_start();
if (!isset($_SESSION['username'])) {
    // User is not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// Process the booking here
// Example: Save booking details to the database
?>

<!-- Display a Message for Unauthenticated Users -->
<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "You must be logged in to book a tour. Please <a href='login.php'>log in</a>.";
    exit();
}
?>