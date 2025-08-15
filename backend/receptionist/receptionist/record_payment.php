<?php
$conn = new mysqli("localhost", "root", "", "ghub");
$message = "";

// Add or update payment
if (isset($_POST['submit_payment'])) {
    $appointment_id = $_POST['appointment_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];

    // Check if payment exists for appointment
    $check = $conn->query("SELECT id FROM payment WHERE appointment_id='$appointment_id'");
    if ($check->num_rows > 0) {
        // Update existing payment
        $sql = "UPDATE payment SET amount='$amount', payment_method='$payment_method', payment_status='$payment_status', created_at=NOW() WHERE appointment_id='$appointment_id'";
    } else {
        // Insert new payment
        $sql = "INSERT INTO payment (appointment_id, amount, payment_method, payment_status) VALUES ('$appointment_id', '$amount', '$payment_method', '$payment_status')";
    }

    if ($conn->query($sql)) {
        $message = "Payment recorded successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Fetch completed appointments for payment selection
$appointments = $conn->query("
    SELECT a.id, c.name AS client_name, s.service_name, a.appointment_datetime 
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    JOIN services s ON a.service_id = s.id
    WHERE a.status = 'Completed'
    ORDER BY a.appointment_datetime DESC
");

// Fetch existing payments with appointment info
$payments = $conn->query("
    SELECT p.id, p.amount, p.payment_method, p.payment_status, p.created_at,
           c.name AS client_name, s.service_name, a.appointment_datetime
    FROM payment p
    JOIN appointments a ON p.appointment_id = a.id
    JOIN clients c ON a.client_id = c.id
    JOIN services s ON a.service_id = s.id
    ORDER BY p.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Record Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Record / Update Payment</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" id="paymentForm" class="mb-5">
        <div class="mb-3">
            <label class="form-label">Select Completed Appointment</label>
            <select name="appointment_id" class="form-select" required>
                <option value="">-- Select Appointment --</option>
                <?php while($row = $appointments->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>">
                        <?= htmlspecialchars($row['client_name']) ?> - <?= htmlspecialchars($row['service_name']) ?> - <?= date('Y-m-d H:i', strtotime($row['appointment_datetime'])) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number" step="0.01" name="amount" class="form-control" required />
        </div>

        <div class="mb-3">
            <label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select" required>
                <option value="">-- Select Method --</option>
                <option value="Cash">Cash</option>
                <option value="Card">Card</option>
                <option value="Online">Online</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Payment Status</label>
            <select name="payment_status" class="form-select" required>
                <option value="Pending">Pending</option>
                <option value="Paid">Paid</option>
                <option value="Failed">Failed</option>
            </select>
        </div>

        <button type="submit" name="submit_payment" class="btn btn-primary">Record Payment</button>
    </form>

    <h4>Existing Payments</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Client</th><th>Service</th><th>Appointment Date</th><th>Amount</th><th>Method</th><th>Status</th><th>Recorded At</th>
            </tr>
        </thead>
        <tbody>
            <?php while($pay = $payments->fetch_assoc()): ?>
                <tr>
                    <td><?= $pay['id'] ?></td>
                    <td><?= htmlspecialchars($pay['client_name']) ?></td>
                    <td><?= htmlspecialchars($pay['service_name']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($pay['appointment_datetime'])) ?></td>
                    <td><?= number_format($pay['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($pay['payment_method']) ?></td>
                    <td><?= htmlspecialchars($pay['payment_status']) ?></td>
                    <td><?= $pay['created_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function(){
    $('#paymentForm').on('submit', function(){
        if ($('select[name=appointment_id]').val() === '') {
            alert('Please select an appointment');
            return false;
        }
        if ($('input[name=amount]').val() === '' || parseFloat($('input[name=amount]').val()) <= 0) {
            alert('Please enter a valid amount');
            return false;
        }
        if ($('select[name=payment_method]').val() === '') {
            alert('Please select a payment method');
            return false;
        }
        if ($('select[name=payment_status]').val() === '') {
            alert('Please select payment status');
            return false;
        }
    });
});
</script>

</body>
</html>
