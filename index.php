<?php include("inc/header.php"); ?>
<div id="carouselExampleFade" class="carousel carousel-fade main-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators d-none d-lg-flex flex-column container">
        <div class="inner-indicators">
            <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1">01</button>
            <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="1"
                aria-label="Slide 2">02</button>
            <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="2"
                aria-label="Slide 3">03</button>
        </div>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="./images/banner3.jpg" alt="Support Banner image">
            <div class="caption container">
                <div class="inner">
                    <h1>Support</h1>
                    <p>The ability to constantly and consistently exceed the customer's expectations.</p>
                    <a href="#" class="btn btn-primary">Request a Quote</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <img src="./images/banner2.jpg" alt="Solutions banner Image">
            <div class="caption container">
                <div class="inner">
                    <h1>Solutions</h1>
                    <p>A course of action, through a product or service that provides our customer with a successful
                        result or outcome.</p>
                    <a href="#" class="btn btn-primary">Request a Quote</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <img src="./images/banner1.jpg" alt="Innovation banner image">
            <div class="caption container">
                <div class="inner">
                    <h1>Innovation</h1>
                    <p>The combination, or synthesis of knowledge in original, relevant, valued new products, processes,
                        or services.</p>
                    <a href="#" class="btn btn-primary">Request a Quote</a>
                </div>
            </div>
        </div>
    </div>
</div>
<main id="main">
    <section class="block intro-block">
        <div class="container position-relative">
            <a href="#" class="btn-scrolldown d-none d-xxl-flex">
                Scroll <br> down
            </a>
            <div class="row m-0">
                <div class="col-md-5 mt-5 mt-md-0 order-2 order-md-1">
                    <div class="circle mx-sm-auto">
                        <img src="./images/intro-image.jpg" class="img-fluid rounded-circle" alt="">
                    </div>
                </div>
                <div class="col-md-6 intro-text text-center text-md-start order-1 order-md-2">
                    <h2>Austin Seal Company</h2>
                    <p>Austin Seal Company has experienced and knowledgeable account managers and customer service
                        representatives, as well as a large, local inventory to help you with all of your sealing needs.
                    </p>
                    <p> Our outside account managers can assist you with application and design review, material
                        selection, seal and profile design, problem solving, sampling and prototyping, as well as
                        failure analysis and recommendations.</p>
                    <div
                        class="d-flex flex-wrap flex-md-nowrap align-items-center justify-content-center justify-content-md-start mb-3 mb-md-0">
                        <img src="./images/iso9001.png" class="img-fluid" alt="">
                        <a href="#" class="btn btn-primary">Read More</a>
                    </div>
                    <p><strong>Please call 512.832.0047 or fill out a <a href="#">quote form</a> to see how we can
                            help.</strong></p>
                </div>
            </div>
        </div>
    </section>
    <section class="block marketing-block">
        <div class="container text-center">
            <h2>markets served</h2>
            <p>Austin Seal serves a number of high-tech industries providing a broad range <br> of quality seals and
                accessories as well as custom solutions.</p>
        </div>
        <div class="slider-container">
            <div id="focus-center-slider" class="splide">
                <div class="splide__track">
                    <ul class="splide__list">
                        <!-- Slide 1 - Using img tag -->
                        <li class="splide__slide">
                            <div class="slide-content">
                                <div class="slide-number">1</div>
                                <img src="./images/slide1.jpg" alt="Intro Image" class="slide-image" />
                                <div class="slide-info">
                                    <h3 class="slide-title">Semiconductor</h3>
                                </div>
                            </div>
                        </li>

                        <!-- Slide 2 - Using img tag -->
                        <li class="splide__slide">
                            <div class="slide-content">
                                <div class="slide-number">2</div>
                                <img src="./images/slide2.jpg" alt="Beach Scene" class="slide-image" />
                                <div class="slide-info">
                                    <h3 class="slide-title">Chemical</h3>
                                </div>
                            </div>
                        </li>

                        <!-- Slide 3 - Using img tag -->
                        <li class="splide__slide">
                            <div class="slide-content">
                                <div class="slide-number">3</div>
                                <img src="./images/slide3.jpg" alt="City View" class="slide-image" />
                                <div class="slide-info">
                                    <h3 class="slide-title">Medical</h3>
                                </div>
                            </div>
                        </li>

                        <!-- Slide 4 - Using img tag -->
                        <li class="splide__slide">
                            <div class="slide-content">
                                <div class="slide-number">4</div>
                                <img src="./images/slide4.jpg" alt="Forest Path" class="slide-image" />
                                <div class="slide-info">
                                    <h3 class="slide-title">Aerospace</h3>
                                </div>
                            </div>
                        </li>

                        <!-- Slide 5 - Using img tag -->
                        <li class="splide__slide">
                            <div class="slide-content">
                                <div class="slide-number">5</div>
                                <img src="./images/slide5.jpg" alt="Photovoltaic Industry" class="slide-image" />
                                <div class="slide-info">
                                    <h3 class="slide-title">Photovoltaic Industry</h3>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="block featured-products-block text-white">
        <div class="container">
            <div class="head d-flex justify-content-between align-items-center pb-4">
                <h2 class="text-white">Featured products</h2>
                <a href="#" class="btn btn-primary">Explore All Products</a>
            </div>
            <div class="outer-tabs d-flex flex-wrap">
                <div class="tab-sidebar pt-5">
                    <nav>
                        <ul id="tab-nav">
                            <li>
                                <a href="#" data-tab="kalrez" class="active">Kalrez®</a>
                            </li>
                            <li>
                                <a href="#" data-tab="orings">O-Rings</a>
                            </li>
                            <li>
                                <a href="#" data-tab="spliced-orings">Spliced O-Rings</a>
                            </li>
                            <li>
                                <a href="#" data-tab="custom-molded">Custom Molded Shapes</a>
                            </li>
                            <li>
                                <a href="#" data-tab="gaskets">Gaskets</a>
                            </li>
                            <li>
                                <a href="#" data-tab="spring-energized">Spring Energized (PTFE) Seals</a>
                            </li>
                            <li>
                                <a href="#" data-tab="extrusions">Extrusions</a>
                            </li>
                            <li>
                                <a href="#" data-tab="specialty">Specialty Products and Services</a>
                            </li>
                            <li>
                                <a href="#" data-tab="materials">Materials</a>
                            </li>
                            <li>
                                <a href="#" data-tab="emi-shielding">EMI / RFI Shielding</a>
                            </li>
                            <li>
                                <a href="#" data-tab="vacuum">Vacuum</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="tab-content  pt-5">
                    <div id="tab-content-container">
                        <!-- Initial content will be loaded here via Ajax -->
                        <div class="data-group" id="initial-content">
                            <!-- Your initial Kalrez content here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading indicator (hidden by default) -->
            <div id="loading" style="display: none; text-align: center; padding: 20px;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </section>
    <section class="block distributors-block pb-0">
        <div class="container">
            <h2 class="text-white text-center">Authorized <br>Distributors</h2>
            <p>Austin Seal offers a broad range of quality sealing products from <br> world-class manufacturers. The manufacturers we work with include:</p>
            <ul>
                <li><img src="./images/logo1.png" alt="Logo1" class="img-fluid"></li>
                <li><img src="./images/logo2.png" alt="Logo2" class="img-fluid"></li>
                <li><img src="./images/logo5.png" alt="Logo5" class="img-fluid"></li>
                <li><img src="./images/logo3.png" alt="Logo3" class="img-fluid"></li>
                <li><img src="./images/logo4.png" alt="Logo4" class="img-fluid"></li>
                <li><img src="./images/logo6.png" alt="Logo6" class="img-fluid"></li>
                <li><img src="./images/logo7.png" alt="Logo7" class="img-fluid"></li>
                <li><img src="./images/logo8.png" alt="Logo8" class="img-fluid"></li>
                <li><img src="./images/logo9.png" alt="Logo9" class="img-fluid"></li>
                <li><img src="./images/logo10.png" alt="Logo10" class="img-fluid"></li>
            </ul>
        </div>
    </section>
</main>
<?php include("inc/footer.php"); ?>