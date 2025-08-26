<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle client update (from edit form submission)
if (isset($_POST['update_client'])) {
    $stmt = $conn->prepare("
        UPDATE clients SET name = ?, email = ?, phone = ?, notes = ? WHERE client_id = ?
    ");
    $stmt->bind_param(
        "ssssi",
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['notes'],
        $_POST['client_id']
    );
    $stmt->execute();
    $stmt->close();
}

// Fetch clients
$clients = $conn->query("SELECT client_id, name, email, phone, created_at FROM clients ORDER BY name");
?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Client Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
  <h2>Client Management</h2>
  <br>
  <a href="dashboard.php" class="btn btn-secondary mb-3">← Dashboard</a>
  <a href="add_client.php" class="btn btn-success mb-3 ms-2">Add New Client</a>

  <div class="table-responsive mb-4">
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>Name</th><th>Email</th><th>Phone</th><th>Joined On</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($c = $clients->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($c['name']) ?></td>
          <td><?= htmlspecialchars($c['email']) ?></td>
          <td><?= htmlspecialchars($c['phone']) ?></td>
          <td><?= date("d M Y", strtotime($c['created_at'])) ?></td>
          <td>
            <button
              class="btn btn-sm btn-outline-primary edit-btn"
              data-id="<?= $c['client_id'] ?>"
              data-name="<?= htmlspecialchars($c['name'], ENT_QUOTES) ?>"
              data-email="<?= htmlspecialchars($c['email'], ENT_QUOTES) ?>"
              data-phone="<?= htmlspecialchars($c['phone'], ENT_QUOTES) ?>"
            >
              Edit
            </button>
            <a href="client_history.php?client_id=<?= $c['client_id'] ?>" class="btn btn-sm btn-info">
              History
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Edit Client Modal -->
<div class="modal fade" id="editClientModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Client</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="client_id" id="clientId">
        <div class="mb-3">
          <label>Name *</label>
          <input type="text" name="name" id="clientName" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" id="clientEmail" class="form-control">
        </div>
        <div class="mb-3">
          <label>Phone</label>
          <input type="text" name="phone" id="clientPhone" class="form-control">
        </div>
        <div class="mb-3">
          <label>Notes</label>
          <textarea name="notes" id="clientNotes" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_client" class="btn btn-primary">Update Client</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.edit-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('clientId').value = btn.dataset.id;
    document.getElementById('clientName').value = btn.dataset.name;
    document.getElementById('clientEmail').value = btn.dataset.email;
    document.getElementById('clientPhone').value = btn.dataset.phone;
    document.getElementById('clientNotes').value = ''; // Could fetch actual notes if available
    new bootstrap.Modal(document.getElementById('editClientModal')).show();
  });
});
</script>
<br>
<br>
<br>
<br>
<br>
<br>
<?php include ("footer.php"); ?>
</body>
</html>
