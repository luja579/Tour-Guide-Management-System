<?php
// Start the session if needed

// Include the database connection
include('header.php');
include('connect.php');

// Check if the ID is set in the GET request
if (isset($_GET['booking_id'])) {
    $id = $_GET['booking_id'];

    // Prepare the SQL statement to fetch the booking details
    $stmt = $conn->prepare("SELECT * FROM booking  JOIN 
    user ON booking.user_id = user.id 
JOIN 
    package ON booking.package_id = package.package_id
JOIN 
    destination ON booking.destination_id = destination.destination_id WHERE booking.booking_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the booking exists
    if ($result->num_rows > 0) {
        $booking = $result->fetch_assoc();
    } else {
        echo "No booking found with this ID.";
        exit;
    }
} else {
    echo "No ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional: Link to your CSS file -->
</head>
<body>
    <div class="container">
        <h2>Edit Booking</h2>
        <form id="editForm" method="POST" action="book_update.php">
            <input type="hidden" name="id" value="<?php echo $booking['booking_id']; ?>">

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $booking['name']; ?>" readonly><br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $booking['email']; ?>" readonly><br><br>

            <label for="contact">Contact Number:</label>
            <input type="text" id="contact" name="contact" value="<?php echo $booking['contact']; ?>" readonly><br><br>

            <label for="fromdate">From Date</label>
        <input type="date" name="fromdate" class="form-control bg-white border-0" id="fromdate" placeholder="Date" data-target="#date3" data-toggle="datetimepicker" min="<?php echo date('Y-m-d'); ?>" /><br><br>

        <label for="uptodate">To Date</label>
        <input type="date" name="uptodate" class="form-control bg-white border-0" id="uptodate" placeholder="Date" data-target="#date3" data-toggle="datetimepicker" min="<?php echo date('Y-m-d'); ?>" /><br><br>

<script>
document.addEventListener("DOMContentLoaded", function() {
        var now = new Date();
        var year = now.getFullYear();
        var month = String(now.getMonth() + 1).padStart(2, '0'); 
        var day = String(now.getDate()).padStart(2, '0');
        
        var minDateTime = year + '-' + month + '-' + day ;
        document.getElementById('fromdate').setAttribute('min', minDateTime);
        document.getElementById('uptodate').setAttribute('min', minDateTime);

        // Update uptodate min attribute based on fromdate selection
        document.getElementById('fromdate').addEventListener('change', function() {
            var fromdate = this.value;
            document.getElementById('uptodate').setAttribute('min', fromdate);
        });

        // Update fromdate max attribute based on uptodate selection
        document.getElementById('uptodate').addEventListener('change', function() {
            var uptodate = this.value;
            document.getElementById('fromdate').setAttribute('max', uptodate);
        });
    });
        </script>

            <label for="destination">Destination:</label>
            <input type="text" id="destination" name="destination" value="<?php echo $booking['title']; ?>" readonly><br><br>

            <label for="num_of_person">Number of Persons:</label>
            <input type="number" id="num_of_person" name="num_of_person" value="<?php echo $booking['no_of_people']; ?>" required><br><br>

            <label for="message">Message:</label>
            <textarea id="message" name="message" readonly><?php echo $booking['message']; ?></textarea><br><br>

            <button type="submit">Update Booking</button>
        </form>
    </div>
</body>
</html>