<?php
// Start the session if needed
session_start();

// Include the database connection
include('connect.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $id = $_POST['id'];
    $title = $_POST['sname'];
    $description = strip_tags($_POST['description']);
    
    // Fetch the existing image path from the database
    $stmt = $conn->prepare("SELECT image FROM destination WHERE destination_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $existingImagePath = $result->fetch_assoc()['image'];
    
    $imagePath = $existingImagePath; // Default to existing image path

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = ""; // Specify the directory to save the uploaded image
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);
        
        // Ensure the directory exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Create the directory if it doesn't exist
        }
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile; // Update the image path if upload is successful
        } else {
            echo "Error uploading file.";
        }
    }

    // Prepare the SQL statement to update the booking
    $stmt = $conn->prepare("UPDATE destination SET title = ?, description = ?, image = ? WHERE destination_id = ?");
    $stmt->bind_param("sssi", $title, $description, $imagePath, $id);

    // Execute the statement
    if ($stmt->execute()) {
        // Success, redirect to the bookings list
        echo "<script>alert('Destination updated successfully'); window.location='destination_index.php';</script>";
        // header("Location: destination_index.php?message= updated successfully");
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