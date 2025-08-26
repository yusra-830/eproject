<?php
// Database Connection
$host = "localhost";
$user = "root";
$password = "";
$database = "glammerhub";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Status Update (AJAX)
if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
    $stmt->bind_param("si", $_POST['new_status'], $_POST['appointment_id']);
    $stmt->execute();
    echo 'success';
    exit;
}

// Handle Appointment Deletion
if (isset($_POST['action']) && $_POST['action'] === 'cancel') {
    $stmt = $conn->prepare("UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?");
    $stmt->bind_param("i", $_POST['appointment_id']);
    $stmt->execute();
    header("Location: appointments.php");
    exit;
}

// Filters
$where = [];
if (!empty($_GET['date'])) {
    $where[] = "DATE(appointment_datetime) = '" . $conn->real_escape_string($_GET['date']) . "'";
}
if (!empty($_GET['status'])) {
    $where[] = "status = '" . $conn->real_escape_string($_GET['status']) . "'";
}
if (!empty($_GET['stylist'])) {
    $where[] = "staff_id = " . intval($_GET['stylist']);
}
if (!empty($_GET['search'])) {
    $s = $conn->real_escape_string($_GET['search']);
    $where[] = "(c.name LIKE '%{$s}%' OR c.phone LIKE '%{$s}%')";
}

$sql = "
  SELECT a.appointment_id, a.appointment_datetime, c.name AS client, c.phone, s.service_name, st.name AS stylist, a.status
  FROM appointments a
  JOIN clients c ON a.client_id = c.client_id
  JOIN services s ON a.service_id = s.service_id
  LEFT JOIN staff st ON a.staff_id = st.staff_id
";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY a.appointment_datetime DESC";

$appointments = $conn->query($sql);
$stylists = $conn->query("SELECT staff_id, name FROM staff WHERE role_id = 3 ORDER BY name ASC");
?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
  <h2>Manage Appointments</h2>
  <a href="dashboard.php" class="btn btn-secondary mb-3">← Dashboard</a>
  <a href="create_appointment.php" class="btn btn-primary mb-3 ms-2">Add New Appointment</a>

  <!-- Filters & Search -->
  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
      <label>Date</label>
      <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label>Status</label>
      <select name="status" class="form-select">
        <option value="">All</option>
        <?php foreach (['Scheduled','Completed','Cancelled'] as $st): ?>
          <option value="<?= $st ?>" <?= (isset($_GET['status']) && $_GET['status']===$st) ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label>Stylist</label>
      <select name="stylist" class="form-select">
        <option value="">All</option>
        <?php while ($stylist=$stylists->fetch_assoc()): ?>
          <option value="<?= $stylist['staff_id'] ?>" <?= (isset($_GET['stylist']) && $_GET['stylist']==$stylist['staff_id']) ? 'selected' : '' ?>><?= htmlspecialchars($stylist['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label>Search Client/Phone</label>
      <input type="text" name="search" class="form-control" placeholder="Name or Phone" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    </div>
    <div class="col-12 text-end">
      <button class="btn btn-primary">Filter</button>
      <a href="appointments.php" class="btn btn-secondary">Reset</a>
    </div>
  </form>

  <!-- Appointments Table -->
  <div class="table-responsive mb-4">
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>Date & Time</th><th>Client</th><th>Phone</th>
          <th>Service</th><th>Stylist</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($ap = $appointments->fetch_assoc()): ?>
        <tr>
          <td><?= date("d M Y, h:i A", strtotime($ap['appointment_datetime'])) ?></td>
          <td><?= htmlspecialchars($ap['client']) ?></td>
          <td><?= htmlspecialchars($ap['phone']) ?></td>
          <td><?= htmlspecialchars($ap['service_name']) ?></td>
          <td><?= htmlspecialchars($ap['stylist'] ?? 'Unassigned') ?></td>
          <td>
            <select class="form-select form-select-sm status-select" data-id="<?= $ap['appointment_id'] ?>">
              <?php foreach (['Scheduled','Completed','Cancelled'] as $st): ?>
                <option value="<?= $st ?>" <?= $ap['status']===$st ? 'selected' : '' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </td>
          <td>
            <a href="edit_appointment.php?id=<?= $ap['appointment_id'] ?>" class="btn btn-sm btn-outline-info">Edit</a>
            <?php if ($ap['status'] !== 'Cancelled'): ?>
              <form method="POST" class="d-inline-block" onsubmit="return confirm('Cancel this appointment?')">
                <input type="hidden" name="action" value="cancel">
                <input type="hidden" name="appointment_id" value="<?= $ap['appointment_id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Cancel</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.status-select').forEach(sel => {
  sel.addEventListener('change', () => {
    if (confirm('Update status to ' + sel.value + '?')) {
      fetch('appointments.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update_status&appointment_id=${sel.dataset.id}&new_status=${sel.value}`
      }).then(r => r.text()).then(res => {
        if (res === 'success') {
          alert('Status updated');
        }
      });
    }
  });
});
</script>
<br>
<br>
<br>
<?php include ("footer.php"); ?>
</body>
</html>
