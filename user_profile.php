<?php
include('navbar.php');
?>

<?php
// session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

include 'connect.php';  // Include the database connection

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

// Query to get user details
$sql = "SELECT * FROM user WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

// Check if the statement was prepared successfully
if ($stmt === false) {
    die("Error preparing the query: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $user_id);  // Bind the user_id parameter
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Fetch user details
$user_details = mysqli_fetch_assoc($result);

// Close the connection
mysqli_close($conn); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
    max-width: 700px; /* Limit the width of the container */
    margin: auto; /* Center the container */
    padding: 60px; /* Add padding around the content */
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
        <h2>Your Profile</h2>

        <?php if ($user_details): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($user_details['name']); ?></h5>
                    <p class="card-text">
                        <strong>Email:</strong> <?php echo htmlspecialchars($user_details['email']); ?><br>
                        <strong>Phone:</strong> <?php echo htmlspecialchars($user_details['contact']); ?><br>
                        <strong>Address:</strong> <?php echo htmlspecialchars($user_details['address']); ?><br>
                    </p>
                </div>
            </div>
        <?php else: ?>
            <p>User details not found.</p>
        <?php endif; ?>

        <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
