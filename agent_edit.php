<?php
include('connect.php');
include('header.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statement to fetch agent details
    $stmt = $conn->prepare("SELECT * FROM user WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if agent exists
    if ($result->num_rows > 0) {
        $agent = $result->fetch_assoc();
    } else {
        echo "No agent found with this ID.";
        exit;
    }
} else {
    echo "No ID provided.";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];

    // Use prepared statement to update agent details
    $updateStmt = $conn->prepare("UPDATE user SET name=?, email=?, address=?, contact=? WHERE id=?");
    $updateStmt->bind_param("ssssi", $name, $email, $address, $contact, $id);

    if ($updateStmt->execute()) {
        echo "<script>alert('Agent updated successfully'); window.location='agent.php';</script>";
    } else {
        echo "Error updating agent: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Agent</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Agent</h2><br><br>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $agent['id']; ?>">

            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($agent['name']); ?>" required><br><br>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($agent['email']); ?>" required><br><br>

            <label for="address">Address</label>
            <input type="text" name="address" id="address" value="<?php echo htmlspecialchars($agent['address']); ?>" required><br><br>

            <label for="contact">Contact</label>
            <input type="text" name="contact" id="contact" value="<?php echo htmlspecialchars($agent['contact']); ?>" required><br><br>

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>