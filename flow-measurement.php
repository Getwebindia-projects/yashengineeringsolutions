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



    <style>
        :root {
            --primary: #0877bd;
            --dark: #102c46;
            --light: #f3f8fc;
            --accent: #16a6d9;
        }

        body {
            font-family: Arial, sans-serif;
            color: #555;
            line-height: 1.7;
        }

        .flow-hero {
            background: linear-gradient(110deg, rgba(9,35,59,.95), rgba(8,119,189,.82)),
            url('assets/images/ultrasonic-flow-meter.jpg');
            background-size: cover;
            background-position: center;
            padding: 115px 0;
            color: #fff;
        }

        .flow-hero h1 {
            font-size: 43px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .flow-hero p {
            font-size: 18px;
            max-width: 720px;
        }

        .breadcrumb-text {
            color: #d7eafa;
            margin-bottom: 18px;
        }

        .section-padding {
            padding: 75px 0;
        }

        .section-title {
            color: var(--dark);
            font-weight: 800;
            font-size: 34px;
            margin-bottom: 20px;
        }

        .section-subtitle {
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            display: block;
        }

        .flow-image {
            width: 100%;
            height: 390px;
            object-fit: cover;
            border-radius: 12px;
        }

        .feature-card {
            background: #fff;
            padding: 30px 24px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
            height: 100%;
            transition: .3s;
            border-bottom: 3px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: var(--primary);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: #e8f5fc;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card h4 {
            color: var(--dark);
            font-size: 19px;
            font-weight: 700;
        }

        .light-bg {
            background: var(--light);
        }

        .application-list {
            list-style: none;
            padding: 0;
        }

        .application-list li {
            margin-bottom: 14px;
            font-weight: 600;
            color: var(--dark);
        }

        .application-list i {
            color: var(--primary);
            margin-right: 10px;
        }

        .process-box {
            text-align: center;
            padding: 25px 15px;
        }

        .process-number {
            width: 55px;
            height: 55px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            margin: 0 auto 18px;
        }

        .process-box h4 {
            color: var(--dark);
            font-weight: 700;
            font-size: 19px;
        }

        .cta-section {
            background: linear-gradient(110deg, #102c46, #0877bd);
            color: white;
            padding: 65px 0;
        }

        .cta-section h2 {
            font-weight: 800;
            font-size: 34px;
        }

        .cta-btn {
            display: inline-block;
            padding: 14px 30px;
            background: #fff;
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            border-radius: 5px;
            margin-top: 15px;
        }

        .cta-btn:hover {
            background: #e8f5fc;
            color: var(--dark);
        }

        .faq-item {
            background: #fff;
            padding: 22px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #e5edf3;
        }

        .faq-item h4 {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
        }

        .faq-item p {
            margin-bottom: 0;
        }

        .flow-highlight {
            background: #eaf6fc;
            border-left: 4px solid var(--primary);
            padding: 22px;
            border-radius: 5px;
        }

        @media(max-width:767px) {
            .flow-hero {
                padding: 75px 0;
            }

            .flow-hero h1 {
                font-size: 31px;
            }

            .section-title {
                font-size: 27px;
            }

            .flow-image {
                height: 270px;
                margin-bottom: 25px;
            }
        }
    </style>
</head>

<body>

<!-- HERO SECTION -->
<section class="flow-hero">
    <div class="container">
        <div class="breadcrumb-text">
            Home / Services / Flow Measurement
        </div>

        <h1>Flow Measurement with Ultrasonic Flow Meter</h1>

        <p>
            Reliable and efficient flow measurement solutions using
            advanced ultrasonic flow meter technology for industrial
            water and process applications.
        </p>

        <a href="#contact" class="cta-btn">
            Get a Free Quote
            <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
    </div>
</section>


<!-- INTRODUCTION -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="section-subtitle">
                    Our Flow Measurement Services
                </span>

                <h2 class="section-title">
                    Accurate Flow Measurement Solutions for Industrial Applications
                </h2>

                <p>
                    Yash Engineering Solutions provides flow measurement
                    solutions using ultrasonic flow meter technology.
                    These instruments measure the flow rate of liquids
                    through pipelines using ultrasonic sound waves.
                </p>

                <p>
                    Ultrasonic flow meters are widely used in industrial
                    environments where reliable flow monitoring,
                    process control and operational efficiency are
                    important.
                </p>

                <p>
                    Depending on the application, clamp-on ultrasonic
                    flow meters can measure flow without cutting the
                    pipeline or interrupting the process.
                </p>

                <div class="flow-highlight">
                    <strong>Our Focus:</strong>
                    Reliable flow monitoring, suitable instrument
                    selection and efficient measurement solutions
                    for industrial requirements.
                </div>
            </div>

            <div class="col-lg-6">
                <img
                    src="assets/images/1.jpg"
                    alt="Industrial Ultrasonic Flow Meter"
                    class="flow-image">
            </div>

        </div>
    </div>
</section>


<!-- WORKING PRINCIPLE -->
<section class="section-padding light-bg">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-subtitle">
                Technology
            </span>

            <h2 class="section-title">
                How Does an Ultrasonic Flow Meter Work?
            </h2>

            <p class="mx-auto" style="max-width:800px;">
                Ultrasonic flow meters use sound waves to determine
                the velocity of liquid flowing through a pipe.
                The instrument processes ultrasonic signals and
                calculates the flow rate.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-wave-square"></i>
                    </div>

                    <h4>Ultrasonic Signal Transmission</h4>

                    <p>
                        Sensors transmit ultrasonic signals through
                        the liquid inside the pipeline.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-stopwatch"></i>
                    </div>

                    <h4>Signal Measurement</h4>

                    <p>
                        The instrument measures the difference in
                        signal travel time or Doppler frequency,
                        depending on the measurement technology.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <h4>Flow Rate Calculation</h4>

                    <p>
                        The meter processes the measured signals
                        to calculate liquid velocity and flow rate.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- TYPES -->
<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-subtitle">
                Ultrasonic Technologies
            </span>

            <h2 class="section-title">
                Types of Ultrasonic Flow Meters
            </h2>
        </div>

        <div class="row g-4">

            <div class="col-lg-6">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-arrows-left-right"></i>
                    </div>

                    <h4>Transit-Time Ultrasonic Flow Meter</h4>

                    <p>
                        Transit-time ultrasonic flow meters measure
                        the difference in travel time of ultrasonic
                        signals moving with and against the direction
                        of liquid flow.
                    </p>

                    <p>
                        They are commonly used for relatively clean
                        liquids and suitable pipeline applications.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-water"></i>
                    </div>

                    <h4>Doppler Ultrasonic Flow Meter</h4>

                    <p>
                        Doppler ultrasonic flow meters use the frequency
                        shift of reflected ultrasonic signals from
                        particles or bubbles suspended in the liquid.
                    </p>

                    <p>
                        They are suitable for certain applications
                        involving liquids containing suspended solids
                        or gas bubbles.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- FEATURES -->
<section class="section-padding light-bg">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-subtitle">
                Key Advantages
            </span>

            <h2 class="section-title">
                Benefits of Ultrasonic Flow Measurement
            </h2>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <h4>Non-Invasive Measurement</h4>
                    <p>
                        Clamp-on sensors can measure flow without
                        direct contact with the liquid.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <h4>No Moving Parts</h4>
                    <p>
                        Ultrasonic measurement technology does not
                        require moving mechanical components in
                        the flow path.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h4>Easy Installation</h4>
                    <p>
                        Suitable clamp-on configurations can be
                        installed externally on existing pipelines.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-chart-simple"></i>
                    </div>
                    <h4>Real-Time Monitoring</h4>
                    <p>
                        Monitor flow rate and process conditions
                        through compatible meter displays and
                        output systems.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <h4>Low Maintenance</h4>
                    <p>
                        Non-intrusive configurations avoid
                        mechanical obstructions inside the pipe.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-industry"></i>
                    </div>
                    <h4>Industrial Applications</h4>
                    <p>
                        Suitable for different industrial liquid
                        measurement and process monitoring needs.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- APPLICATIONS -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="section-subtitle">
                    Industry Applications
                </span>

                <h2 class="section-title">
                    Applications of Ultrasonic Flow Meters
                </h2>

                <p>
                    Ultrasonic flow measurement technology can be
                    used across multiple industries for monitoring
                    and controlling liquid flow in pipelines.
                </p>

                <ul class="application-list">
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        Water Treatment Plants
                    </li>

                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        Wastewater Treatment Plants
                    </li>

                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        Chemical Processing Industries
                    </li>

                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        Pharmaceutical Industries
                    </li>

                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        HVAC and Cooling Systems
                    </li>

                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        Power Generation Plants
                    </li>

                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        Manufacturing Industries
                    </li>

                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        Industrial Water Distribution
                    </li>
                </ul>
            </div>

            <div class="col-lg-6">
                <img
                    src="assets/images/2.jpg"
                    alt="Industrial Flow Measurement Application"
                    class="flow-image">
            </div>

        </div>
    </div>
</section>


<!-- SERVICE PROCESS -->
<section class="section-padding light-bg">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-subtitle">
                Our Work Process
            </span>

            <h2 class="section-title">
                Our Ultrasonic Flow Measurement Process
            </h2>
        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">
                <div class="process-box">
                    <div class="process-number">01</div>
                    <h4>Requirement Analysis</h4>
                    <p>
                        Understand the application, liquid type,
                        pipe size and operating conditions.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="process-box">
                    <div class="process-number">02</div>
                    <h4>Instrument Selection</h4>
                    <p>
                        Select a suitable ultrasonic flow meter
                        according to process requirements.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="process-box">
                    <div class="process-number">03</div>
                    <h4>Installation</h4>
                    <p>
                        Install and configure the sensors and
                        instrument according to application needs.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="process-box">
                    <div class="process-number">04</div>
                    <h4>Testing & Commissioning</h4>
                    <p>
                        Check instrument operation, readings
                        and available output signals.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- FAQ -->
<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-subtitle">
                Frequently Asked Questions
            </span>

            <h2 class="section-title">
                Ultrasonic Flow Meter FAQs
            </h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto">

                <div class="faq-item">
                    <h4>1. What is an ultrasonic flow meter?</h4>
                    <p>
                        An ultrasonic flow meter is an instrument
                        that measures liquid flow through a pipe
                        using ultrasonic sound waves.
                    </p>
                </div>

                <div class="faq-item">
                    <h4>2. How does an ultrasonic flow meter work?</h4>
                    <p>
                        It measures the velocity of liquid by
                        analysing ultrasonic signals transmitted
                        through the flowing medium.
                    </p>
                </div>

                <div class="faq-item">
                    <h4>3. Can an ultrasonic flow meter be installed without cutting the pipe?</h4>
                    <p>
                        Yes. A suitable clamp-on ultrasonic flow
                        meter can be mounted externally without
                        cutting the pipeline or interrupting flow.
                    </p>
                </div>

                <div class="faq-item">
                    <h4>4. Which liquids can be measured?</h4>
                    <p>
                        Depending on the meter technology and
                        application, ultrasonic flow meters can
                        measure water and various industrial liquids.
                    </p>
                </div>

                <div class="faq-item">
                    <h4>5. Which industries use ultrasonic flow meters?</h4>
                    <p>
                        Water treatment, chemical processing,
                        pharmaceuticals, HVAC, power plants and
                        manufacturing industries use ultrasonic
                        flow measurement systems.
                    </p>
                </div>

                <div class="faq-item">
                    <h4>6. What information is needed to select an ultrasonic flow meter?</h4>
                    <p>
                        Important details include pipe diameter,
                        pipe material, liquid type, operating
                        temperature, pressure and flow range.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- CTA SECTION -->
<section class="cta-section" id="contact">
    <div class="container text-center">

        <h2>
            Looking for Reliable Flow Measurement Solutions?
        </h2>

        <p class="mt-3">
            Contact Yash Engineering Solutions for ultrasonic
            flow measurement requirements and industrial
            flow monitoring solutions.
        </p>

        <a href="tel:+919680682100" class="cta-btn">
            <i class="fa-solid fa-phone me-2"></i>
            +91-9680682100
        </a>

        <a href="mailto:info@yashengineeringsolutions.com"
           class="cta-btn ms-2">
            <i class="fa-solid fa-envelope me-2"></i>
            Send Email
        </a>

    </div>
</section>


<!-- CONTACT DETAILS -->


     <?php include "footer.php" ?>

