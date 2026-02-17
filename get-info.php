<?php include("inc/header.php"); ?>
<div class="banner">
    <img src="images/inner-banner-8.jpg" class="img-fluid" alt="">
    <div class="caption container">
        <h1>Get Info</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Get Info</li>
            </ol>
        </nav>
    </div>
</div>
<main id="main">
    <section class="block form-section">
        <div class="container">
            <p class="text-center mb-5">If you just need to ask a question or need general information, please call 512.832.0047 and Toll Free <br> 800.900.SEAL (7325) or fill out the following. If you are looking for a quote, please <a href="#">click here</a> .</p>
            <div class="form-block">
                <form action="#">
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <label for="">Company Name *</label>
                            <div class="field">
                                <input type="text" class="form-control" placeholder="Your Company Name">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <label for="">City, State *</label>
                            <div class="field">
                                <input type="text" class="form-control" placeholder="Austin, TX">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <label for="">Contact Name *</label>
                            <div class="field">
                                <input type="text" class="form-control" placeholder="John Doe">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <label for="">Phone Number *</label>
                            <div class="field">
                                <input type="text" class="form-control" placeholder="(512) 832-0047">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="">Email Address *</label>
                            <div class="field">
                                <input type="email" class="form-control" placeholder="Your Email Address">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="">Description</label>
                            <div class="field">
                                <textarea class="form-control" name="description" id="description"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="recaptcha mb-4"><img src="./images/recaptcha.png" class="img-fluid" alt="recaptcha"></div>
                    <div class="row">
                        <div class="col-sm-6">
                             <button class="btn btn-primary d-block w-100" type="submit">
                                Submit Quote Request <i class="far fa-paper-plane ms-3"></i>
                            </button>
                        </div>
                         <div class="col-sm-6">
                             <button class="btn btn-primary d-block w-100" type="submit">
                                Reset
                            </button>
                        </div>
                    </div>
                   
                </form>
            </div>
        </div>
    </section>
</main>
<?php include("inc/footer.php"); ?>