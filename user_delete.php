<?php
include('connect.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statement to delete agent
    $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('User deleted successfully'); window.location='user.php';</script>";
    } else {
        echo "<script>alert('Error deleting user'); window.location='user.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('No agent ID provided'); window.location='user.php';</script>";
}

$conn->close();
?>
