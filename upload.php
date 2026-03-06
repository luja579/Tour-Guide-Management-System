<?php
// Database configuration
$host = 'localhost'; // Database host
$db = 'journease'; // Database name
$user = 'root'; // Database username
$pass = ''; // Database password

// Create a connection
$conn = new mysqli($host, $user, $pass, $db);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['sname'];
    $description = strip_tags($_POST['description']);
    $imagePath = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);

        // Check if the uploads directory exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true); // Create the directory if it doesn't exist
        }

        // Attempt to move the uploaded file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            echo "Error: Unable to move the uploaded file.";
            exit; // Stop execution if the file upload fails
        }
    } else {
        echo "Error: No file uploaded or there was an upload error.";
        exit; // Stop execution if no file was uploaded
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO destination (title, description, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $imagePath); // Bind the parameters

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('New destination created successfully'); window.location='destination_index.php';</script>";
        // header("Location:admin.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
   $stmt->close();
   $conn->close();
}
?>