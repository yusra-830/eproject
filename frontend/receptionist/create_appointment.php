<?php
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Queries
$services = $conn->query("SELECT service_id, service_name FROM services");
$stylists = $conn->query("SELECT staff_id, name FROM staff WHERE role_id = 3");

$success = $error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_name = trim($_POST['client_name']);
    $service_id = $_POST['service_id'];
    $staff_id = $_POST['staff_id'] ?: null; // if empty, make it NULL
    $datetime = $_POST['datetime'];
    $notes = $_POST['notes'];

    // Find client_id from client_name
    $client_lookup = $conn->prepare("SELECT client_id FROM clients WHERE name = ?");
    $client_lookup->bind_param("s", $client_name);
    $client_lookup->execute();
    $client_result = $client_lookup->get_result();

    if ($client_result->num_rows > 0) {
        $client_row = $client_result->fetch_assoc();
        $client_id = $client_row['client_id'];

        if ($service_id && $datetime) {
            $stmt = $conn->prepare("INSERT INTO appointments (client_id, service_id, staff_id, appointment_datetime, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiss", $client_id, $service_id, $staff_id, $datetime, $notes);
            $stmt->execute();
            $success = "Appointment created successfully.";
        } else {
            $error = "Please fill in all required fields.";
        }
    } else {
        $error = "Client not found. Please make sure the name is correct.";
    }
}
?>
<?php include("nav.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Create Appointment</h2>
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label>Client</label>
            <input type="text" name="client_name" class="form-control" required placeholder="Enter Client Name">
        </div>

        <div class="col-md-6">
            <label>Service</label>
            <select name="service_id" class="form-select" required>
                <option value="">Select Service</option>
                <?php while ($row = $services->fetch_assoc()): ?>
                    <option value="<?= $row['service_id'] ?>"><?= $row['service_name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label>Stylist (optional)</label>
            <select name="staff_id" class="form-select">
                <option value="">Unassigned</option>
                <?php while ($row = $stylists->fetch_assoc()): ?>
                    <option value="<?= $row['staff_id'] ?>"><?= $row['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label>Date & Time</label>
            <input type="datetime-local" name="datetime" class="form-control" required>
        </div>

        <div class="col-12">
            <label>Notes</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

        <div class="col-12">
            <button class="btn btn-primary">Create Appointment</button>
        </div>
    </form>
</div>
<br>
<br>
<br>
<br>
<?php include("footer.php"); ?>
</body>
</html>
