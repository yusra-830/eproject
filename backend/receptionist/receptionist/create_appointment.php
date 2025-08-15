<?php
$conn = new mysqli("localhost", "root", "", "ghub");

if (isset($_POST['submit'])) {
    $client_id = $_POST['client_id'];
    $staff_id = $_POST['staff_id'];
    $service_id = $_POST['service_id'];
    $appointment_datetime = $_POST['appointment_datetime'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO appointments (client_id, staff_id, service_id, appointment_datetime, notes)
            VALUES ('$client_id', '$staff_id', '$service_id', '$appointment_datetime', '$notes')";

    if ($conn->query($sql)) {
        $message = "Appointment created successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Dropdown Data
$clients = $conn->query("SELECT id, name FROM clients");
$staff = $conn->query("SELECT id, name FROM staff");
$services = $conn->query("SELECT id, service_name FROM services");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Appointment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Create Appointment</h3>

    <?php if (isset($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" id="appointmentForm">
    <div class="mb-3">
    <label class="form-label">Client</label>
    <input type="text" class="form-control" name="client_name" required>
    </div>


        <div class="mb-3">
            <label class="form-label">Staff</label>
            <select class="form-select" name="staff_id" required>
                <option value="">-- Select Staff --</option>
                <?php while ($row = $staff->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Service</label>
            <select class="form-select" name="service_id" required>
                <option value="">-- Select Service --</option>
                <?php while ($row = $services->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['service_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Appointment Date & Time</label>
            <input type="datetime-local" class="form-control" name="appointment_datetime" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="3"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Create Appointment</button>
    </form>
</div>

<script>
    $(document).ready(function () {
        $('#appointmentForm').on('submit', function () {
            // Simple front-end validation (optional)
            if ($('select[name=client_id]').val() === '') {
                alert('Please select a client.');
                return false;
            }
            if ($('select[name=staff_id]').val() === '') {
                alert('Please select a staff member.');
                return false;
            }
            if ($('select[name=service_id]').val() === '') {
                alert('Please select a service.');
                return false;
            }
            if ($('input[name=appointment_datetime]').val() === '') {
                alert('Please select a date and time.');
                return false;
            }
        });
    });
</script>
</body>
</html>
