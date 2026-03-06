<?php
include('header.php');
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $place = $_POST['place'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Check if there is an existing record
    $query = "SELECT * FROM contact LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Update existing contact details
        $sql = "UPDATE contact SET contact_title='$title', place='$place', email='$email', phone='$phone' WHERE contact_id=1";
    } else {
        // Insert new contact details
        $sql = "INSERT INTO contact (contact_title, place, email, phone) VALUES ('$title', '$place', '$email', '$phone')";
    }

    if (mysqli_query($conn, $sql)) {
    
        // echo "Contact details updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$query = "SELECT * FROM contact LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

?>
<link rel="stylesheet" href="style.css">
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title">Contact</h3><br><br>
<style>
    form {
    width: 50%;
    margin: 20px auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #333;
}

input[type="text"],
input[type="email"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

button {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    border: none;
    color: white;
    font-size: 18px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s ease;
}

button:hover {
    background-color: #0056b3;
}

</style>
<form method="POST" action="">
    <label>Title:</label>
    <input type="text" name="title" value="<?php echo $row['contact_title'] ?? ''; ?>" required><br>

    <label>Place:</label>
    <input type="text" name="place" value="<?php echo $row['place'] ?? ''; ?>" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $row['email'] ?? ''; ?>" required><br>

    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo $row['phone'] ?? ''; ?>" required><br>

    <button type="submit">Update Contact</button>
</form>
