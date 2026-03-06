<?php
if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
if(isset($_SESSION['user_id'])){
    
include('navbar.php');
include('connect.php');
$package_id = $_GET['package_id'];
$destination_id =$_GET['destination_id'];
$user_id = $_SESSION['user_id'];

?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Online Booking</h3>
    </div>
</div>
<!-- Header End -->

<!-- Tour Booking Start -->
<div class="container-fluid booking py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h5 class="section-booking-title pe-3">Booking</h5>
                <h1 class="text-white mb-4">Online Booking</h1>
            </div>
            <div class="col-lg-6">
                <h1 class="text-white mb-3">Book A Tour Deals</h1>
                
                <form method="post" action="bookController.php">
                    <div class="row g-3">
                        <!-- Date Input -->
                        <div class="col-md-6">
    <div class="form-floating date" id="date3" data-target-input="nearest">
        <input type="date" name="fromdate" class="form-control bg-white border-0" id="fromdate" placeholder="Date" data-target="#date3" data-toggle="datetimepicker" min="<?php echo date('Y-m-d'); ?>" />
        <label for="fromdate">From Date</label>
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating date" id="date3" data-target-input="nearest">
        <input type="date" name="uptodate" class="form-control bg-white border-0" id="uptodate" placeholder="Date" data-target="#date3" data-toggle="datetimepicker" min="<?php echo date('Y-m-d'); ?>" />
        <label for="uptodate">To Date</label>
    </div>
</div>

                        <!-- Number of Persons Input -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="number" name="SelectPerson" class="form-select bg-white border-0" id="SelectPerson" min="1">
                                <label for="SelectPerson">Persons</label>
                            </div>
                        </div>

                        <!-- Special Request Textarea -->
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea name="message" class="form-control bg-white border-0" placeholder="Special Request" id="message" style="height: 100px"></textarea>
                                <label for="message">Special Request</label>
                            </div>
                        </div>

                        <!-- Package Name Input -->
                        <div class="col-md-6">
    <div class="form-floating">
        <input type="hidden" name="package_name" class="form-select bg-white border-0" value="<?php echo $package_id ?>" readonly>
        <!-- <label>Package Name</label> -->
    </div>
</div>

<!-- Destination Title Input -->
<div class="col-md-6">
    <div class="form-floating">
        <input type="hidden" name="destination_title" class="form-select bg-white border-0" value="<?php echo $destination_id ?>" readonly>
        <!-- <label>Destination Title</label> -->
    </div>
</div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="hidden" name="username" class="form-select bg-white border-0" value="<?php echo $user_id ?>" readonly>
                                <!-- <label>User  Name</label> -->
                            </div>
                        </div>

                        <!-- User ID Input -->
                       
    <div class="col-12">
        <button class="btn btn-primary text-white w-100 py-3" type="submit">Book Now</button>
    </div>                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
 document.addEventListener("DOMContentLoaded", function() {
        var now = new Date();
        var year = now.getFullYear();
        var month = String(now.getMonth() + 1).padStart(2, '0'); 
        var day = String(now.getDate()).padStart(2, '0');
        
        var minDateTime = year + '-' + month + '-' + day ;
        document.getElementById('fromdate').setAttribute('min', minDateTime);
        document.getElementById('uptodate').setAttribute('min', minDateTime);

        // Update uptodate min attribute based on fromdate selection
        document.getElementById('fromdate').addEventListener('change', function() {
            var fromdate = this.value;
            document.getElementById('uptodate').setAttribute('min', fromdate);
        });

        // Update fromdate max attribute based on uptodate selection
        document.getElementById('uptodate').addEventListener('change', function() {
            var uptodate = this.value;
            document.getElementById('fromdate').setAttribute('max', uptodate);
        });
    });
        </script>

        
        <!-- Tour Booking End -->

<?php
include('footer.php');
?>
    </body>

</html>
<?php
}
else{
    header('Location: login.php');

}