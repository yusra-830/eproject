<?php
include("auth_check.php");
include("db.php");
include("header.php");
?>

<div class="container mt-4">
    <h2>All Admins</h2>
    <a href="admins.php" class="btn btn-primary mb-3">Back to Manage Admins</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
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
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
