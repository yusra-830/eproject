<?php include ("nav.php"); ?>

        <!-- Modal Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Search End -->



        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb py-5"  style="background: url('img/about.jpg') no-repeat center center/cover;">
            <div class="container text-center py-5">
                <h3 class="text-white display-3 mb-4">About Us</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-white">About Us</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        
<!-- About Start -->
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            
            <!-- About Image -->
            <div class="col-lg-5">
                <div class="about-img position-relative">
                    <img src="img/about.png" class="img-fluid rounded shadow" alt="About Glammer Hub">
                </div>
            </div>

            <!-- About Content -->
            <div class="col-lg-7">
                <p class="fs-4 text-uppercase text-primary">About Us</p>
                <h1 class="display-4 mb-4">Welcome to Glammer Hub</h1>
                <p class="mb-4 fs-5">
                    At <b>Glammer Hub</b>, we believe beauty is more than just appearance – it’s confidence, relaxation, and self-care. 
                    We are dedicated to offering the best in spa, hair, and skin care services tailored to your unique needs.
                </p>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-spa fa-3x text-primary"></i>
                            <div class="ms-4">
                                <h5 class="mb-2">Luxury Treatments</h5>
                                <p class="mb-0">From relaxing massages to advanced facials, enjoy services designed to rejuvenate your mind and body.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-gift fa-3x text-primary"></i>
                            <div class="ms-4">
                                <h5 class="mb-2">Special Offers</h5>
                                <p class="mb-0">Exclusive packages and seasonal offers to give you the best beauty experience at Glammer Hub.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <p class="my-4 fs-5">
                    Whether you are looking for a fresh new haircut, glowing skin, or simply a moment of relaxation, 
                    our expert team ensures every visit leaves you feeling confident and refreshed.
                </p>
                
                <!-- Hidden Paragraph (Initially Hidden) -->
                <p id="moreText" class="my-4 fs-5" style="display: none;">
                    At Glammer Hub, we go beyond regular beauty care by combining modern techniques with a relaxing environment. 
                    Our experienced professionals use premium products to ensure the best results in hair styling, manicures, pedicures, 
                    and facial treatments. Each service is designed to help you feel renewed, radiant, and confident inside out. <br><br>
                    We are passionate about giving you a personalized beauty experience in a soothing, welcoming space. 
                    Step into our world of beauty and let us pamper you with care, luxury, and excellence.
                </p>
                
                <!-- Button -->
                <button id="exploreBtn" class="btn btn-primary btn-primary-outline-0 rounded-pill py-3 px-5">
                    Explore More
                </button>
            </div> 
        </div>
    </div>
</div>
<!-- About End -->

<!-- Script -->
<script>
    document.getElementById("exploreBtn").addEventListener("click", function() {
        var moreText = document.getElementById("moreText");
        if (moreText.style.display === "none") {
            moreText.style.display = "block";
            this.innerText = "Show Less";
        } else {
            moreText.style.display = "none";
            this.innerText = "Explore More";
        }
    });
</script>


         <?php include ("footer.php"); ?>
