<?php
include('navbar.php');
?>
        <!-- Navbar & Hero End -->

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Travel Destination</h1>
            </div>
        </div>
        <!-- Header End -->

        <!-- Destination Start -->
        <div class="container-fluid destination py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Destination</h5>
                    <h1 class="mb-0">Popular Destination</h1>
                </div>
                <div class="tab-class text-center">
                    <?php
// Database configuration
$host = 'localhost'; // Database host
$db = 'journease'; // Database name
$user = 'root'; // Database username
$pass = ''; // Database password

// Create a connection
$conn = new mysqli($host, $user, $pass, $db);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the database
$sql = "SELECT * FROM destination";
$result = $conn->query($sql);
?>

<div class="tab-content">
    <div id="tab-1" class="tab-pane fade show p-0 active">
        <div class="row g-4">
            <div class="col-xl-10">
                <div class="row g-6">
                    <?php
                    // Check if there are results
                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while($row = $result->fetch_assoc()) {
                            ?>
                            <div class="col-lg-4">
                                <div class="destination-img">
                                    <img class="img-fluid rounded w-100" src="<?php echo $row['image']; ?>" alt="">
                                    <div class="destination-overlay p-4">
                                        <!-- <a href="#" class="btn btn-primary text-white rounded-pill border py-2 px-3">20 Photos</a> -->
                                        <h4 class="text-white mb-2 mt-3"><?php echo $row['title']; ?></h4>
                                       
                                        <a href="destinations.php?destination_id=<?php echo $row['destination_id']; ?>" class="btn-hover text-white">View All <i class="fa fa-arrow-right ms-2"></i></a>
                                        <!-- <a href="destination.php?id=<?php echo $row['id']; ?>" class="btn-hover text-white">View All <i class="fa fa-arrow-right ms-2"></i></a> -->
                                    </div>
                                    <div class="search-icon">
                                        <a href="<?php echo $row['image']; ?>" data-lightbox="<?php echo $row['title']; ?>"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo "No destinations found.";
                    }
                    ?>
                </div>
            </div>
            <div class="col-xl-4">
                <!-- Additional content can go here -->
            </div>
        </div>
    </div>
    <div id="tab-2" class="tab-pane fade show p-0">
        <div class="row g-4">
            <!-- Similar structure for tab-2 can be added here -->
        </div>
    </div>
</div>

<?php
// Close the connection
$conn->close();
?>
                    
             


                    </div>
                </div>
            </div>
        </div>
        <!-- Destination End -->


        <!-- Footer Start -->
<?php
include('footer.php');
?>
    </body>

</html>