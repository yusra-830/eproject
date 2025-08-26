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
        <div class="container-fluid bg-breadcrumb py-5"  style="background: url('img/service.jpg') no-repeat center center/cover;">
            <div class="container text-center py-5">
                <h3 class="text-white display-3 mb-4">Our Services</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-white">Service Page</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        
<!-- Services Start -->
<div class="container-fluid services py-5">
  <div class="container py-5">
    <div class="mx-auto text-center mb-5" style="max-width: 800px;">
      <p class="fs-4 text-uppercase text-center text-primary">Our Services</p>
      <h1 class="display-3">Glammer Hub Services</h1>
    </div>
    
    <div class="row g-4" id="services-list">
      
      <!-- HAIR (4 Cards) -->
      <div class="col-lg-6 service-item hair">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/curls.jpg" class="img-fluid rounded mb-3" alt="Hair Styling">
          <h3>Hair Styling</h3>
          <p>Trendy and professional styling for all events.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item hair">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/haircut_ladies.jpg" class="img-fluid rounded mb-3" alt="Hair Cutting">
          <h3>Hair Cutting</h3>
          <p>Expert cuts for men and women.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item hair d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/hair-Coloring-roots.jpg" class="img-fluid rounded mb-3" alt="Hair Coloring">
          <h3>Hair Coloring</h3>
          <p>Latest hair coloring techniques with premium dyes.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item hair d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/hair-treatment.jpg" class="img-fluid rounded mb-3" alt="Hair Treatment">
          <h3>Hair Treatment</h3>
          <p>Spa treatment to restore shine and strength.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>

      <!-- FACIAL (4 Cards) -->
      <div class="col-lg-6 service-item facial d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/facial-classic.jpg" class="img-fluid rounded mb-3" alt="Classic Facial">
          <h3>Classic Facial</h3>
          <p>Deep cleansing and glowing treatment.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item facial d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/facial-antiaging.jpg" class="img-fluid rounded mb-3" alt="Anti-Aging Facial">
          <h3>Anti-Aging Facial</h3>
          <p>Reduces fine lines and wrinkles.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item facial d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/facial-whitening.jpg" class="img-fluid rounded mb-3" alt="Whitening Facial">
          <h3>Whitening Facial</h3>
          <p>Brightens your skin naturally.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item facial d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/facial-acne.jpg" class="img-fluid rounded mb-3" alt="Acne Facial">
          <h3>Acne Facial</h3>
          <p>Clears acne and prevents breakouts.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>

      <!-- MASSAGE (4 Cards) -->
      <div class="col-lg-6 service-item massage d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/massage-fullbody.jpg" class="img-fluid rounded mb-3" alt="Full Body Massage">
          <h3>Full Body Massage</h3>
          <p>Relieves stress & improves blood circulation.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item massage d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/massage-head.jpg" class="img-fluid rounded mb-3" alt="Head Massage">
          <h3>Head Massage</h3>
          <p>Relaxing head massage for stress relief.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item massage d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/massage-foot.jpg" class="img-fluid rounded mb-3" alt="Foot Massage">
          <h3>Foot Massage</h3>
          <p>Special care for tired feet.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item massage d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/massage-aroma.jpg" class="img-fluid rounded mb-3" alt="Aromatherapy Massage">
          <h3>Aromatherapy Massage</h3>
          <p>Essential oils for full relaxation.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>

      <!-- MANICURE (4 Cards) -->
      <div class="col-lg-6 service-item manicure d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/manicure-basic.jpg" class="img-fluid rounded mb-3" alt="Basic Manicure">
          <h3>Basic Manicure</h3>
          <p>Simple hand & nail care treatment.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item manicure d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/manicure-deluxe.jpg" class="img-fluid rounded mb-3" alt="Deluxe Manicure">
          <h3>Deluxe Manicure</h3>
          <p>Luxury manicure with spa treatment.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item manicure d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/pedicure-basic.jpg" class="img-fluid rounded mb-3" alt="Basic Pedicure">
          <h3>Basic Pedicure</h3>
          <p>Refreshing pedicure for healthy feet.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>
      <div class="col-lg-6 service-item manicure d-none">
        <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
          <img src="img/pedicure-deluxe.jpg" class="img-fluid rounded mb-3" alt="Deluxe Pedicure">
          <h3>Deluxe Pedicure</h3>
          <p>Relaxing pedicure with massage.</p>
          <a href="appointment.php" class="btn btn-primary rounded-pill px-4">Book Now</a>
        </div>
      </div>

    </div>

    <!-- See More Button -->
    <div class="col-12 text-center mt-4">
      <button id="seeMoreBtn" class="btn btn-primary rounded-pill py-3 px-5">See More</button>
    </div>

  </div>
</div>
<!-- Services End -->


<!-- Script -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    let seeMoreBtn = document.getElementById("seeMoreBtn");
    let hiddenServices = document.querySelectorAll(".service-item.d-none");
    let index = 0;

    seeMoreBtn.addEventListener("click", function () {
      let count = 4; // reveal 4 at a time
      for (let i = 0; i < count && index < hiddenServices.length; i++, index++) {
        hiddenServices[index].classList.remove("d-none");
      }
      if (index >= hiddenServices.length) {
        seeMoreBtn.style.display = "none"; // hide button when all shown
      }
    });

    // Handle category via hash (#hair, #facial etc.)
    if (window.location.hash) {
      let hash = window.location.hash.substring(1);
      document.querySelectorAll(".service-item").forEach(el => el.classList.add("d-none"));
      document.querySelectorAll(".service-item." + hash).forEach(el => el.classList.remove("d-none"));
      seeMoreBtn.style.display = "none"; // hide button when category is filtered
    }
  });
</script>

         <?php include ("footer.php"); ?>