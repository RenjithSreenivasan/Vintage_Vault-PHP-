<?php session_start() ?>
<!DOCTYPE html>
<html lang="en" class="no-js">
   
    <head>
        <meta charset="utf-8"/>
        <title>VintageVault - Antique Marketplace</title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
         <link href="http://fonts.googleapis.com/css?family=Hind:300,400,500,600,700" rel="stylesheet" type="text/css">
        <meta content="VintageVault" name="author"/>
        <link href="http://fonts.googleapis.com/css?family=Hind:300,400,500,600,700" rel="stylesheet" type="text/css">
        <link href="../Assets/Templates/Main///netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
        <link href="../Assets/Templates/Main/vendor/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css"/>
        <link href="../Assets/Templates/Main/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="../Assets/Templates/Main/css/animate.css" rel="stylesheet">
        <link href="../Assets/Templates/Main/vendor/swiper/css/swiper.min.css" rel="stylesheet" type="text/css"/>
        <link href="../Assets/Templates/Main/css/layout.min.css" rel="stylesheet" type="text/css"/>
        <link rel="shortcut icon" href="favicon.ico"/>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User::Auction Details</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Lottie Animation -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
        <style>
            /* Adjust the slider to fit behind navbar */
            .carousel {
                margin-top: -80px; /* Reduced negative margin */
                z-index: -1;
                position: relative;
                 box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            }
            
            .carousel-inner {
                height: 187px; /* Reduced height */
                overflow: hidden;
                
            }
            
            .carousel-inner .item {
                height: 100%;
            }
            
            .carousel-inner img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                transform: scale(0.8); /* Scale down the image */
            }
            
            /* Adjust carousel content positioning */
            .carousel-centered {
                padding-top: 150px; /* Adjusted padding */
                text-align: center;
            }
            
            /* Hide all text in slider */
            .carousel-title,
            .carousel p {
                display: none;
            }
            
            /* Style for the buttons */
            .btn-theme {
                display: inline-block;
                margin-top: 20px;
                padding: 8px 20px;
                background-color: rgba(0,0,0,0.5);
                color: white;
                border: 1px solid white;
                border-radius: 3px;
                text-decoration: none;
                transition: all 0.3s ease;
            }
            
            .btn-theme:hover {
                background-color: rgba(0,0,0,0.7);
            }
            
            /* Carousel indicators */
            .carousel-indicators {
                bottom: 20px;
            }
            
            .carousel-indicators li {
                background-color: #ccc;
            }
            
            .carousel-indicators .active {
                background-color: #fff;
            }
            *{
                font-family: Hind, sans-serif;
            }
        </style>
    </head>
   
    <body id="body" data-spy="scroll" data-target=".header" >

        <header class="header navbar-fixed-top">
            <nav class="navbar" role="navigation">
                <div class="container">
                    <div class="menu-container js_nav-item">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".nav-collapse">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="toggle-icon"></span>
                        </button>

                        <div class="logo" style="display: flex; justify-content: center; align-items: center; height: 180px; padding: 20px 0;">
                            <a class="logo-wrap" href="#body">
                                <img class="logo-img logo-img-main" src="../Assets/Templates/Main/img/logo.png" alt="VintageVault Logo" style="max-height: 160px; width: auto;">
                                <img class="logo-img logo-img-active" src="../Assets/Templates/Main/img/logo1.png" alt="VintageVault Dark Logo" style="max-height: 160px; width: auto;">
                            </a>
                        </div>
                    </div>

                    <div class="collapse navbar-collapse nav-collapse">
                        <div class="menu-container">
                            <ul class="nav navbar-nav navbar-nav-right">
                                <li class="js_nav-item nav-item"><a class="nav-item-child nav-item-hover" href="AuctioneerHomepage.php">Home</a></li>
                    
                    
                    <li class="js_nav-item nav-item"><a class="nav-item-child nav-item-hover" href="feedback.php">Feedback</a></li>
                    <li class="js_nav-item nav-item"><a class="nav-item-child nav-item-hover" href="ViewAuction.php">Auction</a></li>
                   
                    <li class="js_nav-item nav-item"><a class="nav-item-child nav-item-hover" href="ProductVerification.php">Products</a></li>
                    <li class="js_nav-item nav-item"><a class="nav-item-child nav-item-hover" href="AddAuction.php">Add Auction</a></li>
                    <li class="js_nav-item nav-item"><a class="nav-item-child nav-item-hover" href="../Logout.php">LogOut</a></li>
                    <li class="js_nav-item nav-item"><a class="nav-item-child nav-item-hover" href="Auctioneerprofile.php">My Profile</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Slider with smaller image -->
        <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
       
            <div class="carousel-inner" role="listbox">
                <div class="item active">
                    <img class="img-responsive" alt="Slider Image">
                    <div class="container">
                       
                    </div>
                </div>
                <div class="item">
                    <img class="img-responsive"  alt="Slider Image">
                    <div class="container">
                        <!-- <div class="carousel-centered">
                            <a href="https://en.wikipedia.org/wiki/Online_auction" class="btn-theme btn-theme-sm btn-white-brd text-uppercase"></a>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Rest of your page content -->

        <script src="../Assets/Templates/Main/vendor/jquery.min.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/vendor/jquery-migrate.min.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/vendor/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/vendor/jquery.easing.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/vendor/jquery.back-to-top.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/vendor/jquery.smooth-scroll.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/vendor/jquery.wow.min.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/vendor/swiper/js/swiper.jquery.min.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/js/layout.min.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/js/components/wow.min.js" type="text/javascript"></script>
        <script src="../Assets/Templates/Main/js/components/swiper.min.js" type="text/javascript"></script>
    </body>
</html>