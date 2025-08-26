<?php 
include("nav.php"); 
include("db.php");

if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO feedback (name, email, phone, subject, message) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Thank you for your feedback!');</script>";
    } else {
        echo "<script>alert('Error: Could not save feedback');</script>";
    }
}
?>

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
<div class="container-fluid bg-breadcrumb py-5" style="background: url('img/contact.jpg') no-repeat center center/cover;">
    <div class="container text-center py-5">
        <h3 class="text-white display-3 mb-4">Feedback</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Feedback</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Feedback Start -->
<div class="container-fluid contact py-5" style="background: var(--bs-primary);">
    <div class="container pt-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="text-center">
                    <h1 class="display-3 text-white mb-4">We Value Your Feedback</h1>
                    <p class="text-white fs-4">Please share your thoughts, suggestions, or concerns below.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-form rounded p-5 bg-white">
                    <h1 class="display-6 mb-4">Submit Your Feedback</h1>
                    
                    <!-- ✅ Feedback Form Start -->
                    <form method="POST" action="">
                        <div class="row gx-4 gy-3">
                            <div class="col-xl-6">
                                <input type="text" name="name" class="form-control border-0 py-3 px-4" placeholder="Your Name" required>
                            </div>
                            <div class="col-xl-6">
                                <input type="email" name="email" class="form-control border-0 py-3 px-4" placeholder="Your Email" required>
                            </div>
                            <div class="col-xl-6">
                                <input type="text" name="phone" class="form-control border-0 py-3 px-4" placeholder="Your Phone" required>
                            </div>
                            <div class="col-xl-6">
                                <input type="text" name="subject" class="form-control border-0 py-3 px-4" placeholder="Subject">
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control border-0 py-3 px-4" rows="4" placeholder="Your Feedback" required></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3 px-5" type="submit" name="submit">Send Feedback</button>
                            </div>
                        </div>
                    </form>
                    <!-- ✅ Feedback Form End -->

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Feedback End -->

<div class="container-fluid pb-5">
    <div class="container py-5">
        <div class="row g-4 align-items-center">
            <div class="col-12">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="d-inline-flex bg-light w-100 border border-primary p-4 rounded">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Address</h4>
                                <p class="mb-0">123 North tower New York, USA</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-inline-flex bg-light w-100 border border-primary p-4 rounded">
                            <i class="fas fa-envelope fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Email Us</h4>
                                <p class="mb-0">info@example.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-inline-flex bg-light w-100 border border-primary p-4 rounded">
                            <i class="fa fa-phone-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Telephone</h4>
                                <p class="mb-0">(+012) 3456 7890 123</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="rounded">
                    <iframe class="rounded-top w-100" 
                    style="height: 450px; margin-bottom: -6px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387191.33750346623!2d-73.97968099999999!3d40.6974881!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1694259649153!5m2!1sen!2sbd" 
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class=" text-center p-4 rounded-bottom bg-primary">
                    <h4 class="text-white fw-bold">Follow Us</h4>
                    <div class="d-flex align-items-center justify-content-center">
                        <a href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle"><i class="fab fa-linkedin-in"></i></a>
                    </div>   
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Feedback End -->

<?php include("footer.php"); ?>
