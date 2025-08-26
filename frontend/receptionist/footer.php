<!-- Footer Start -->
<div class="container-fluid bg-dark text-light py-5">
    <div class="container py-4">
        <div class="row g-4">
            
            <!-- Newsletter -->
            <div class="col-md-6 col-lg-3">
                <h5 class="mb-3">Subscribe to Updates</h5>
                <p>Get notified about schedule changes, new appointments, and announcements.</p>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="d-flex">
                    <input name="email" type="email" class="form-control rounded-pill me-2" placeholder="Your email" required>
                    <button type="submit" name="subscribe" class="btn btn-primary rounded-pill px-4">Sign Up</button>
                </form>
                <?php
                // Basic PHP form handler example (extend as needed)
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['subscribe'])) {
                    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
                    if ($email) {
                        // TODO: Save to database or mailing list
                        echo '<div class="mt-2 text-success">Thank you for subscribing!</div>';
                    } else {
                        echo '<div class="mt-2 text-danger">Please enter a valid email.</div>';
                    }
                }
                ?>
            </div>

            <!-- Services -->
            <div class="col-md-6 col-lg-3">
                <h5 class="mb-3">Services</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-angle-right me-2"></i><a href="#appointments" class="text-light text-decoration-none">Appointments</a></li>
                    <li><i class="fas fa-angle-right me-2"></i><a href="#clients" class="text-light text-decoration-none">Clients</a></li>
                    <li><i class="fas fa-angle-right me-2"></i><a href="#staff" class="text-light text-decoration-none">Staff Services</a></li>
                    <li><i class="fas fa-angle-right me-2"></i><a href="#reports" class="text-light text-decoration-none">Reports</a></li>
                </ul>
            </div>

            <!-- Schedule & Address -->
            <div class="col-md-6 col-lg-3">
                <h5 class="mb-3">Working Hours</h5>
                <p class="mb-1">Monday – Friday: <strong>9:00 am – 10:00 pm</strong></p>
                <p class="mb-1">Saturday: <strong>9:00 am – 8:00 pm</strong></p>
                <p class="mb-3">Sunday: <strong>9:00 am – 5:00 pm</strong></p>
                <h5 class="mb-3">Address</h5>
                <p><i class="fas fa-map-marker-alt me-2"></i>123 Receptionist Lane, City, Country</p>
            </div>

            <!-- Contact & Social -->
            <div class="col-md-6 col-lg-3">
                <h5 class="mb-3">Contact</h5>
                <p><i class="fas fa-envelope me-2"></i><a href="mailto:info@receptionistpanel.com" class="text-light text-decoration-none">info@receptionistpanel.com</a></p>
                <p><i class="fas fa-phone me-2"></i>+1 234 567 8900</p>
                <h5 class="mt-4 mb-3">Follow Us</h5>
                <a href="#" class="text-light me-3 fs-5"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-light me-3 fs-5"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-light me-3 fs-5"><i class="fab fa-twitter"></i></a>
                <a
