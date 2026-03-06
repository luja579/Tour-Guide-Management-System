<?php
include('navbar.php');
?>
<?php
// Database configuration
include('connect.php');
// Get the destination ID from the URL
$id = isset($_GET['destination_id']) ? intval($_GET['destination_id']) : 0;

// Fetch the destination details from the database
$sql = "SELECT * FROM destination WHERE destination_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if a destination was found
if ($result->num_rows > 0) {
    $destination = $result->fetch_assoc();
} else {
    echo "Destination not found.";
    exit;
}

// Fetch packages related to the destination
$sql_packages = "SELECT * FROM package WHERE destination_id = ?";
$stmt_packages = $conn->prepare($sql_packages);
$stmt_packages->bind_param("i", $id);
$stmt_packages->execute();
$result_packages = $stmt_packages->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($destination['title']); ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        
        .navbar {
    background-color:rgb(58, 6, 248); /* Change this color to your desired background color */
}

/* General Styles */
body {
    font-family: Arial, sans-serif; /* Set a clean font for the body */
    background-color: #f4f4f4; /* Light background color for the body */
    color: #333; /* Dark text color for better readability */
}

.container {
    max-width: 800px; /* Limit the width of the container */
    margin: auto; /* Center the container */
    padding: 20px; /* Add padding around the content */
    background-color: #ffffff; /* White background for the container */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow effect */
}

/* Navbar Styles */
.navbar {
    background-color: rgb(58, 6, 248); /* Navbar background color */
}

/* Title Styles */
h1 {
    font-size: 2.5rem; /* Increase the font size for the title */
    color: #343a40; /* Dark color for the title */
    margin-bottom: 20px; /* Space below the title */
}

/* Section Header Styles */
h4 {
    margin-top: 20px; /* Space above the section headers */
    color: #495057; /* Darker color for section headers */
}

/* Image Styles */
.img-fluid {
    max-width: 100%; /* Ensure the image is responsive */
    height: auto; /* Maintain aspect ratio */
    border-radius: 8px; /* Rounded corners for the image */
}

/* List Group Styles */
.list-group-item {
    background-color: #ffffff; /* White background for list items */
    border: 1px solid #dee2e6; /* Light border for list items */
    border-radius: 5px; /* Rounded corners for list items */
    margin-bottom: 10px; /* Space between list items */
}

/* Button Styles */
.btn-primary {
    background-color: #007bff; /* Primary button color */
    border-color: #007bff; /* Border color for the button */
}

.btn-primary:hover {
    background-color: #0056b3; /* Darker shade on hover */
    border-color: #0056b3; /* Darker border on hover */
}

/* Margin Utility Classes */
.mt-4 {
    margin-top: 1.5rem; /* Consistent spacing for margin-top */
}

.mt-5 {
    margin-top: 3rem; /* Larger spacing for margin-top */
}

/* Text Centering */
.text-center {
    text-align: center; /* Center align text */
}
    </style>
</head>
<body>

<div class="container mt-5">
    <h1 class="text-center"><?php echo htmlspecialchars($destination['title']); ?></h1>
    <div class="text-center">
        <img src="<?php echo htmlspecialchars($destination['image']); ?>" alt="<?php echo htmlspecialchars($destination['title']); ?>" class="img-fluid rounded">
    </div>
    <div class="mt-4">
        <h4>Description:</h4>
        <p><?php echo nl2br(htmlspecialchars($destination['description'])); ?></p>
    </div>

    <div class="mt-4">
        <h4>Packages:</h4>
        <?php if ($result_packages->num_rows > 0) { ?>
            <ul class="list-group">
                <?php while ($package = $result_packages->fetch_assoc()) { ?>
                    <li class="list-group-item">
                        <h5><?php echo htmlspecialchars($package['package_name']); ?></h5>
                        <p>Duration: <?php echo htmlspecialchars($package['duration']); ?></p>
                        <p>Facilities: <?php echo htmlspecialchars($package['facilities']); ?></p>
                        <p>Fee: Rs  <?php echo htmlspecialchars(number_format($package['fee'], 2)); ?></p>
                        <p>Company: <?php echo htmlspecialchars($package['company']); ?></p>
                    </li>
                    <div>
    <a href="booking.php?package_id=<?php echo htmlspecialchars($package['package_id']); ?>&destination_id=<?php echo htmlspecialchars($id); ?>" class="btn btn-primary">Book now</a>
</div>
                    <?php } ?>
            </ul>
        <?php } else { ?>
            <p>No packages available for this destination.</p>
        <?php } ?>
    </div>

    <div class="text-center mt-4">
        <a href="destination.php" class="btn btn-primary">Back to Destinations</a> <!-- Link back to the main page -->
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
// Close the connection
$conn->close();
?>