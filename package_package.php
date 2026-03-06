<?php
ob_start(); // Start output buffering
include('connect.php');
include('header.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $destination_id = $_POST['id']; 
    $name = $_POST['name'];
    $duration = $_POST['duration'];
    $facilities = $_POST['facilities'];
    $fee = $_POST['fee'];
    $company = $_POST['company'];
    $user_id = $_SESSION['id'];
    

    // Prepare the SQL statement
    $sql = "INSERT INTO package (destination_id,user_id, package_name, duration, facilities, fee, company) VALUES ('$destination_id','$user_id','$name', '$duration', '$facilities', '$fee', '$company')";
    
    // Execute the query and check for errors
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('New package created successfully'); window.location='package_index.php';</script>";
        exit;
    } else {
        die("Error in inserting: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Package</title>
    <style>
      .add {
        margin-top: 20px; /* Add some space from the top */
        text-align: center;
        margin-right: 50px; /* Fixed margin-right to include 'px' */
      }
    </style>
</head>
<body>
<div class="add">
  <h2>Add Package</h2><br><br>

    <form method="post" action="">
        <label>Destination ID:</label>
        <?php
        $sql = "SELECT * FROM destination";
        $result = mysqli_query($conn, $sql) or die("Error in sql");
        ?>
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <select name="id" required>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <option value="<?php echo $row['destination_id']?>"><?php echo $row['title']?></option>
                <?php } ?>
            </select>
        <?php } ?><br><br>

        <label>Name:</label>
        <input type="text" name="name" required><br><br>
        <label>Duration:</label>
        <input type="text" name="duration" required><br><br>
        <label>Facilities:</label>
        <input type="text" name="facilities" required><br><br>
        <label>Fee:</label>
        <input type="text" name="fee" required><br><br> <!-- Ensure this is a valid decimal -->
        <label>Company:</label>
        <input type="text" name="company" required><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</div>
</body>
</html>

<?php
ob_end_flush(); // Flush the output buffer and turn off output buffering
?>