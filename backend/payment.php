<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Fetch appointments for dropdown
$appointments = mysqli_query($conn, "SELECT appointment_id FROM appointments");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = intval($_POST['appointment_id']);
    $amount = floatval($_POST['amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $payment_status = mysqli_real_escape_string($conn, $_POST['payment_status']);

    $sql = "INSERT INTO payment (appointment_id, amount, payment_method, payment_status)
            VALUES ('$appointment_id', '$amount', '$payment_method', '$payment_status')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Payment added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Add Payment</h2>
    <?php echo $message; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Appointment ID:</label>
            <select name="appointment_id" class="form-control" required>
                <option value="">Select Appointment</option>
                <?php while ($row = mysqli_fetch_assoc($appointments)) { ?>
                    <option value="<?php echo $row['appointment_id']; ?>">
                        <?php echo $row['appointment_id']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Amount:</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Payment Method:</label>
            <input type="text" name="payment_method" class="form-control">
        </div>
        <div class="mb-3">
            <label>Payment Status:</label>
            <select name="payment_status" class="form-control">
                <option value="Pending">Pending</option>
                <option value="Paid">Paid</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Payment</button>
        <a href="payment-view.php" class="btn btn-success">View Payments</a>
    </form>
</div>

<?php include("footer.php"); ?>
