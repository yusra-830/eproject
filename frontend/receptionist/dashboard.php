<?php
// DB connection
$host = "localhost";
$user = "root";
$password = "";
$database = "glammerhub";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Appointments today
$today = date('Y-m-d');
$appointments_today = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE DATE(appointment_datetime) = '$today'")->fetch_assoc()['total'];

// Total clients
$total_clients = $conn->query("SELECT COUNT(*) as total FROM clients")->fetch_assoc()['total'];

// New clients this week
$new_clients_week = $conn->query("SELECT COUNT(*) as total FROM clients WHERE created_at >= CURDATE() - INTERVAL 7 DAY")->fetch_assoc()['total'];

// Stylists available today
$day = date('l');
$available_stylists = $conn->query("SELECT COUNT(DISTINCT staff_id) as total FROM schedules WHERE work_day = '$day'")->fetch_assoc()['total'];

// Upcoming appointments (this week)
$appointments = $conn->query("
    SELECT a.appointment_datetime, c.name AS client, s.service_name, st.name AS stylist, a.status 
    FROM appointments a 
    JOIN clients c ON a.client_id = c.client_id
    JOIN services s ON a.service_id = s.service_id
    LEFT JOIN staff st ON a.staff_id = st.staff_id
    WHERE DATE(a.appointment_datetime) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY a.appointment_datetime ASC
    LIMIT 5
");

// New clients
$new_clients = $conn->query("
    SELECT name, email, phone, created_at 
    FROM clients 
    WHERE created_at >= CURDATE() - INTERVAL 7 DAY 
    ORDER BY created_at DESC 
    LIMIT 5
");
?>
<?php include ("nav.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receptionist Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Receptionist Dashboard</h2>
    <strong><?php echo date("l, F j, Y"); ?></strong>
  </div>

  <!-- Summary Cards -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card text-white bg-primary  mb-3">
        <div class="card-body">
          <h5 class="card-title">Appointments Today</h5>
          <p class="card-text fs-4"><?php echo $appointments_today; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Clients</h5>
          <p class="card-text fs-4"><?php echo $total_clients; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning mb-3">
        <div class="card-body">
          <h5 class="card-title">New Clients (7d)</h5>
          <p class="card-text fs-4"><?php echo $new_clients_week; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-info mb-3">
        <div class="card-body">
          <h5 class="card-title">Stylists Today</h5>
          <p class="card-text fs-4"><?php echo $available_stylists; ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Links -->
  <div class="mb-4">
    <h4>Quick Actions</h4>
    <a href="create_appointment.php" class="btn btn-outline-primary me-2">➕ Create Appointment</a>
    <a href="add_client.php" class="btn btn-outline-success me-2">👤 Add New Client</a>
    <a href="view_schedule.php" class="btn btn-outline-info">📅 View Schedule</a>
  </div>

  <!-- Upcoming Appointments -->
  <div class="mb-4">
    <h4>Upcoming Appointments (Next 7 Days)</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-light">
        <tr>
          <th>Date & Time</th>
          <th>Client</th>
          <th>Service</th>
          <th>Stylist</th>
          <th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $appointments->fetch_assoc()): ?>
          <tr>
            <td><?php echo date("d M Y, h:i A", strtotime($row['appointment_datetime'])); ?></td>
            <td><?php echo htmlspecialchars($row['client']); ?></td>
            <td><?php echo htmlspecialchars($row['service_name']); ?></td>
            <td><?php echo $row['stylist'] ?? 'Unassigned'; ?></td>
            <td><span class="badge bg-secondary"><?php echo $row['status']; ?></span></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- New Clients -->
  <div>
    <h4>New Client Registrations</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-light">
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Registered On</th>
        </tr>
        </thead>
        <tbody>
        <?php while($client = $new_clients->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($client['name']); ?></td>
            <td><?php echo htmlspecialchars($client['email']); ?></td>
            <td><?php echo htmlspecialchars($client['phone']); ?></td>
            <td><?php echo date("d M Y", strtotime($client['created_at'])); ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<br>






<br>
<br>
<?php include ("footer.php"); ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
