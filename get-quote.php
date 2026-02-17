<?php include("inc/header.php"); ?>
<div class="banner">
    <img src="images/inner-banner-7.jpg" class="img-fluid" alt="">
    <div class="caption container">
        <h1>Get Quote</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Get Quote</li>
            </ol>
        </nav>
    </div>
</div>
<main id="main">
    <section class="block form-section">
        <div class="container">
            <p class="text-center mb-5">Get a customized quote for industrial sealing solutions. Our team of experts will
                review your <br> requirements and respond promptly.</p>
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
                    <h3>Product Information</h3>
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <label for="">Part Number / Description *</label>
                            <div class="field">
                                <input type="text" class="form-control" placeholder="e.g., O-ring 2-214">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <label for="">Quantity *</label>
                            <div class="field">
                                <input type="number" class="form-control" min="1">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="">Application Details *</label>
                            <div class="field">
                                <textarea class="form-control" name="details" id="details" placeholder="Please provide details about opening temperature, chemical compatibility, pressure
requirements, or any other relevant specifications..."></textarea>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary d-block w-100 mb-4" type="submit">
                        Submit Quote Request <i class="far fa-paper-plane ms-3"></i>
                    </button>
                    <p class="text-center">By submitting this form, you agree to be contacted by our team regarding your quote request.</p>
                </form>
            </div>
        </div>
    </section>
</main>
<?php include("inc/footer.php"); ?>