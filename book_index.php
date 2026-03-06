<?php
include('header.php');
?>


<link rel="stylesheet" href="style.css">
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title">List of Bookings</h3><br><br>

        <?php
    include('connect.php');
    $id = $_SESSION["id"]; 
    $role = $_SESSION["role"]; 
    
    if ($role == 'admin') {
        $sql = "SELECT * FROM booking 
        JOIN 
        user ON booking.user_id = user.id 
    JOIN 
        package ON booking.package_id = package.package_id
    JOIN 
        destination ON booking.destination_id = destination.destination_id ORDER BY booking.booking_id DESC ";
    } else {
        $sql = "SELECT * FROM booking 
    JOIN 
    user ON booking.user_id = user.id 
JOIN 
    package ON booking.package_id = package.package_id
JOIN 
    destination ON booking.destination_id = destination.destination_id WHERE package.user_id = '$id' ORDER BY booking.booking_id DESC";
    }
    
    // $sql="SELECT *FROM booking";
   $result= mysqli_query($conn,$sql) or die("error in sql");
   ?>

        <div class="card-body">
        <!-- You can add your table or list of bookings here -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th> User </th>
                    <th> Package name</th>
                    <th> Destination</th>
                    <th>Booking-from Date</th>
                    <th>Booking-upto Date</th>
                    <th> Person</th>
                    <th>Contact</th>
                    <th> Package Price</th>
                    <th> Status </th>
                    <th> Message</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
        if(mysqli_num_rows($result)>0){
            while($row=mysqli_fetch_assoc($result)){
        ?>

            <tr>
                
                <td><?php echo $row['name']?></td>
                <td><?php echo $row['package_name']?></td>
                <td><?php echo $row['title']?></td>
                <td><?php echo $row['booking_from']?></td>
                <td><?php echo $row['booking_upto']?></td>
                <td><?php echo $row['no_of_people']?></td>
                <td><?php echo $row['contact']?></td>
                <td><?php echo $row['fee']?></td>
                <td>
    <select name="status" id="status" onchange="updateStatus(<?php echo $row['booking_id']; ?>, this.value)">
        <option value="Pending" <?php if($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
        <option value="Confirmed" <?php if($row['status'] == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
        <option value="Cancelled" <?php if($row['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
    </select>
</td>
<script>
    function updateStatus(booking_id, status) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'update_status.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('booking_id=' + booking_id + '&status=' + status);
    }
</script>
<td><?php echo !empty($row['message']) ? htmlspecialchars($row['message']) : 'No message'; ?></td>
                <td>
                <!-- <a href='book_edit.php?booking_id=<?php echo $row['booking_id']; ?>'>Edit</a> -->
                <a href='book_delete.php?booking_id=<?php echo $row['booking_id'];?>' >Delete</a>
            </tr>
             <?php }
     ?>       
                <!-- Example row, replace with dynamic data -->
                
                <!-- Add more rows as needed -->
            </tbody>
        </table>
        <?php
    }else{
        echo "<h1>no data</h1>";
    }
    ?>
