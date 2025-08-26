<?php
include("auth_check.php");
include("db.php"); // database connection
include("header.php");



$message = "";

// Add Role
if (isset($_POST['add_role'])) {
    $role_name = mysqli_real_escape_string($conn, $_POST['role_name']);
    if (!empty($role_name)) {
        $sql = "INSERT INTO roles (role_name) VALUES ('$role_name')";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Role added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please enter a role name.</div>";
    }
}

// Delete Role
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM roles WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Role deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Update Role
if (isset($_POST['update_role'])) {
    $id = intval($_POST['role_id']);
    $role_name = mysqli_real_escape_string($conn, $_POST['role_name']);
    $sql = "UPDATE roles SET role_name = '$role_name' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Role updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Roles</h2>
    <?php echo $message; ?>

    <form method="POST" class="mb-3">
        <div class="row">
            <div class="col-md-6">
                <input type="text" name="role_name" class="form-control" placeholder="Enter Role Name">
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_role" class="btn btn-primary">Add Role</button>
            </div>
            <div class="col-md-2">
                <a href="roles-view.php" class="btn btn-success">View All Roles</a>
            </div>
        </div>
    </form>

    <hr>
    <h4>Existing Roles (Edit/Delete)</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Role Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM roles ORDER BY id ASC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['role_name']}</td>
                        <td>
                            <form method='POST' style='display:inline-block'>
                                <input type='hidden' name='role_id' value='{$row['id']}'>
                                <input type='text' name='role_name' value='{$row['role_name']}' class='form-control mb-1'>
                                <button type='submit' name='update_role' class='btn btn-warning btn-sm'>Update</button>
                            </form>
                            <a href='roles.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this role?\")'>Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
