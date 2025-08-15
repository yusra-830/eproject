<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Delete payment
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM payment WHERE payment_id=$id");
    echo "<div class='alert alert-success'>Payment deleted successfully!</div>";
}

// Fetch all payments
$result = mysqli_query($conn, "
    SELECT p.*, a.appointment_id 
    FROM payment p 
    JOIN appointments a ON p.appointment_id = a.appointment_id
    ORDER BY p.created_at DESC
");
?>

<div class="container mt-4">
    <h2>All Payments</h2>
    <a href="payment.php" class="btn btn-primary mb-3">Add Payment</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Appointment ID</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['payment_id']; ?></td>
                <td><?php echo $row['appointment_id']; ?></td>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['payment_method']; ?></td>
                <td><?php echo $row['payment_status']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="payment-edit.php?id=<?php echo $row['payment_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="payment-view.php?delete=<?php echo $row['payment_id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this payment?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
