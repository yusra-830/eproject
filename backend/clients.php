<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Add Client
if (isset($_POST['add_client'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    if (!empty($name)) {
        $sql = "INSERT INTO clients (name, email, phone, notes) 
                VALUES ('$name', '$email', '$phone', '$notes')";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Client added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Name is required.</div>";
    }
}

// Delete Client
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM clients WHERE client_id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Client deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Update Client
if (isset($_POST['update_client'])) {
    $id    = intval($_POST['client_id']);
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $sql = "UPDATE clients 
            SET name='$name', email='$email', phone='$phone', notes='$notes' 
            WHERE client_id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Client updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Clients</h2>
    <?php echo $message; ?>

    <!-- Add Client Form -->
    <form method="POST" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Name">
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-2">
                <input type="text" name="phone" class="form-control" placeholder="Phone">
            </div>
            <div class="col-md-3">
                <input type="text" name="notes" class="form-control" placeholder="Notes">
            </div>
            <div class="col-md-1">
                <button type="submit" name="add_client" class="btn btn-primary">Add</button>
            </div>
        </div>
    </form>

    <a href="clients-view.php" class="btn btn-success mb-3">View All Clients</a>

    <hr>
    <h4>Existing Clients</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Notes</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id ASC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['client_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['notes']}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <form method='POST' style='display:inline-block'>
                                <input type='hidden' name='client_id' value='{$row['client_id']}'>
                                <input type='text' name='name' value='{$row['name']}' class='form-control mb-1'>
                                <input type='email' name='email' value='{$row['email']}' class='form-control mb-1'>
                                <input type='text' name='phone' value='{$row['phone']}' class='form-control mb-1'>
                                <input type='text' name='notes' value='{$row['notes']}' class='form-control mb-1'>
                                <button type='submit' name='update_client' class='btn btn-warning btn-sm'>Update</button>
                            </form>
                            <a href='clients.php?delete={$row['client_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this client?\")'>Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
