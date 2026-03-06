<?php
// Start the session if needed

// Include the database connection
include('connect.php');
include('header.php');

// Check if the ID is set in the GET request
if (isset($_GET['package_id'])) {
    $id = $_GET['package_id'];
    // echo $id;die();

    // Prepare the SQL statement to fetch the package details
    $stmt = $conn->prepare("SELECT * FROM package WHERE package_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the package exists
    if ($result->num_rows > 0) {
        $package = $result->fetch_assoc();
    } else {
        echo "No package found with this ID.";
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
    <title>Edit Package</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional: Link to your CSS file -->
</head>
<body>
    <div class="container">
        <h2>Edit Package</h2><br><br>
        <form id="editForm" method="POST" action="package_update.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $package['package_id']; ?>">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($package['package_name']); ?>" required><br><br>

            <label for="duration">Duration</label>
            <input type="text" name="duration" id="duration" value="<?php echo htmlspecialchars($package['duration']); ?>" required><br><br>

            <label for="facilities">Facilities</label>
            <input type="text" name="facilities" id="facilities" value="<?php echo htmlspecialchars($package['facilities']); ?>" required><br><br>

            <label for="fee">Fee</label>
            <input type="text" name="fee" id="fee" value="<?php echo htmlspecialchars($package['fee']); ?>" required><br><br>

            <label for="company">Company</label>
            <input type="text" name="company" id="company" value="<?php echo htmlspecialchars($package['company']); ?>" required><br><br>

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>