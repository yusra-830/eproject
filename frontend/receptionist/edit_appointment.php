<?php
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get appointment ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid appointment ID.");
}
$appointment_id = (int)$_GET['id'];

// Fetch dropdown data
$clients = $conn->query("SELECT client_id, name FROM clients");
$services = $conn->query("SELECT service_id, service_name FROM services");
$stylists = $conn->query("SELECT staff_id, name FROM staff WHERE role_id = 3");

// Fetch existing appointment data
$appointment = $conn->query("SELECT * FROM appointments WHERE appointment_id = $appointment_id")->fetch_assoc();
if (!$appointment) die("Appointment not found.");

$success = $error = '';

// Update logic
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $client_id = $_POST['client_id'];
    $service_id = $_POST['service_id'];
    $staff_id = $_POST['staff_id'];
    $datetime = $_POST['datetime'];
    $notes = $_POST['notes'];
    $status = $_POST['status'];

    if ($client_id && $service_id && $datetime && $status) {
        $stmt = $conn->prepare("UPDATE appointments SET client_id=?, service_id=?, staff_id=?, appointment_datetime=?, notes=?, status=? WHERE appointment_id=?");
        $stmt->bind_param("iiisssi", $client_id, $service_id, $staff_id, $datetime, $notes, $status, $appointment_id);
        if ($stmt->execute()) {
            $success = "Appointment updated successfully.";
            // Refresh appointment data
            $appointment = $conn->query("SELECT * FROM appointments WHERE appointment_id = $appointment_id")->fetch_assoc();
        } else {
            $error = "Failed to update appointment.";
        }
        $stmt->close();
    } else {
        $error = "All required fields must be filled.";
    }
}

?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Appointment</h2>
    <a href="manage_appointments.php" class="btn btn-secondary mb-3">← Back to Appointments</a>
    
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label>Client *</label>
            <select name="client_id" class="form-select" required>
                <option value="">Select Client</option>
                <?php while ($c = $clients->fetch_assoc()): ?>
                    <option value="<?= $c['client_id'] ?>" <?= ($c['client_id'] == $appointment['client_id']) ? 'selected' : '' ?>>
                        <?= $c['name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label>Service *</label>
            <select name="service_id" class="form-select" required>
                <option value="">Select Service</option>
                <?php while ($s = $services->fetch_assoc()): ?>
                    <option value="<?= $s['service_id'] ?>" <?= ($s['service_id'] == $appointment['service_id']) ? 'selected' : '' ?>>
                        <?= $s['service_name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label>Stylist</label>
            <select name="staff_id" class="form-select">
                <option value="">Unassigned</option>
                <?php while ($st = $stylists->fetch_assoc()): ?>
                    <option value="<?= $st['staff_id'] ?>" <?= ($st['staff_id'] == $appointment['staff_id']) ? 'selected' : '' ?>>
                        <?= $st['name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label>Date & Time *</label>
            <input type="datetime-local" name="datetime" value="<?= date('Y-m-d\TH:i', strtotime($appointment['appointment_datetime'])) ?>" class="form-control" required>
        </div>

        <div class="col-12">
            <label>Notes</label>
            <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($appointment['notes']) ?></textarea>
        </div>

        <div class="col-md-6">
            <label>Status *</label>
            <select name="status" class="form-select" required>
                <option value="Scheduled" <?= $appointment['status'] == 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                <option value="Completed" <?= $appointment['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                <option value="Cancelled" <?= $appointment['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>

        <div class="col-12">
            <button class="btn btn-primary">Update Appointment</button>
        </div>
    </form>
</div>
<?php include ("footer.php"); ?>
</body>
</html>
