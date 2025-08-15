<?php
$conn = new mysqli("localhost", "root", "", "ghub");

$message = "";

// Add new client
if (isset($_POST['add_client'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO clients (name, email, phone, notes) VALUES ('$name', '$email', '$phone', '$notes')";
    if ($conn->query($sql)) {
        $message = "Client added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Update client
if (isset($_POST['update_client'])) {
    $id = $_POST['client_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $notes = $_POST['notes'];

    $sql = "UPDATE clients SET name='$name', email='$email', phone='$phone', notes='$notes' WHERE id=$id";
    if ($conn->query($sql)) {
        $message = "Client updated successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Fetch all clients for listing and editing
$clients = $conn->query("SELECT * FROM clients");




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Manage Clients</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <h4>Add New Client</h4>
    <form id="addClientForm" method="POST" class="mb-5">
        <div class="mb-3">
            <label class="form-label">Name *</label>
            <input type="text" name="name" class="form-control" required/>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"/>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"/>
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" name="add_client" class="btn btn-success">Add Client</button>
    </form>

    <h4>Existing Clients</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Notes</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($client = $clients->fetch_assoc()): ?>
            <tr>
                <td><?= $client['id'] ?></td>
                <td><?= htmlspecialchars($client['name']) ?></td>
                <td><?= htmlspecialchars($client['email']) ?></td>
                <td><?= htmlspecialchars($client['phone']) ?></td>
                <td><?= htmlspecialchars($client['notes']) ?></td>
                <td>
                    <button class="btn btn-primary btn-sm edit-btn"
                            data-id="<?= $client['id'] ?>"
                            data-name="<?= htmlspecialchars($client['name'], ENT_QUOTES) ?>"
                            data-email="<?= htmlspecialchars($client['email'], ENT_QUOTES) ?>"
                            data-phone="<?= htmlspecialchars($client['phone'], ENT_QUOTES) ?>"
                            data-notes="<?= htmlspecialchars($client['notes'], ENT_QUOTES) ?>">
                        Edit
                    </button>
                   


                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Edit Modal -->
    <div class="modal fade" id="editClientModal" tabindex="-1" aria-labelledby="editClientModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form method="POST" id="editClientForm" class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editClientModalLabel">Edit Client</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="client_id" id="editClientId"/>
              <div class="mb-3">
                  <label class="form-label">Name *</label>
                  <input type="text" name="name" id="editName" class="form-control" required/>
              </div>
              <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" id="editEmail" class="form-control"/>
              </div>
              <div class="mb-3">
                  <label class="form-label">Phone</label>
                  <input type="text" name="phone" id="editPhone" class="form-control"/>
              </div>
              <div class="mb-3">
                  <label class="form-label">Notes</label>
                  <textarea name="notes" id="editNotes" class="form-control" rows="3"></textarea>
              </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="update_client" class="btn btn-primary">Update Client</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('.edit-btn').click(function() {
        $('#editClientId').val($(this).data('id'));
        $('#editName').val($(this).data('name'));
        $('#editEmail').val($(this).data('email'));
        $('#editPhone').val($(this).data('phone'));
        $('#editNotes').val($(this).data('notes'));
        var editModal = new bootstrap.Modal(document.getElementById('editClientModal'));
        editModal.show();
    });
});
</script>
</body>
</html>
