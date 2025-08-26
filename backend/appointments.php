<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Fetch clients, staff, and services for dropdowns
$clients = mysqli_query($conn, "SELECT client_id, name FROM clients");
$staff   = mysqli_query($conn, "SELECT staff_id, name FROM staff");
$services = mysqli_query($conn, "SELECT service_id, service_name FROM services");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_id = $_POST['client_id'];
    $staff_id = $_POST['staff_id'];
    $service_id = $_POST['service_id'];
    $appointment_datetime = $_POST['appointment_datetime'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO appointments (client_id, staff_id, service_id, appointment_datetime, status, notes)
            VALUES ('$client_id', '$staff_id', '$service_id', '$appointment_datetime', '$status', '$notes')";

    if (mysqli_query($conn, $sql)) {
        $message = "Appointment added successfully.";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="container mt-4">
    <h2>Add Appointment</h2>
    <?php if ($message) { echo "<div class='alert alert-info'>$message</div>"; } ?>

    <form method="POST">
        <div class="mb-3">
            <label>Client</label>
            <select name="client_id" class="form-control" required>
                <option value="">Select Client</option>
                <?php while ($row = mysqli_fetch_assoc($clients)) { ?>
                    <option value="<?= $row['client_id'] ?>"><?= $row['name'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Staff</label>
            <select name="staff_id" class="form-control">
                <option value="">Select Staff</option>
                <?php while ($row = mysqli_fetch_assoc($staff)) { ?>
                    <option value="<?= $row['staff_id'] ?>"><?= $row['name'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Service</label>
            <select name="service_id" class="form-control" required>
                <option value="">Select Service</option>
                <?php while ($row = mysqli_fetch_assoc($services)) { ?>
                    <option value="<?= $row['service_id'] ?>"><?= $row['service_name'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Appointment Date & Time</label>
            <input type="datetime-local" name="appointment_datetime" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Scheduled">Scheduled</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Notes</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Appointment</button>
        <a href="appointments-view.php" class="btn btn-success">View All Appointments</a>
    </form>
</div>

<?php include("footer.php"); ?>
