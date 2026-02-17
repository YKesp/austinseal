<?php $basename = basename($_SERVER['SCRIPT_FILENAME']); ?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <title>Austin Seal Company</title>
    <!-- Bootstrap CSS -->
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Mulish:ital,wght@0,200..1000;1,200..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"  href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <?php if($basename=='index.php'){ ?>
    <link rel="stylesheet" href="css/home.css">
    <?php } else {?>
    <link rel="stylesheet" href="css/all.css">
    <?php }?>
</head>
<body>
    <div id="wrapper">
        <header id="header" class="header sticky-top rightmenu">
            <div class="upper-header">
                <div class="container d-flex gap-2 flex-sm-row justify-content-end align-items-center p-xl-0">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <ul class="d-flex gap-2 gap-md-3 list-unstyled p-0 m-0 align-items-center">
                            <li><a href="mailto:info@menasasi.org" class="d-flex gap-2 align-items-center email-link"><i class="fas fa-envelope"></i><span class="d-none d-md-inline-block">sales@austinseal.com</span></a></li>
                            <li><div class="vr py-2 opacity-100 bg-white"></div></li>
                            <li><a href="tel:5128320047" class="d-flex gap-2 align-items-center"><i class="fas fa-phone"></i><span class="d-none d-md-inline-block">512.832.0047</span></a></li>
                            <li><div class="vr py-2 opacity-100 bg-white d-none d-lg-block"></div></li>
                         </ul> 
                        <form action="#" role="search" method="get" class="search-form">
                            <div class="search-input-wrapper">
                                <div class="field"><input type="text" class="search-input" placeholder="Search for Products..." value="" name="s"></div>
                                <button type="submit" class="search-button search-link2 search-submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <nav class="navbar navbar-expand-lg p-xl-0">
                <div class="container d-flex justify-content-between align-items-center p-xl-0">
                    <a class="navbar-brand" href="index.php">
                        <img src="images/logo.png" alt="site.org">
                    </a>
                    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                        <ul class="navbar-nav m-0 justify-content-end" id="nav">
                            <li class="nav-item">
                                <a class="nav-link" href="about.php">About Usz</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="authorized-distributor.php">Authorized Distributor</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="featured-products.php">Products</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="markets-served.php">Markets Served</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="get-quote.php">Get Quote</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="get-info.php">Get Info</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="technical-info.php">Technical Info</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact.php">Contact Us</a>
                            </li>         
                        </ul>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span>&#9776;</span> <!-- This will be hidden by CSS -->
                    </button>
                </div>
            </nav>
        </header>
        <!-- <div class="sticky-btn"><a href="#" class="btn"> Contact Us  </a></div> -->