<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Journease System</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
        
<!-- <script>
    /* Style for the active navigation link */
    .navbar-nav .nav-link.active {
            color: #ffffff; /* Text color for the active link */
            background-color: #007bff; /* Background color for the active link */
            border-radius: 5px; /* Rounded corners */
            padding: 8px 12px; /* Padding for better appearance */
            font-weight: bold; /* Bold text for the active link */
        }
</script> -->
        
    </head>

    <body>

        <!-- Spinner Start -->
        
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid bg-primary px-5 d-none d-lg-block">
            <div class="row gx-0">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                    
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                       <?php
                    //    echo $_SESSION['name'];die;
                    if(!isset($_SESSION)) 
    { 
        session_start(); 
    }
                
                
                        if(!isset($_SESSION['user_id'])){

                            
                        ?>
                    <a href="registers.php"><small class="me-3 text-light"><i class="fa fa-user me-2"></i>Register</small></a>
                        <a href="login.php"><small class="me-3 text-light"><i class="fa fa-sign-in-alt me-2"></i>Login</small></a>
                            <?php
                        }
                        else
                        {
                          
                        ?>
                                        <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown"><small><i class="fa fa-home me-2"></i> My Dashboard</small></a>
                            <div class="dropdown-menu rounded">
                                <a href="user_profile.php" class="dropdown-item"><i class="fas fa-user-alt me-2"></i> My Profile</a>
                                <a href="booking_status.php" class="dropdown-item"><i class="fas fa-bell me-2"></i> Notifications</a>
                                <a href="logout.php" class="dropdown-item"><i class="fas fa-power-off me-2"></i> Log Out</a>
                            </div>
                        </div>
                        
                    </div>
                </div>

                                <!-- <a href="logout.php" ><small class="me-3 text-light"><i class="fas fa-power-off me-2"></i> Log Out</small></a>
                                <a href="booking_status.php"><small class="me-3 text-light"><i class="fas fa-bell me-2"></i>View Booking Status</small></a>
                                <a href="user_profile.php"><small class="me-3 text-light"><i class="fas fa-bell me-2"></i>Profile</small></a> -->
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        

        <!-- Navbar & Hero Start -->
        <div class="container-fluid position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h1 class="m-0"><i class="fa fa-map-marker-alt me-3"></i>Journease</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="index.php" class="nav-item nav-link ">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="packages.php" class="nav-item nav-link">Packages</a>
                        <a href="destination.php" class="nav-item nav-link">Destination</a>
                        </div>
                    </div>
                    <!-- <a href="booking.php" class="btn btn-primary rounded-pill py-2 px-4 ms-lg-4">Book Now</a> -->
                </div>

            </nav>
            <script>
    // Function to set the active link
    function setActiveLink() {
        // Get all the navigation links
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

        // Get the current page URL
        const currentPage = window.location.href;

        // Loop through all links and check if they match the current page
        navLinks.forEach(link => {
            if (link.href === currentPage) {
                // Remove the 'active' class from all links
                navLinks.forEach(link => link.classList.remove('active'));

                // Add the 'active' class to the matching link
                link.classList.add('active');
            }
        });
    }

    // Run the function when the page loads
    window.addEventListener('load', setActiveLink);
</script>