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
        <div class="container-fluid bg-breadcrumb py-5" style="background: url('img/price.jpg') no-repeat center center/cover;">
            <div class="container text-center py-5">
                <h3 class="text-white display-3 mb-4">Our Price Plan</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-white">price Page</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        
   <!-- Pricing Start -->
<div class="container-fluid pricing py-5">
    <div class="container py-5">
        <div class="owl-carousel pricing-carousel">
            
            <!-- Hair Services -->
            <div class="pricing-item">
                <div class="rounded pricing-content">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>4,999
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Hair Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Haircut - Ladies</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Hair Coloring - Roots</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Keratin Treatment</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Blow-dry Styling</p>
                        <a href="appointment.php?package=Hair Package" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Nail Services -->
            <div class="pricing-item">
                <div class="pricing-content rounded">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>2,499
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Nail Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Luxury Manicure</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Luxury Pedicure</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Gel Nail Polish</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Nail Art</p>
                        <a href="appointment.php?package=Nail Package" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Facial Services -->
            <div class="pricing-item">
                <div class="pricing-content rounded">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>3,999
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Facial Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Whitening Facial</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Gold Facial</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Hydrating Facial</p>
                        <p><i class="fa fa-check text-primary me-2"></i>LED Light Therapy</p>
                        <a href="appointment.php?package=Facial Package" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Waxing Services -->
            <div class="pricing-item">
                <div class="pricing-content rounded">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>1,999
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Waxing Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Full Body Wax</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Arms Wax</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Legs Wax</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Face Wax</p>
                        <a href="appointment.php?package=Waxing Package" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Pricing End -->

         <?php include ("footer.php"); ?>