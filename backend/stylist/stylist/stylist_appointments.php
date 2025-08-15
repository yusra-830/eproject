<?php
session_start();
$conn = new mysqli("localhost", "root", "", "ghub");

// For demo, set stylist ID manually (in real app, get from logged-in session)
$stylist_id = 3; // example stylist staff_id

// Update appointment if form submitted
if (isset($_POST['update'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];

    $sql = "UPDATE appointments 
            SET status='$status', notes='$notes' 
            WHERE id='$appointment_id' AND staff_id='$stylist_id'";

    if ($conn->query($sql)) {
        $message = "Appointment updated successfully.";
    } else {
        $message = "Error updating appointment: " . $conn->error;
    }
}

// Fetch appointments assigned to this stylist
$appointments = $conn->query("
    SELECT a.id, c.name AS client_name, s.service_name, a.appointment_datetime, a.status, a.notes
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    JOIN services s ON a.service_id = s.id
    WHERE a.staff_id = '$stylist_id'
    ORDER BY a.appointment_datetime DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">My Appointments</h3>

    <?php if (isset($message)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($appointments->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                <?php while($app = $appointments->fetch_assoc()): ?>
                    <tr>
                        <form method="POST" class="update-form">
                            <td><?= htmlspecialchars($app['client_name']) ?></td>
                            <td><?= htmlspecialchars($app['service_name']) ?></td>
                            <td><?= date("Y-m-d H:i", strtotime($app['appointment_datetime'])) ?></td>
                            <td>
                                <select name="status" class="form-select form-select-sm" required>
                                    <option value="Scheduled" <?= $app['status'] == 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                    <option value="Completed" <?= $app['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="Cancelled" <?= $app['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </td>
                            <td>
                                <textarea name="notes" class="form-control form-control-sm" rows="2"><?= htmlspecialchars($app['notes']) ?></textarea>
                            </td>
                            <td>
                                <input type="hidden" name="appointment_id" value="<?= $app['id'] ?>" />
                                <button type="submit" name="update" class="btn btn-primary btn-sm">Save</button>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No appointments assigned to you.</div>
    <?php endif; ?>
</div>
</body>
</html>
