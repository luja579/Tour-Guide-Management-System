<?php 
include('navbar.php');
include('connect.php');
$sql = "SELECT image FROM destination ORDER BY RAND() LIMIT 1";
$result = $conn->query($sql);

if (!$result) {
    die("Error in SQL Query: " . $conn->error); // Debugging line to check for SQL errors
}

// Check if an image exists
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $image = $row['image']; // Assuming images are stored in 'uploads' folder
} else {
    $image = "img/default.jpg"; // Default image if no destination found
}
?>

            <!-- Carousel Start -->
            <div class="carousel-header">
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img src="<?php echo $image; ?>" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Explore The World</h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4">Let's The World Together! </br>Experience is knowledge</h1>
                                    <!-- <p class="mb-5 fs-5"> As experience is knowledge.</p> -->
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="destination.php">Discover Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
            <!-- Carousel End -->
        </div>
        <!-- Navbar & Hero End -->
        <?php
$sql = "SELECT * FROM package JOIN destination ON package.destination_id=destination.destination_id";
$result = mysqli_query($conn, $sql) or die("Error in fetching packages: " . mysqli_error($conn));
?>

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

        <!-- About Start -->
        <div class="container-fluid about py-5">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="h-100" style="border: 50px solid; border-color: transparent #13357B transparent #13357B;">
                            <img src="img/Kathmandu.jpg" class="img-fluid w-100 h-100" alt="">
                        </div>
                    </div>
                    <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url(img/about-img-1.png);">
                        <h5 class="section-about-title pe-3">About Us</h5>
                        <h1 class="mb-4">Welcome to <span class="text-primary">Journease</span></h1>
                        <p class="mb-4"> Welcome to Journey Ease System! We are dedicated to simplifying your travel experiences with our innovative solutions. Our team of experts works tirelessly to provide you with the best services tailored to your needs.
                            Our mission is to make travel planning effortless and enjoyable for everyone.</p>
                        <div class="row gy-2 gx-4 mb-4">
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Handpicked Hotels</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>5 Star Accommodations</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Latest Model Vehicles</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>24/7 Service</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->








        <!-- Footer Start -->
<?php
include('footer.php');
?>