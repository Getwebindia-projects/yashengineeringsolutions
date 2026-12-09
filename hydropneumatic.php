<!DOCTYPE html>
<html lang="en">
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About Us</title>
    <!-- favicons Icons -->
    <!-- <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/favicon.png" /> -->

    <!-- <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon.png" /> -->
    <link rel="manifest" href="assets/images/favicons/site.webmanifest" />
    <meta name="description" content="Builza PHP  Template " />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo:ital,wght@0,100..900;1,100..900&amp;display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100..900;1,100..900&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/custom-animate.css" />
    <link rel="stylesheet" href="assets/css/swiper.min.css" />
    <link rel="stylesheet" href="assets/css/font-awesome-all.css" />
    <link rel="stylesheet" href="assets/css/jarallax.css" />
    <link rel="stylesheet" href="assets/css/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/css/odometer.min.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/jquery-ui.css" />
    <link rel="stylesheet" href="assets/css/aos.css" />
    <link rel="stylesheet" href="assets/css/timePicker.css" />



    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />

    <!-- Additional Styles -->
</head>

<body class="custom-cursor">
    <!-- <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div> -->

    <?php include "header.php" ?>



   
<!-- HYDRO PNEUMATIC SYSTEMS - PUMPS SECTION -->

<style>
.pumps-page {
    background: #f5f8fc;
    padding-bottom: 70px;
    font-family: 'Public Sans', sans-serif;
}

.pumps-hero {
    position: relative;
    padding: 85px 0;
    background: linear-gradient(110deg, #05264c, #0759a1);
    overflow: hidden;
    color: #fff;
}

.pumps-hero h1 {
    font-size: 58px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 15px;
}

.pumps-hero h5 {
    color: #55b7ff;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.pumps-hero p {
    font-size: 18px;
    line-height: 1.8;
    color: #e1edfa;
    max-width: 650px;
}

.pumps-hero-icon {
    font-size: 180px;
    color: rgba(255,255,255,.12);
    text-align: center;
}

.pumps-section {
    padding: 75px 0;
}

.pumps-heading {
    text-align: center;
    margin-bottom: 45px;
}

.pumps-heading span {
    color: #0876c9;
    font-weight: 700;
    letter-spacing: 3px;
}

.pumps-heading h2 {
    font-size: 38px;
    font-weight: 800;
    color: #082b50;
    margin-top: 10px;
}

.pump-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 30px;
    border: 1px solid #e1eaf3;
    box-shadow: 0 5px 22px rgba(0,40,80,.07);
    transition: .3s ease;
    height: calc(100% - 30px);
}

.pump-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,60,120,.15);
}

.pump-image {
    height: 210px;
    background: linear-gradient(135deg,#f4f8fc,#e6f0fa);
    display: flex;
    justify-content: center;
    align-items: center;
    color: #0865ad;
}

.pump-image i {
    font-size: 95px;
}

.pump-content {
    padding: 25px;
}

.pump-content h3 {
    font-size: 21px;
    font-weight: 800;
    color: #092c50;
    margin-bottom: 12px;
}

.pump-content p {
    color: #657487;
    font-size: 15px;
    line-height: 1.7;
    min-height: 75px;
}

.pump-btn {
    display: inline-block;
    padding: 11px 22px;
    background: #075eaa;
    color: #fff !important;
    border-radius: 5px;
    font-weight: 700;
    text-decoration: none;
    transition: .3s;
}

.pump-btn:hover {
    background: #052d55;
}

.pump-features {
    background: #082b50;
    padding: 40px 0;
    color: white;
}

.pump-feature {
    text-align: center;
    padding: 15px;
}

.pump-feature i {
    font-size: 35px;
    color: #53b5ff;
    margin-bottom: 12px;
}

.pump-feature h4 {
    font-size: 17px;
    font-weight: 700;
    color: white;
}

.pump-cta {
    padding: 65px 20px;
    text-align: center;
    background: #e9f3fc;
}

.pump-cta h2 {
    color: #082b50;
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 15px;
}

.pump-cta p {
    color: #657487;
    margin-bottom: 25px;
}

@media(max-width:767px) {
    .pumps-hero {
        padding: 60px 0;
    }

    .pumps-hero h1 {
        font-size: 40px;
    }

    .pumps-hero-icon {
        font-size: 90px;
        margin-top: 30px;
    }

    .pumps-heading h2 {
        font-size: 29px;
    }
}
</style>

<div class="pumps-page">

    <!-- HERO SECTION -->
    <section class="pumps-hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-8">
                    <h5>Our Products</h5>
                    <h1>Hydraulic & Pneumatic Pumps</h1>
                    <p>
                        HYDRO PNEUMATIC SYSTEMS provides reliable,
                        efficient and high-performance pumping
                        solutions for industrial applications.
                    </p>
                    <a href="#pump-products" class="pump-btn">
                        Explore Products
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="col-lg-4">
                    <div class="pumps-hero-icon">
                        <i class="fas fa-gears"></i>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- PRODUCTS SECTION -->
    <section class="pumps-section" id="pump-products">
        <div class="container">

            <div class="pumps-heading">
                <span>HYDRO PNEUMATIC SYSTEMS</span>
                <h2>Our Pump Products</h2>
                <p>Explore our range of industrial pumping solutions.</p>
            </div>

            <div class="row">

                <!-- GEAR PUMP -->
                <div class="col-lg-4 col-md-6">
                    <div class="pump-card">
                        <div class="pump-image">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div class="pump-content">
                            <h3>Gear Pumps</h3>
                            <p>
                                Compact and durable hydraulic gear
                                pumps designed for consistent fluid
                                delivery and reliable performance.
                            </p>
                            <a href="#contact" class="pump-btn">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- VANE PUMP -->
                <div class="col-lg-4 col-md-6">
                    <div class="pump-card">
                        <div class="pump-image">
                            <i class="fas fa-fan"></i>
                        </div>
                        <div class="pump-content">
                            <h3>Vane Pumps</h3>
                            <p>
                                High-efficiency vane pumps offering
                                smooth operation, reduced noise and
                                dependable fluid flow.
                            </p>
                            <a href="#contact" class="pump-btn">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- PISTON PUMP -->
                <div class="col-lg-4 col-md-6">
                    <div class="pump-card">
                        <div class="pump-image">
                            <i class="fas fa-industry"></i>
                        </div>
                        <div class="pump-content">
                            <h3>Piston Pumps</h3>
                            <p>
                                Heavy-duty piston pumps engineered
                                for high-pressure industrial hydraulic
                                applications.
                            </p>
                            <a href="#contact" class="pump-btn">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- AIR OPERATED PUMP -->
                <div class="col-lg-4 col-md-6">
                    <div class="pump-card">
                        <div class="pump-image">
                            <i class="fas fa-compress-arrows-alt"></i>
                        </div>
                        <div class="pump-content">
                            <h3>Air Operated Hydraulic Pumps</h3>
                            <p>
                                Compressed-air powered hydraulic
                                pumps for specialised industrial
                                pressure applications.
                            </p>
                            <a href="#contact" class="pump-btn">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- DIAPHRAGM PUMP -->
                <div class="col-lg-4 col-md-6">
                    <div class="pump-card">
                        <div class="pump-image">
                            <i class="fas fa-water"></i>
                        </div>
                        <div class="pump-content">
                            <h3>Pneumatic Diaphragm Pumps</h3>
                            <p>
                                Versatile air-operated diaphragm
                                pumps for reliable fluid transfer
                                applications.
                            </p>
                            <a href="#contact" class="pump-btn">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- PNEUMATIC PUMP -->
                <div class="col-lg-4 col-md-6">
                    <div class="pump-card">
                        <div class="pump-image">
                            <i class="fas fa-wind"></i>
                        </div>
                        <div class="pump-content">
                            <h3>Pneumatic Pumps</h3>
                            <p>
                                Efficient pneumatic pumping solutions
                                designed for industrial automation
                                and fluid handling.
                            </p>
                            <a href="#contact" class="pump-btn">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- FEATURES SECTION -->
    <section class="pump-features">
        <div class="container">
            <div class="row">

                <div class="col-lg-3 col-6">
                    <div class="pump-feature">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Reliable Quality</h4>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="pump-feature">
                        <i class="fas fa-tachometer-alt"></i>
                        <h4>High Performance</h4>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="pump-feature">
                        <i class="fas fa-cogs"></i>
                        <h4>Industrial Solutions</h4>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="pump-feature">
                        <i class="fas fa-headset"></i>
                        <h4>Expert Support</h4>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- CONTACT CTA -->
    <section class="pump-cta" id="contact">
        <div class="container">
            <h2>Looking for the Right Pump?</h2>
            <p>
                Contact HYDRO PNEUMATIC SYSTEMS for product
                information and industrial pumping solutions.
            </p>
            <a href="contact.php" class="pump-btn">
                Contact Us
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

</div>

<!-- END PUMPS SECTION -->



<!-- CONTACT DETAILS -->


     <?php include "footer.php" ?>

