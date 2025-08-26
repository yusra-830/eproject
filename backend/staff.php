<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Add Staff
if (isset($_POST['add_staff'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $role_id = intval($_POST['role_id']);

    if (!empty($name) && !empty($email)) {
        $sql = "INSERT INTO staff (name, email, phone, role_id) 
                VALUES ('$name', '$email', '$phone', $role_id)";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Staff added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Name and Email are required.</div>";
    }
}

// Delete Staff
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM staff WHERE staff_id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Staff deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Update Staff
if (isset($_POST['update_staff'])) {
    $id      = intval($_POST['staff_id']);
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $role_id = intval($_POST['role_id']);

    $sql = "UPDATE staff SET name='$name', email='$email', phone='$phone', role_id=$role_id WHERE staff_id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Staff updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Staff</h2>
    <?php echo $message; ?>

    <!-- Add Staff Form -->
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
            <div class="col-md-2">
                <select name="role_id" class="form-control">
                    <?php
                    $roles = mysqli_query($conn, "SELECT * FROM roles");
                    while ($role = mysqli_fetch_assoc($roles)) {
                        $selected = ($role['id'] == 2) ? "selected" : "";
                        echo "<option value='{$role['id']}' $selected>{$role['role_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_staff" class="btn btn-primary">Add Staff</button>
            </div>
        </div>
    </form>

    <a href="staff-view.php" class="btn btn-success mb-3">View All Staff</a>

    <hr>
    <h4>Existing Staff</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "
                SELECT staff.*, roles.role_name 
                FROM staff 
                LEFT JOIN roles ON staff.role_id = roles.id
                ORDER BY staff.staff_id ASC
            ");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['staff_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['role_name']}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <form method='POST' style='display:inline-block'>
                                <input type='hidden' name='staff_id' value='{$row['staff_id']}'>
                                <input type='text' name='name' value='{$row['name']}' class='form-control mb-1'>
                                <input type='email' name='email' value='{$row['email']}' class='form-control mb-1'>
                                <input type='text' name='phone' value='{$row['phone']}' class='form-control mb-1'>
                                <select name='role_id' class='form-control mb-1'>";
                                    $roles2 = mysqli_query($conn, "SELECT * FROM roles");
                                    while ($role = mysqli_fetch_assoc($roles2)) {
                                        $selected = ($role['id'] == $row['role_id']) ? "selected" : "";
                                        echo "<option value='{$role['id']}' $selected>{$role['role_name']}</option>";
                                    }
                echo "          </select>
                                <button type='submit' name='update_staff' class='btn btn-warning btn-sm'>Update</button>
                            </form>
                            <a href='staff.php?delete={$row['staff_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this staff member?\")'>Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
