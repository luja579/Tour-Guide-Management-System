<?php
// Start the session if needed

// Include the database connection
include('connect.php');
include('header.php');

// Check if the ID is set in the GET request
if (isset($_GET['destination_id'])) {
    $id = $_GET['destination_id'];

    // Prepare the SQL statement to fetch the booking details
    $stmt = $conn->prepare("SELECT * FROM destination WHERE destination_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the booking exists
    if ($result->num_rows > 0) {
        $destination = $result->fetch_assoc();
    } else {
        echo "No destination found with this ID.";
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
    <title>Edit destination</title>
    <script src="tinymce/js/tinymce/tinymce.min.js"></script>
    <!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/nze4fr597uk1fi56aky200n0qvgtd54ntpy4nnyd93t855ob/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    <link rel="stylesheet" href="style.css"> <!-- Optional: Link to your CSS file -->
</head>
<body>
    <div class="container">
        <h2>Edit Destination</h2><br><br>
        <form id="editForm" method="POST" action="destination_update.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $destination['destination_id']; ?>">
        <label for="title">Title</label>
        <input type="text" name="sname" id="name" value="<?php echo $destination['title']; ?>"><br><br>
        Description:
        <textarea id="textarea" name="description"><?php echo htmlspecialchars($destination['description']); ?></textarea><br><br>
        <label for="image">Image:</label>
        <input type="file" name="image"><br><br>
        
        <!-- Display existing image -->
        <?php if (!empty($destination['image'])): ?>
            <img src="<?php echo htmlspecialchars($destination['image']); ?>" alt="Current Image" style="max-width: 200px; max-height: 200px;"><br>
        <?php endif; ?>

        <button type="submit">Update</button>
    </form>
    </div>
</body>
</html>