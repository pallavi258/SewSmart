
 <!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>SewSmart</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/progressbar_barfiller.css">
    <link rel="stylesheet" href="assets/css/gijgo.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/animated-headline.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- ? Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="assets/img/logo/loder.png" alt="">
                </div>
            </div>
        </div>
    </div> 
    <!-- Preloader Start-->
    <header>
        <!-- Header Start -->
        <div class="header-area header_area">
            <div class="main-header">
             <div class="header-bottom header-sticky">
                <!-- Logo -->
                <div class="logo">
                    <a href="index.php"><img src="assets/img/logo/Picture.png" alt=""></a>
                </div>
                <div class="header-left  d-flex f-right align-items-center">
                    <!-- Main-menu -->
                    <div class="main-menu f-right d-none d-lg-block">
                       <nav> 
                            <ul id="navigation">                                                                                                                                     
                                <li><a href="index.php">Home</a></li>
                                <li><a href="about.html">About</a></li>
                                <li><a href="services.html">Services</a></li>
                                <li><a href="contact.html">Contact</a></li>
                                <li><a href="design.html">Design</a></li>
                                <li><a href="#">Login</a>
								 <ul class="submenu">
                                        <li><a href="Customer_login.html">Customer login</a></li>
                                        <li><a href="tailor_login.html">Tailor Login</a></li>
                                    </ul>
									</li>
                                <li><a href="#">Register</a>
                                <ul class="submenu">
                                        <li><a href="Customer_register.html">Customer</a></li>
                                        <li><a href="tailor_register.html">Tailor</a></li>
                                    </ul>
                                </li>
                        </nav>
                    </div>
                  
                </div>          
                <!-- Mobile Menu -->
                <div class="col-12">
                    <div class="mobile_menu d-block d-lg-none"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
</header>
<main>
    <!--? slider Area Start-->
    <div class="slider-area position-relative">
        <div class="slider-active">
            <!-- Single Slider -->
            <div class="single-slider position-relative hero-overly slider-height2  d-flex align-items-center" data-background="assets/img/hero/h1_hero.png">
                <div class="container">
                 <div class="row">
                     <div class="col-xl-6 col-lg-6">
                        <div class="hero-caption hero-caption2">
                            <img src="assets/img/hero/hero-icon.png" alt="" data-animation="zoomIn" data-delay="1s">
                            <h2 data-animation="fadeInLeft" data-delay=".4s">Orders</h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Left img -->
            <div class="hero-img hero-img2">
                <img src="assets/img/hero/h2_hero2.png" alt=""  data-animation="fadeInRight" data-transition-duration="5s">
            </div>
        </div>
    </div>
</div>
<main>
    <!-- Designs Section Start -->
    <section class="categories-area section-padding40">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8 col-md-10">
                    <div class="section-tittle text-center mb-70">
                        <h2>View All Orders</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                include 'connects.php';
                $conn = connectdb();
 
                $sql = "SELECT * FROM orders";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '
                        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                            <div class="single-cat mb-50 wow fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">
                                <div class="cat-icon">
                                    <img src="'.$row["design_image"].'"  style="height:280px; width:70%; object-fit:cover;">
                                </div>
                                <div class="cat-cap">
								 
					              <div><a href="#"><p>Customer : '.$row["email"].' </p></a></div>
					              <div><a href="#"><p>Design id : '.$row["design_id"].'</p></a></div>
					              <div><a href="#"><p>Chest : '.$row["chest"].'</p></a></div>
					              <div><a href="#"><p>Waist : '.$row["waist"].'</p></a></div>
					              <div><a href="#"><p>Length : '.$row["length"].'</p></a></div>
					              <div><a href="#"><p>Sleeve length : '.$row["sleeve_length"].'</p></a></div>
					            
								  
								  
                                 
                                    
								
                                </div>
								
								 <p><a href="talior_list.php?design_id=' . $row["design_id"] . '" class="btn btn-primary">Assigns</a></p>
                            </div>
                        </div>';
                    }
                } 

                $conn->close();
                ?>
            </div>
        </div>
    </section>
    <!-- Designs Section End -->
</main>

<!-- Footer Start -->
<footer>
    <div class="footer-wrapper section-bg2 pl-100" style="background-image: url('assets/img/gallery/footer-bg.png');">
        <div class="footer-area footer-padding">
            <div class="container">
                <div class="row justify-content-end">
                    <!-- Footer About -->
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-logo mb-35">
                                <a href="index.php"><img src="assets/img/logo/logo2_footer.png" alt="Footer Logo"></a>
                            </div>
                            <div class="footer-tittle">
                                <div class="footer-pera">
                                    <p>Elegant designs tailored to perfection. Experience quality with SewSmart.</p>
                                </div>
                                <ul>
                                    <li><a href="tel:+807833673904">(80) 783 367-3904</a></li>
                                    <li><a href="tel:+807833673904">(80) 783 367-3904</a></li>
                                </ul>
                            </div>
                            <div class="footer-social">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>Quick Links</h4>
                                <ul>
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="about.html">About</a></li>
                                    <li><a href="services.html">Services</a></li>
                                    <li><a href="blog.html">Blog</a></li>
                                    <li><a href="contact.html">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom-area">
            <div class="container">
                <div class="footer-border">
                    <div class="row align-items-center">
                        <div class="col-xl-12 text-center">
                            <div class="footer-copy-right">
                                <p>
                                    &copy; <script>document.write(new Date().getFullYear());</script> All rights reserved | Designed with
                                    <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank" rel="noopener">Colorlib</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</footer>

<!-- Scroll Up -->
<div id="back-top">
    <a title="Go to Top" href="#"><i class="fas fa-level-up-alt"></i></a>
</div>

<!-- JS here -->
<script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/wow.min.js"></script>
<script src="assets/js/jquery.slicknav.min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
