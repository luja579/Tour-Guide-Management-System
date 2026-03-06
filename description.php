<?php
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
      .add{
        margin-top: 20px; /* Add some space from the top */
            text-align: center;
            margin-right: 50;
      }
  #textarea {
    width: 200%; /* Set width to 100% of the parent container */
    height: 200px; /* Set a specific height */
  }
  .form-container {
            width: 50%; /* Set a width for the form container */
            text-align: center; /* Center-align text inside the container */
            border: 2px solid #007BFF; /* Border color */
            border-radius: 10px; /* Rounded corners */
            padding: 20px; /* Space inside the box */
            background-color: #f9f9f9; /* Light background color */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            margin-top: 20px;
        }
</style>
</head>
<body>
  <div class="add">
  <h2>Add Destination</h2><br><br>
    <form method="post" enctype="multipart/form-data" action="upload.php">
    Title:<input type="text" name="sname" id="name" required><br><br>
      Description:<textarea id="textarea" name="description" required></textarea><br><br>
      Image:<input type="file" name="image" required><br><br>
      <input type="submit" value="Submit">
    </form>
    </div>
    </body>
</html>
<!-- nze4fr597uk1fi56aky200n0qvgtd54ntpy4nnyd93t855ob -->