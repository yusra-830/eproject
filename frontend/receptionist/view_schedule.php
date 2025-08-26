<?php
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$stylists = $conn->query("SELECT staff_id, name FROM staff WHERE role_id = 3");
$schedule = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staff_id = $_POST['staff_id'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("SELECT appointment_datetime, status FROM appointments WHERE staff_id = ? AND DATE(appointment_datetime) = ?");
    $stmt->bind_param("is", $staff_id, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $schedule[] = $row;
    }
}
?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <br>
<div class="container mt-5">
    <h2>View Stylist Schedule</h2>
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-5">
            <label>Stylist</label>
            <select name="staff_id" class="form-select" required>
                <option value="">Select Stylist</option>
                <?php while ($row = $stylists->fetch_assoc()): ?>
                    <option value="<?= $row['staff_id'] ?>"><?= $row['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-5">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-info mt-4">View</button>
        </div>
    </form>

    <?php if (!empty($schedule)): ?>
        <h4>Schedule for <?= htmlspecialchars($date) ?></h4>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>Time</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($schedule as $row): ?>
                    <tr>
                        <td><?= date('h:i A', strtotime($row['appointment_datetime'])) ?></td>
                        <td><?= $row['status'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <div class="alert alert-warning">No appointments found for selected date.</div>
    <?php endif; ?>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<?php include ("footer.php"); ?>
</body>
</html>
