
<?php
include('header.php');
?>

<link rel="stylesheet" href="style.css">
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title">List of destinations</h3><br><br>
        <?php
    include('connect.php');
    $sql="SELECT *FROM destination ORDER BY title ASC";
   $result= mysqli_query($conn,$sql) or die("error in sql");
?>
        <div class="card-body">
            <table class="table table-bordered">
            <thead>
                <tr>
                    <th> Title</th>
                    <th> Description</th>
                    <th> Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
           
            <?php
        if(mysqli_num_rows($result)>0){
            while($row=mysqli_fetch_assoc($result)){
        ?>

            <tr>
                <td><?php echo $row['title']?></td>
                <td><?php echo $row['description']?></td>
                <td><?php echo $row['image']?></td>
                <td>
                <a href='destination_edit.php?destination_id=<?php echo $row['destination_id']; ?>'>Edit</a>
                    <a href='destination_delete.php?destination_id=<?php echo $row['destination_id'];?>' >Delete</a>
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
    </div>
            <div>
        <button class="add"><a href='description.php'>Add destination</a></button>
        </div>
<style>
    button.add{
        background-color:  antiquewhite;
        
    }
    button.add:hover{
        background-color: brown;
    }
</style>