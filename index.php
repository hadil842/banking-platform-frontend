<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Fixies - Maintenance</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/css/animated.css">
    <link rel="stylesheet" href="assets/css/owl.css">

  </head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.php" class="logo">
              <h4>Fix<span>Ies</span></h4>
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
              <li class="scroll-to-section"><a href="#about">About Us</a></li>
              <li class="scroll-to-section"><a href="#services">Services</a></li>
              <li class="scroll-to-section"><a href="#portfolio">Portfolio</a></li>
               
              <?php if (isset($_SESSION['username'])): ?>
                    
                    <li class="scroll-to-section">
                      <div class="main-red-button">
                        <a href="#">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</a>
                      </div>
                    </li>
                    <li class="scroll-to-section">
                      <div class="main-red-button">
                        <a href="logout.php">Sign Out</a>
                      </div>
                    </li>
                  <?php else: ?>
                    <li class="scroll-to-section">
                      <div class="main-red-button">
                        <a href="login.php">Sign In/Up</a>
                      </div>
                    </li>
                  <?php endif; ?>
 
            </ul>        
            <a class='menu-trigger'>
                <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6 align-self-center">
              <div class="left-content header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                <h6>Welcome to Fixies</h6>
                <h2>We Can <em>Fix your machine</em> &amp; <span>It is</span> Guaranteed</h2>
                <p>Fixies is a professional company that gives you the fastest service you need with highly professional emplyees.</p>
                <form >
                  <fieldset>
                  <a href="machine.php" class="oval-button">Go To Forum</a>
                  </fieldset>
                </form>
                <p>Already dropped off a machine for some TLC ? </p>
                <form >
                  <fieldset>
                  <a href="indexfact.php" class="oval-button">Get your bill</a>

                  </fieldset>
                </form>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                <img src="assets/images/img1.png" alt="team meeting">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="about" class="about-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <img src="assets/images/about-left-image.png" alt="person graphic">
          </div>
        </div>
        <div class="col-lg-8 align-self-center">
          <div class="services">
            <div class="row">
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                  <div class="icon">
                    <img src="assets/images/repair.png" alt="reporting">
                  </div>
                  <div class="right-text">
                    <h4>Repair Services</h4>
                    <p>Quick and reliable repair services to restore your equipment to its optimal condition, minimizing downtime and maximizing performance</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                  <div class="icon">
                    <img src="assets/images/fast-delivery.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>Convenient Pick-Up & Delivery</h4>
                    <p>Enjoy the convenience of hassle-free pick-up and delivery, saving you time and effort while we take care of the rest</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.9s">
                  <div class="icon">
                    <img src="assets/images/gear.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4> Maintenance & Check-ups</h4>
                    <p>Keep your equipment running smoothly with our reliable maintenance and check-up services, ensuring peace of mind and top performance</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="1.1s">
                  <div class="icon">
                    <img src="assets/images/consultant.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>Consulting & Diagnosis</h4>
                    <p>Get expert consulting and precise diagnosis to identify issues quickly and find the best solutions, ensuring your needs are met efficiently</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="services" class="our-services section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center  wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
          <div class="left-image">
            <img src="assets/images/services-left-image.png" alt="">
          </div>
        </div>
        <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
          <div class="section-heading">
            <h2>Why Choose Us? <em>Fixies</em> service &amp; <span>Consulting</span> Advice</h2>
            <p>☑️Experienced and certified technicians

              <br>☑️Fast response time
              
              <br>☑️Transparent pricing
              
              <br>☑️Service at your home or in our workshop
              
              <br>☑️Customer satisfaction guaranteed</p>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="first-bar progress-skill-bar">
                <h4>Costumer-Company exchange</h4>
                <span>84%</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="second-bar progress-skill-bar">
                <h4>Functional Machines after Fixies Repair Service</h4>
                <span>88%</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="third-bar progress-skill-bar">
                <h4>Costumer satisfaction</h4>
                <span>94%</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="portfolio" class="our-portfolio section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="section-heading  wow bounceIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <h2>See What Our Agency <em>Offers</em> &amp; What We <span>Provide</span></h2>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3 col-sm-6">
          <a href="#">
            <div class="item wow bounceInUp" data-wow-duration="1s" data-wow-delay="0.3s">
              <div class="hidden-content">
                <h4>Genuine Spare Parts</h4>
                <p>We supply and install original replacement parts for all major appliance brands.</p>
              </div>
              <div class="showed-content">
                <img src="assets/images/service.png" alt="">
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-sm-6">
          <a href="#">
            <div class="item wow bounceInUp" data-wow-duration="1s" data-wow-delay="0.4s">
              <div class="hidden-content">
                <h4>Installation Services</h4>
                <p>We handle safe and professional installation of new appliances and functioning properly from day one.</p>
              </div>
              <div class="showed-content">
                <img src="assets/images/tool-box.png" alt="">
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-sm-6">
          <a href="#">
            <div class="item wow bounceInUp" data-wow-duration="1s" data-wow-delay="0.5s">
              <div class="hidden-content">
                <h4>Customer Support & Advice</h4>
                <p>Our friendly team is here to offer honest advice.</p>
              </div>
              <div class="showed-content">
                <img src="assets/images/mechanic.png" alt="">
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-sm-6">
          <a href="#">
            <div class="item wow bounceInUp" data-wow-duration="1s" data-wow-delay="0.6s">
              <div class="hidden-content">
                <h4>Preventive Maintenance</h4>
                <p>Regular maintenance services to keep your appliances running efficiently.</p>
              </div>
              <div class="showed-content">
                <img src="assets/images/predictive.png" alt="">
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>




  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.25s">
          <p>© Copyright 2025 Fixies Co. All Rights Reserved. 
          
          <br>Made with love By Power Girls ❤</p>
        </div>
      </div>
    </div>
  </footer>
  <!-- Scripts -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/animation.js"></script>
  <script src="assets/js/imagesloaded.js"></script>
  <script src="assets/js/templatemo-custom.js"></script>

</body>
</html>