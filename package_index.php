
<?php
include('header.php');
?>

<link rel="stylesheet" href="style.css">
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">List of Package</h3><br><br>
        <?php
        include('connect.php');
        
        // Updated SQL query to join package and destination tables
        // $sql = "SELECT p.*, d.title AS destination_name 
        //         FROM package p 
        //         JOIN destination d ON p.destination_id = d.id";
        $id = $_SESSION["id"]; 
$role = $_SESSION["role"]; 

if ($role == 'admin') {
    $sql = "SELECT * FROM package 
            JOIN destination ON package.destination_id = destination.destination_id ORDER BY package.package_name ASC";
} else {
    $sql = "SELECT * FROM package 
            JOIN destination ON package.destination_id = destination.destination_id
            WHERE package.user_id = '$id' ORDER BY package.package_name ASC ";
}
        $result = mysqli_query($conn, $sql) or die("error in sql");
        ?>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Destination Title</th>
                        <th>Package Name</th>
                        <th>Duration</th>
                        <th>Facilities</th>
                        <th>Fee</th>
                        <th>Company</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['title']; ?></td> <!-- Displaying destination name -->
                        <td><?php echo $row['package_name']; ?></td>
                        <td><?php echo $row['duration']; ?></td>
                        <td><?php echo $row['facilities']; ?></td>
                        <td>Rs-<?php echo $row['fee']; ?></td>
                        <td><?php echo $row['company']; ?></td>
                        <td>
                            <a href='package_edit.php?package_id=<?php echo $row['package_id']; ?>'>Edit</a>
                            <a href='package_delete.php?package_id=<?php echo $row['package_id']; ?>'>Delete</a>
                        </td>
                    </tr>
                <?php 
                    }
                } else {
                    echo "<h1>No Package</h1>";
                }
                ?>
                </tbody>
            </table>
        </div>
        <div>
            <button><a href='package_package.php'>Add Package</a></button>
        </div>
    </div>
</div>