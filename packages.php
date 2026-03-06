<?php
include('navbar.php');
include('connect.php');
?>
        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Travel Packages</h1>
            </div>
        </div>
        <!-- Header End -->
<?php
$sql = "SELECT * FROM package JOIN destination ON package.destination_id=destination.destination_id";
$result = mysqli_query($conn, $sql) or die("Error in fetching packages: " . mysqli_error($conn));
?>
        <!-- Packages Start -->
        <div class="container-fluid packages py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Packages</h5>
                    <h1 class="mb-0">Awesome Packages</h1>
                </div>
                <div class="packages-carousel owl-carousel">

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="packages-item">
            <div class="packages-img">
                <img src="<?php echo $row['image']; ?>" class="img-fluid w-100 rounded-top" alt="Image">
                <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute" style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                    <small class="flex-fill text-center border-end py-2"><i class="fa fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($row['package_name']); ?></small>
                    <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt me-2"></i><?php echo htmlspecialchars($row['duration']); ?></small>
                    <small class="flex-fill text-center py-2"><i class="fa fa-user me-2"></i>2 Person</small>
                </div>
                <div class="packages-price py-2 px-4">Rs<?php echo htmlspecialchars($row['fee']); ?></div>
            </div>
            <div class="packages-content bg-light">
                <div class="p-4 pb-0">
                    <h5 class="mb-0"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <small class="text-uppercase">Hotel Deals</small>
                    <div class="mb-3">
                        <small class="fa fa-star text-primary"></small>
                        <small class="fa fa-star text-primary"></small>
                        <small class="fa fa-star text-primary"></small>
                        <small class="fa fa-star text-primary"></small>
                        <small class="fa fa-star text-primary"></small>
                    </div>
                    <p class="mb-4"><?php echo htmlspecialchars($row['facilities']); ?></p>
                </div>
            </div>
        </div>
    <?php } ?>



                </div>
            </div>
        </div>
        <!-- Packages End -->

        
<?php
include('footer.php');
?>
    </body>

</html>