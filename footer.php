<!-- <div class="container-fluid footer py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Get In Touch</h4>
                            <a href=""><i class="fas fa-home me-2"></i> Chandragiri,Kathmandu,Nepal</a>
                            <a href=""><i class="fas fa-envelope me-2"></i> journeyease100@gmail.com</a>
                            <a href=""><i class="fas fa-phone me-2"></i> 01-4356721</a>
                            <a href="" class="mb-3"><i class="fas fa-print me-2"></i> 01-4325469</a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div> -->
        <?php
include 'connect.php';

// Fetch contact details
$query = "SELECT * FROM contact LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>
<div class="container-fluid footer py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3">
<div class="footer-item d-flex flex-column">
    <h4 class="mb-4 text-white"><?php echo $row['contact_title'] ?? 'Get In Touch'; ?></h4>
    <a href=""><i class="fas fa-home me-2"></i> <?php echo $row['place'] ?? 'Chandragiri, Kathmandu, Nepal'; ?></a>
    <a href="mailto:<?php echo $row['email'] ?? 'journeyease100@gmail.com'; ?>"><i class="fas fa-envelope me-2"></i> <?php echo $row['email'] ?? 'journeyease100@gmail.com'; ?></a>
    <a href="tel:<?php echo $row['phone'] ?? '01-4356721'; ?>"><i class="fas fa-phone me-2"></i> <?php echo $row['phone'] ?? '01-4356721'; ?></a>
</div>
</div>
</div>
            </div>
        </div>
        <!-- Footer End -->
        

        
        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="lib/lightbox/js/lightbox.min.js"></script>
        

        <!-- Template Javascript -->
        <script src="js/main.js"></script>
        <script src="script.js"></script>
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
  
    </body>

</html>