<?php
// Load city configuration
require_once __DIR__ . '/config-loader.php';
$config = $GLOBALS['CITY_CONFIG'];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="<?php echo htmlspecialchars($config['brand_name']); ?>">
    <title>Home Tuition and Tutor in <?php echo htmlspecialchars($config['city_name']); ?>, Best Home tutor for IB Board, Cambridge Board ICSE & CBSE Board in <?php echo htmlspecialchars($config['city_name']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($config['brand_name']); ?> Named for best Home Tuition and Tutor provider in <?php echo htmlspecialchars($config['city_name']); ?>, also offers best Home Tutors for IB Board, Cambridge Board ICSE & CBSE Board in <?php echo htmlspecialchars($config['city_name']); ?>, Call Now for Home Tutor <?php echo htmlspecialchars($config['phone_2']); ?>">
    <meta name="keywords" content="Home Tuition and Tutor in <?php echo htmlspecialchars($config['city_name']); ?>, Best Home tutor for IB Board, Cambridge Board ICSE & CBSE Board in <?php echo htmlspecialchars($config['city_name']); ?>, Home Tutor in <?php echo htmlspecialchars($config['city_name']); ?>">
    <link rel="shortcut icon" href="../assets/img/favicon.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="../assets/img/favicon.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../assets/img/favicon.png">
    <link rel="apple-touch-icon" sizes="114x114" href="../assets/img/favicon.png">
    <meta name="googlebot" content="index,follow">
    <!-- Open Graph data -->
    <meta property='og:locale' content='en_us'>
    <meta property='og:title' content='Home Tuition and Tutor in <?php echo htmlspecialchars($config['city_name']); ?>, Best Home tutor for IB Board, Cambridge Board ICSE & CBSE Board in <?php echo htmlspecialchars($config['city_name']); ?>'>
    <meta property="og:description" content="<?php echo htmlspecialchars($config['brand_name']); ?> Named for best Home Tuition and Tutor provider in <?php echo htmlspecialchars($config['city_name']); ?>, also offers best Home Tutors for IB Board, Cambridge Board ICSE & CBSE Board in <?php echo htmlspecialchars($config['city_name']); ?>, Call Now for Home Tutor @ <?php echo htmlspecialchars($config['phone_2']); ?>">
    <meta property='og:url' content='https://www.<?php echo htmlspecialchars($config['website_url']); ?>/'>
    <meta property='og:site_name' content='<?php echo htmlspecialchars($config['brand_name']); ?>'>
    <meta property='og:type' content='article'>
    <link rel="canonical" href="index.php">
    <meta name="contactstreetaddress1" content="<?php echo htmlspecialchars($config['city_name']); ?>">
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="Home Tuition and Tutor in <?php echo htmlspecialchars($config['city_name']); ?>, Best Home tutor for IB Board, Cambridge Board ICSE & CBSE Board in <?php echo htmlspecialchars($config['city_name']); ?>">
    <meta itemprop="description" content="<?php echo htmlspecialchars($config['brand_name']); ?> Named for best Home Tuition and Tutor provider in <?php echo htmlspecialchars($config['city_name']); ?>, also offers best Home Tutors for IB Board, Cambridge Board ICSE & CBSE Board in <?php echo htmlspecialchars($config['city_name']); ?>, Call Now for Home Tutor @ <?php echo htmlspecialchars($config['phone_2']); ?>">
    <meta itemprop="image" content="https://www.<?php echo htmlspecialchars($config['website_url']); ?>/assets/logo/logo1.png">
 
    <!-- Favicons -->
    <link href="../assets/img/favicon.png" rel="icon">
    <link href="https://www.<?php echo htmlspecialchars($config['website_url']); ?>/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <!-- Google Fonts -->
    <link href="css?family=Open+Sans:300,300i,400,400i,500,600,700,700i|Montserrat:300,400,500,600,700" rel="stylesheet">
    <!-- Bootstrap CSS File -->
    <link href="../assets/lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Libraries CSS Files -->
    <link href="../assets/lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="../assets/lib/ionicons/css/ionicons.min.css" rel="stylesheet">
    <link href="../assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="../assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <!-- Bootstrap core CSS -->
    <link href="../assets/for-bootstrap/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Main Stylesheet File -->
    <link href="https://www.<?php echo htmlspecialchars($config['website_url']); ?>/assets/css/style.css" rel="stylesheet">
    <link href="../assets/for-bootstrap/custom.css" rel="stylesheet">
    <script src="../ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  </head>
  <body>
    <div class="fixed-top shadow">
      <div class="theme-bg text-white top text-center">
        <div class="container">
          <div class="row">
            <div class="col-12 header-txt">
              <p>For Tutor call Now : <?php echo htmlspecialchars($config['phone_1']); ?>, <?php echo htmlspecialchars($config['phone_2']); ?></p>
            </div>
          </div>
        </div>
      </div>
      <!-- Navigation -->
      <!-- Navigation -->
      <div class="bg-white">
        <div class="container" style="    max-width: 1300px;">
          <div class="row py-3 py-md-3 py-lg-3">
            <div class="col-3 col-lg-3">
              <div class="logo ">
                <!-- Uncomment below if you prefer to use an image logo -->
                <div class="text-light">
                  <a href="index.php" class="scrollto">
                    <span>
                      <img src="../assets/logo/logo1.png" class="logo-img">
                    </span>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-8">
              <nav class="main-nav  float-right d-none d-lg-block">
                <ul class="nav-menu">
                  <li class="menu-active">
                    <a href="index.php">Home</a>
                  </li>
                  <li class="">
                    <a href="about_us.php">About us</a>
                  </li>
                  <li class="">
                    <a href="our_course.php">Our Course</a>
                  </li>
                   <li class="">
                    <a href="tutor-registration.php">Tutor Reg</a>
                  </li>
                  
                  <li class="menu-active">
                    <a href="index.php">Gallery</a>
                  </li>
                  <li>
                    <a href="contact_us.php">Contact us</a>
                  </li>
                  <li class="get">
                    <a href="https://wa.me/<?php echo htmlspecialchars($config['whatsapp_number']); ?>?text=I have a query..">Book Now</a>
                  </li>
                 
                </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
      <!-- Navigation -->
    </div>


