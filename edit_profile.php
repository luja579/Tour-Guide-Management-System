<?php
include('navbar.php');


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'connect.php';

$user_id = $_SESSION['user_id'];

// Get current user details
$sql = "SELECT * FROM user WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_details = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $role = $_POST['role'];

    // Update the user's details
    $sql_update = "UPDATE user SET name = ?, email = ?, address = ?, contact = ?, role = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "sssssi", $name, $email, $address, $contact, $role, $user_id);

    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Profile updated successfully!'); window.location='user_profile.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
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
        <h2>Edit Profile</h2>

        <form method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($user_details['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user_details['email']); ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" name="address" id="address" class="form-control" value="<?php echo htmlspecialchars($user_details['address']); ?>" required>
            </div>

            <div class="form-group">
                <label for="contact">Contact</label>
                <input type="text" name="contact" id="contact" class="form-control" value="<?php echo htmlspecialchars($user_details['contact']); ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" id="role" class="form-control" required >
                    <option value="user" <?php echo ($user_details['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                </select>
            </div>
            <!-- <div class="form-group">
    <label for="role">Role</label>
    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user_details['role']); ?>" readonly>
</div> -->


            <button type="submit" class="btn btn-primary">Update Profile</button><br><br>
               <button> <a href="user_profile.php">Back To Profile</a></button>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
