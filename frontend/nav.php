<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Glammer Hub</title>
        <link rel="icon" href="img/logo.png">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=PT+Serif:wght@400;700&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center" style="background-color:black;">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar start -->
        <div class="container-fluid sticky-top px-0" >
            <div class="container-fluid topbar d-none d-lg-block">
                <div class="container px-0">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="d-flex flex-wrap">
                                <a href="https://www.google.com/maps" class="me-4 text-light" target="_blank"><i class="fas fa-map-marker-alt text-primary me-2"></i>Find A Location</a>
                                <a href="tel:+01234567890" class="me-4 text-light" target="_blank"><i class="fas fa-phone-alt text-primary me-2"></i>+01234567890</a>
                                <a href="mailto:Example@gmail.com" class="text-light" target="_blank"><i class="fas fa-envelope text-primary me-2"></i>Example@gmail.com</a>
                            </div>

                        </div>
                        <div class="col-lg-4">
                            <div class="d-flex align-items-center justify-content-end">
                                <a href="https://www.facebook.com" class="me-3 btn-square border rounded-circle nav-fill" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.twitter.com" class="me-3 btn-square border rounded-circle nav-fill" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="https://www.instagram.com" class="me-3 btn-square border rounded-circle nav-fill" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.linkedin.com" class="btn-square border rounded-circle nav-fill" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid bg-light" style= "z-index: 9;">
                <div class="container px-0">
                    <nav class="navbar navbar-light navbar-expand-xl ">
                        <a href="index.php" class="navbar-brand">
                        <img  src="img/logo.png" style="width: 240px; object-fit: cover;margin-right: 200px; height: 60px;" alt="Logo">
                        </a>
                        <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                            <span class="fa fa-bars text-primary"></span>
                        </button>
                        <div class="collapse navbar-collapse bg-light py-3" id="navbarCollapse">
                            <div class="navbar-nav mx-auto border-top">
                                <a href="index.php" class="nav-item nav-link active">Home</a>
                                <a href="about.php" class="nav-item nav-link">About</a>
                                <a href="services.php" class="nav-item nav-link">Services</a>
                                <a href="price.php" class="nav-item nav-link">Price</a>
                                <div class="nav-item dropdown">
                                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                                    <div class="dropdown-menu m-0 bg-secondary rounded-0" >
                                        <a href="team.php" class="dropdown-item">Team</a>
                                        <a href="testimonial.php" class="dropdown-item">Testimonial</a>
                                        <a href="gallery.php" class="dropdown-item">Gallery</a>
                                        <a href="appointment.php" class="dropdown-item">Appointment</a>
                                        <a href="404.php" class="dropdown-item">404 page</a>
                                    </div>
                                </div>
                                <a href="contact.php" class="nav-item nav-link">Contact Us</a>
                            </div>
                            <div class="d-flex align-items-center flex-nowrap pt-xl-0">
                                <button class="btn-search btn btn-primary btn-primary-outline-0 rounded-circle btn-lg-square" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fas fa-search"></i></button>
                                <a href="appointment.php" class="btn btn-primary btn-primary-outline-0 rounded-pill py-3 px-4 ms-4">Book Appointment</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Navbar End -->
