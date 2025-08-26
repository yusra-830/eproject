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
        <div class="container-fluid bg-breadcrumb py-5" style="background: url('img/gallery.jpg') no-repeat center center/cover;">
            <div class="container text-center py-5">
                <h3 class="text-white display-3 mb-4">Our Gallery</h3>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-white">Gallery</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        
 <!-- Gallery Start -->
<div class="container-fluid gallery py-5 bg-light">
  <div class="container py-5">
    <div class="text-center mx-auto mb-5" style="max-width: 800px;">
      <p class="fs-4 text-uppercase text-primary fw-bold">Our Gallery</p>
      <h1 class="display-4 mb-4 text-dark">Glammer Hub Services</h1>
      <p class="text-muted">Explore our professional beauty & spa services in the gallery below.</p>
    </div>

    <!-- Tabs -->
    <div class="tab-class text-center">
      <ul class="nav nav-pills d-inline-flex justify-content-center mb-5">
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill active"
             data-bs-toggle="pill" href="#tab-1"><span class="text-dark">All</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-2"><span class="text-dark">Hair Care</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-3"><span class="text-dark">Nail Care</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-4"><span class="text-dark">Facials</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-5"><span class="text-dark">Waxing</span></a>
        </li>
      </ul>

      <!-- Tab Content -->
      <div class="tab-content">

        <!-- All Gallery -->
        <div id="tab-1" class="tab-pane fade show active p-0">
          <div class="row g-4">
            <!-- Example Hair Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow">
                <img class="img-fluid w-100" src="img/step_cut.jpg" alt="Haircut - Ladies">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Haircut - Ladies</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="img/step_cut.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <!-- Example Nail Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow">
                <img class="img-fluid w-100" src="img/Acrylic Nails.jpg" alt="Luxury Manicure">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Luxury Manicure</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="img/Acrylic Nails.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <!-- Example Facial Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow">
                <img class="img-fluid w-100" src="img/gold_facial.jpg" alt="Gold Facial">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Gold Facial</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="img/gold_facial.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <!-- Example Waxing Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow">
                <img class="img-fluid w-100" src="img/waxing.jpg" alt="Full Body Wax">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Full Body Wax</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="img/waxing.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Hair Care -->
        <div id="tab-2" class="tab-pane fade p-0">
          <div class="row g-4">
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow">
                <img class="img-fluid w-100" src="img/hair_treatment.jpg" alt="Hair Treatment">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Hair Treatment</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="img/hair_treatment.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Nail Care -->
        <div id="tab-3" class="tab-pane fade p-0">
          <div class="row g-4">
            <!-- Repeat Nail Service Items Here -->
          </div>
        </div>

        <!-- Facials -->
        <div id="tab-4" class="tab-pane fade p-0">
          <div class="row g-4">
            <!-- Repeat Facial Service Items Here -->
          </div>
        </div>

        <!-- Waxing -->
        <div id="tab-5" class="tab-pane fade p-0">
          <div class="row g-4">
            <!-- Repeat Waxing Service Items Here -->
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<!-- Gallery End -->
         <?php include ("footer.php"); ?>