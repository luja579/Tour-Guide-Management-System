<?php
include('header.php');
include('connect.php');
$sql = "SELECT * FROM user WHERE role = 'agent' ORDER BY user.id ASC ";
$result = $conn->query($sql);

?>
<link rel="stylesheet" href="style.css">
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title">Agents List</h3><br><br>
        <body>
<div class="card-body">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <tr>
                            <td><?php echo $row['name']?></td>
                            <td><?php echo $row['email']?></td>
                            <td><?php echo $row['address']?></td>
                            <td><?php echo $row['contact']?></td>
                            <td>
                <a href='agent_edit.php?id=<?php echo $row['id']; ?>'>Edit</a>
                    <a href='agent_delete.php?id=<?php echo $row['id'];?>' >Delete</a></td>

                          </tr>
                          <?php
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No agent found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<div>
        <button ><a href='add_agent.php'>Add New Agent</a></button>
        </div>
</body>
</html>

<?php
$conn->close();
?>