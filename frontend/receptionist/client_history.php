<?php
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$client_id = intval($_GET['client_id'] ?? 0);
if (!$client_id) die("Client not found.");

$client = $conn->query("SELECT name FROM clients WHERE client_id = $client_id")->fetch_assoc();
$appointments = $conn->query("
  SELECT a.appointment_datetime, s.service_name, st.name AS stylist, a.status
  FROM appointments a
  JOIN services s ON a.service_id = s.service_id
  LEFT JOIN staff st ON a.staff_id = st.staff_id
  WHERE a.client_id = $client_id
  ORDER BY a.appointment_datetime DESC
");
?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($client['name']) ?>'s Appointment History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
  <h2>Appointment History: <?= htmlspecialchars($client['name']) ?></h2>
  <a href="clients.php" class="btn btn-secondary mb-3">← Back to Clients</a>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr><th>Date & Time</th><th>Service</th><th>Stylist</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php while ($r = $appointments->fetch_assoc()): ?>
        <tr>
          <td><?= date("d M Y, h:i A", strtotime($r['appointment_datetime'])) ?></td>
          <td><?= htmlspecialchars($r['service_name']) ?></td>
          <td><?= htmlspecialchars($r['stylist'] ?? 'Unassigned') ?></td>
          <td><span class="badge bg-secondary"><?= htmlspecialchars($r['status']) ?></span></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include ("footer.php"); ?>
</body>
</html>