<?php include ("nav.php"); ?>
<?php include ("db.php"); // yahan apni db connection file include karo ?>

<?php
$message = "";

// Form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_id   = intval($_POST['client_id']);
    $staff_id    = intval($_POST['staff_id']);
    $service_id  = intval($_POST['service_id']);
    $datetime    = mysqli_real_escape_string($conn, $_POST['appointment_datetime']);
    $notes       = mysqli_real_escape_string($conn, $_POST['notes']);
    $first_name  = mysqli_real_escape_string($conn, $_POST['first_name']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);

    // Pehle client insert/update karna hoga agar clients ki table alag hai
    // Agar already hai to direct appointment insert karo
    $sql = "INSERT INTO appointments (client_id, staff_id, service_id, appointment_datetime, notes) 
            VALUES ('$client_id', '$staff_id', '$service_id', '$datetime', '$notes')";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Appointment booked successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!-- Modal Search Start -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   ...
</div>
<!-- Modal Search End -->

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb py-5" style="background: url('img/testimonial.jpg') no-repeat center center/cover;">
    <div class="container text-center py-5">
        <h3 class="text-white display-3 mb-4">Appointment</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Appointment</li>
        </ol>    
    </div>
</div>
<!-- Header End -->


<!-- Appointment Start -->
             <div class="container-fluid appointment py-5" style="background: var(--bs-primary);">
    <div class="container py-5">
        <?php echo $message; ?> <!-- Yahan success/error message show hoga -->
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="appointment-form p-5">
                    <p class="fs-4 text-uppercase text-primary">Get In Touch</p>
                    <h1 class="display-4 mb-4 text-white">Book Your Appointment</h1>

                    <!-- Form action same page par rakha -->
                    <form method="POST" action="">
                        <div class="row gy-3 gx-4">

                            <div class="col-lg-6">
                                <input type="text" class="form-control py-3 border-white" placeholder="First Name" name="first_name" required>
                            </div>
                            <div class="col-lg-6">
                                <input type="email" class="form-control py-3 border-white" placeholder="Email" name="email" required>
                            </div>
                            
                            <div class="col-lg-6">
                                <select class="form-select py-3 border-white" name="staff_id" required>
                                    <option value="">Select Staff</option>
                                    <option value="1">Hania Malik</option>
                                    <option value="2">Nadia Zafar</option>
                                    <option value="3">Zainab Noor</option>
                                    <option value="4">Muneeba Shah</option>
                                    <option value="5">Bisma Hussain</option>
                                </select>
                            </div>

                            <div class="col-lg-6">
                                <select class="form-select py-3 border-white" name="service_id" required>
                                    <option value="">Select Service</option>
                                    <option value="1">Haircut</option>
                                    <option value="2">Facial</option>
                                    <option value="3">Manicure</option>
                                </select>
                            </div>
                            <div class="col-lg-6">
                              <select class="form-select py-3 border-white" name="service_id" required>
                                <option value="">Select Service</option>

                                 <!-- Hair Services -->
                               <optgroup label="Hair Services">
                                    <option value="1">Haircut - Ladies</option>
                                    <option value="2">Haircut - Girls</option>
                                    <option value="3">Hair Coloring - Full</option>
                                    <option value="4">Hair Coloring - Streaks</option>
                                    <option value="5">Hair Rebonding</option>
                                    <option value="6">Keratin Treatment</option>
                                    <option value="7">Step Cutting</option>
                                    <option value="8">Blow-dry Hair Styling</option>
                               </optgroup>

                                 <!-- Manicure & Pedicure -->
        <optgroup label="Manicure & Pedicure">
            <option value="9">Basic Manicure</option>
            <option value="10">Basic Pedicure</option>
            <option value="11">Luxury Manicure</option>
            <option value="12">Luxury Pedicure</option>
            <option value="13">Gel Nail Polish</option>
            <option value="14">French Manicure</option>
            <option value="15">Full Body Wax</option>
            <option value="16">Arms Wax</option>
            <option value="17">Legs Wax</option>
            <option value="18">Face Wax</option>
        </optgroup>

        <!-- Facial Services -->
        <optgroup label="Facial Services">
            <option value="19">Basic Facial</option>
            <option value="20">Whitening Facial</option>
            <option value="21">Anti-Aging Facial</option>
            <option value="22">Gold Facial</option>
            <option value="23">Hydrating Facial</option>
        </optgroup>
    </select>
</div>

                            <div class="col-lg-6">
                                <input type="datetime-local" class="form-control py-3 border-white" name="appointment_datetime" required>
                            </div>

                            <div class="col-lg-12">
                                <textarea class="form-control border-white" name="notes" cols="30" rows="5" placeholder="Write Comments"></textarea>
                            </div>

                            <!-- Hidden client id -->
                            <input type="hidden" name="client_id" value="1">

                            <div class="col-lg-12">
                                <button type="submit" class="btn btn-primary w-100 py-3 px-5">SUBMIT NOW</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Opening Hours -->
            <div class="col-lg-6">
                <div class="appointment-time p-5">
                    <h1 class="display-5 mb-4">Opening Hours</h1>
                    <div class="d-flex justify-content-between fs-5 text-white"><p>Saturday:</p><p>09:00 am – 10:00 pm</p></div>
                    <div class="d-flex justify-content-between fs-5 text-white"><p>Sunday:</p><p>09:00 am – 10:00 pm</p></div>
                    <div class="d-flex justify-content-between fs-5 text-white"><p>Monday:</p><p>09:00 am – 10:00 pm</p></div>
                    <div class="d-flex justify-content-between fs-5 text-white"><p>Tuesday:</p><p>09:00 am – 10:00 pm</p></div>
                    <div class="d-flex justify-content-between fs-5 text-white"><p>Wednesday:</p><p>09:00 am – 08:00 pm</p></div>
                    <div class="d-flex justify-content-between fs-5 text-white mb-4"><p>Thursday:</p><p>09:00 am – 05:00 pm</p></div>
                    <div class="d-flex justify-content-between fs-5 text-white mb-4"><p>Friday:</p><p>CLOSED</p></div>
                    <p class="text-dark">Check out seasonal discounts for best offers.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Appointment End -->

<?php include ("footer.php"); ?>
