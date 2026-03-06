<?php
include('connect.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statement to delete agent
    $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Agent deleted successfully'); window.location='agent.php';</script>";
    } else {
        echo "<script>alert('Error deleting agent'); window.location='agent.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('No agent ID provided'); window.location='agent.php';</script>";
}

$conn->close();
?>
