<?php
include("auth_check.php");
include("db.php");
include("header.php");


$message = "";

// Add Admin
if (isset($_POST['add_admin'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role_id  = intval($_POST['role_id']);

    if (!empty($name) && !empty($email) && !empty($password)) {
        $hashed_password = md5($password); // simple hashing
        $sql = "INSERT INTO admins (name, email, password, role_id) 
                VALUES ('$name', '$email', '$hashed_password', $role_id)";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Admin added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>All fields are required.</div>";
    }
}

// Delete Admin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM admins WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Admin deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Update Admin
if (isset($_POST['update_admin'])) {
    $id       = intval($_POST['admin_id']);
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $role_id  = intval($_POST['role_id']);

    $sql = "UPDATE admins SET name='$name', email='$email', role_id=$role_id WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Admin updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Admins</h2>
    <?php echo $message; ?>

    <!-- Add Admin Form -->
    <form method="POST" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Name">
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-2">
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
            <div class="col-md-2">
                <select name="role_id" class="form-control">
                    <?php
                    $roles = mysqli_query($conn, "SELECT * FROM roles");
                    while ($role = mysqli_fetch_assoc($roles)) {
                        echo "<option value='{$role['id']}'>{$role['role_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_admin" class="btn btn-primary">Add Admin</button>
            </div>
        </div>
    </form>

    <a href="admins-view.php" class="btn btn-success mb-3">View All Admins</a>

    <hr>
    <h4>Existing Admins</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "
                SELECT admins.*, roles.role_name 
                FROM admins 
                LEFT JOIN roles ON admins.role_id = roles.id
                ORDER BY admins.id ASC
            ");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['role_name']}</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <form method='POST' style='display:inline-block'>
                                <input type='hidden' name='admin_id' value='{$row['id']}'>
                                <input type='text' name='name' value='{$row['name']}' class='form-control mb-1'>
                                <input type='email' name='email' value='{$row['email']}' class='form-control mb-1'>
                                <select name='role_id' class='form-control mb-1'>";
                                    $roles2 = mysqli_query($conn, "SELECT * FROM roles");
                                    while ($role = mysqli_fetch_assoc($roles2)) {
                                        $selected = ($role['id'] == $row['role_id']) ? "selected" : "";
                                        echo "<option value='{$role['id']}' $selected>{$role['role_name']}</option>";
                                    }
                echo "          </select>
                                <button type='submit' name='update_admin' class='btn btn-warning btn-sm'>Update</button>
                            </form>
                            <a href='admins.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this admin?\")'>Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
