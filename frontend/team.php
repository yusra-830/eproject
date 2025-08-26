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
        <div class="container-fluid bg-breadcrumb py-5" style="background: url('img/team.jpg') no-repeat center center/cover;">
            <div class="container text-center py-5">
                <h3 class="text-white display-3 mb-4">Our Team</h3>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-white">Team</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        
       <!-- Team Start -->
<div class="container-fluid team py-5">
    <div class="container py-5">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <p class="fs-4 text-uppercase text-primary">Our Team</p>
            <h1 class="display-4 mb-4">Glammer Hub Specialists</h1>
        </div>
        <div class="row g-4">
            
            <!-- Aliya Raza -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="team-item">
                    <div class="team-img rounded-top">
                        <img src="img/styler1.jpg" class="img-fluid w-100 rounded-top bg-light height-10" alt="Aliya Raza">
                    </div>
                    <div class="team-text rounded-bottom text-center p-4">
                        <h3 class="text-white">Aliya Raza</h3>
                        <p class="mb-0 text-white">Glammer Hub Expert</p>
                        <small class="d-block text-light">📧 aliya1@gmail.com</small>
                    </div>
                </div>
            </div>

            <!-- Hania Malik -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="team-item">
                    <div class="team-img rounded-top">
                        <img src="img/styler2.jpg" class="img-fluid w-100 rounded-top bg-light" alt="Hania Malik">
                    </div>
                    <div class="team-text rounded-bottom text-center p-4">
                        <h3 class="text-white">Hania Malik</h3>
                        <p class="mb-0 text-white">Glammer Hub Expert</p>
                        <small class="d-block text-light">📧 hania1@gmail.com</small>
                    </div>
                </div>
            </div>

            <!-- Bisma Hussain -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="team-item">
                    <div class="team-img rounded-top">
                        <img src="img/styler3.jpg" class="img-fluid w-100 rounded-top bg-light" alt="Bisma Hussain">
                    </div>
                    <div class="team-text rounded-bottom text-center p-4">
                        <h3 class="text-white">Bisma Hussain</h3>
                        <p class="mb-0 text-white">Glammer Hub Expert</p>
                        <small class="d-block text-light">📧 bisma1@gmail.com</small>
                    </div>
                </div>
            </div>

            <!-- Farhana Siddiqui -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="team-item">
                    <div class="team-img rounded-top">
                        <img src="img/styler4.jpg" class="img-fluid w-100 rounded-top bg-light height-10" alt="Farhana Siddiqui">
                    </div>
                    <div class="team-text rounded-bottom text-center p-4">
                        <h3 class="text-white">Farhana Siddiqui</h3>
                        <p class="mb-0 text-white">Glammer Hub Expert</p>
                        <small class="d-block text-light">📧 farhana1@gmail.com</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Team End -->

        <?php include ("footer.php"); ?>