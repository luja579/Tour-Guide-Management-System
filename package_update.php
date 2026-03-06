<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $duration = $_POST['duration'];
    $facilities = $_POST['facilities'];
    $fee = $_POST['fee'];
    $company = $_POST['company'];

    // Prepare the SQL statement to update the package
    $stmt = $conn->prepare("UPDATE package SET package_name = ?, duration = ?, facilities = ?, fee = ?, company = ? WHERE package_id = ?");
    $stmt->bind_param("sssssi", $name, $duration, $facilities, $fee, $company, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Package updated successfully'); window.location='package_index.php';</script>";
        // Redirect or display success message
    } else {
        echo "Error updating package: " . $stmt->error;
    }
    $stmt->close();
}else{
    echo "Invalid request method.";
}
$conn->close();
?>