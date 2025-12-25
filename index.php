<?php
include('header.php') ?>


<!-- Navbar & Hero Section Start -->
<div class="container-fluid mb-5">
    <div class="row border-top px-xl-5">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 d-none d-lg-block">
            <nav class="navbar navbar-vertical navbar-light p-3 border">
                <h5 class="font-weight-bold mb-3">Insurance Categories</h5>
                <div class="navbar-nav">
                    <a href="life_insurance.php" class="nav-item nav-link">
    <img src="img/life_insurance.png" height="20" class="mr-2" alt="Life insurance plans in Bangladesh"  loading="lazy">Life Insurance
</a>
<a href="car_insurance.php" class="nav-item nav-link">
    <img src="img/car_insurance.png" height="20" class="mr-2" alt="Car insurance plans in Bangladesh" loading="lazy">Car Insurance
</a>
<a href="motorcycle_insurance.php" class="nav-item nav-link">
    <img src="img/motorcycle_insurance.png" height="20" class="mr-2" alt="Motorcycle insurance options in Bangladesh" loading="lazy">Motorcycle Insurance
</a>
<a href="health_insurance.php" class="nav-item nav-link">
    <img src="img/health_insurance.png" height="20" class="mr-2" alt="Health insurance coverage in Bangladesh" loading="lazy">Health Insurance
</a>
<a href="travel_insurance.php" class="nav-item nav-link">
    <img src="img/travel_insurance.png" height="20" class="mr-2" alt="Travel insurance plans for Bangladesh travelers" loading="lazy">Travel Insurance
</a>
<a href="accident_insurance.php" class="nav-item nav-link">
    <img src="img/accident_insurance.png" height="20" class="mr-2" alt="Accident insurance plans in Bangladesh" loading="lazy">Accident Insurance
</a>
<a href="fire_insurance.php" class="nav-item nav-link">
    <img src="img/fire_insurance.png" height="20" class="mr-2" alt="Fire insurance coverage in Bangladesh" loading="lazy">Fire Insurance
</a>
<a href="marine_insurance.php" class="nav-item nav-link">
    <img src="img/marine_insurance.png" height="20" class="mr-2" alt="Marine insurance plans in Bangladesh" loading="lazy">Marine Insurance
</a>

                </div>
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light px-3">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav">
                        <a href="assist.php" class="nav-item nav-link">Claim</a>
                        <a href="assist.php" class="nav-item nav-link">Support</a>
                        <a href="assist.php" class="nav-item nav-link">Contact</a>
                        <a href="about_us.php" class="nav-item nav-link">About Us</a>
                    </div>
                    <div class="navbar-nav ml-auto">
                        <a href="sign_in.php" class="nav-item nav-link">Login</a>
                        <a href="sign_up.php" class="nav-item nav-link">Register</a>
                    </div>
                </div>
            </nav>

            <!-- Hero Carousel -->
            <div id="header-carousel" class="carousel slide mt-3" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active" style="height: 400px;">
                        <img class="d-block w-100 img-fluid" src="img/carusel1.png" alt="Banner 1">
                    </div>
                    <div class="carousel-item" style="height: 400px;">
                        <img class="d-block w-100 img-fluid" src="img/carusel2.png" alt="Banner 2">
                    </div>
                </div>
                <a class="carousel-control-prev" href="#header-carousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
                </a>
                <a class="carousel-control-next" href="#header-carousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Navbar & Hero Section End -->


<!-- Insurance Services Start -->
<div class="container py-5">
    <h1 class="text-center mb-4">Online Insurance Platform in Bangladesh</h1>
    
    <div class="row">
        <?php
$services = [
    ["motorcycle_insurance.php", "img/motorcycle_insurance.png", "Motorcycle Insurance", "Motorcycle insurance coverage options in Bangladesh"],
    ["car_insurance.php", "img/car_insurance.png", "Car Insurance", "Car insurance plans and comparison in Bangladesh"],
    ["health_insurance.php", "img/health_insurance.png", "Health Insurance", "Health insurance policies and coverage in Bangladesh"],
    ["accident_insurance.php", "img/accident_insurance.png", "Accident Insurance", "Accident insurance plans for individuals in Bangladesh"],
    ["travel_insurance.php", "img/travel_insurance.png", "Travel Insurance", "Travel insurance options for Bangladesh travelers"],
    ["life_insurance.php", "img/life_insurance.png", "Life Insurance", "Life insurance plans and quotes in Bangladesh"],
    ["fire_insurance.php", "img/fire_insurance.png", "Fire Insurance", "Fire insurance coverage for homes and businesses in Bangladesh"],
    ["marine_insurance.php", "img/marine_insurance.png", "Marine Insurance", "Marine insurance plans for ships and cargo in Bangladesh"],
];

foreach ($services as $service) {
    echo '
    <div class="col-md-3 col-sm-6 mb-4">
        <a href="' . $service[0] . '" class="text-decoration-none">
            <div class="card h-100 border-0 shadow text-center p-4">
                <img src="' . $service[1] . '" alt="' . $service[3] . '" class="mx-auto mb-3" style="width: 50px;">
                <h5 class="mb-0 text-dark">' . $service[2] . '</h5>
            </div>
        </a>
    </div>';
}
?>

    </div>
</div>
<!-- Insurance Services End -->



<!-- Main Content Section Start -->
<div class="container py-5">

    <!-- H1 & Intro -->
    <h2 class="text-center mb-4">PolicyMet | Online Insurance Comparison in Bangladesh</h2>
    <p class="text-center mb-4">PolicyMet is Bangladesh's leading online insurance comparison platform. We help individuals and businesses easily compare life, health, travel, motor, and accident insurance plans from top providers. Our platform simplifies insurance selection by offering detailed information, quotes, and coverage comparisons all in one place. Users can make informed decisions quickly, saving time and money while ensuring maximum protection for themselves and their families.</p>

</div>
<!-- Main Content Section End -->

<!-- Subscribe Section Start -->
<div class="container-fluid bg-primary text-white py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-3">
                <h3>Stay Updated</h3>
                <p>Subscribe to receive the latest updates and offers.</p>
            </div>
            <form>
                <div class="input-group">
                    <input type="email" class="form-control p-3" placeholder="Enter your email">
                    <div class="input-group-append">
                        <button class="btn btn-dark px-4">Subscribe</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Subscribe Section End -->


<!-- Partners Section Start -->
<div class="container py-5">
    <div class="owl-carousel vendor-carousel">
        <div class="vendor-item border p-4">
            <img src="img/vendor-1.jpg" alt="Partner" alt="Delta Insurance" loading="lazy">
        </div>
        <div class="vendor-item border p-4">
            <img src="img/vendor-2.jpg" alt="Partner" alt="Metlife Insurance" loading="lazy">
        </div>
        <div class="vendor-item border p-4">
            <img src="img/vendor-3.jpg" alt="Partner" alt="Poineer Insurance" loading="lazy">
        </div>
        <div class="vendor-item border p-4">
            <img src="img/vendor-4.jpg" alt="Partner" alt="Guardian Insurance" loading="lazy">
        </div>
    </div>
</div>



<?php include('footer.php') ?>