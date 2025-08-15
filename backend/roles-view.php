<?php
include("auth_check.php");
include("db.php");
include("header.php");
?>

<div class="container mt-4">
    <h2>All Roles</h2>
    <a href="roles.php" class="btn btn-primary mb-3">Back to Manage Roles</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Role Name</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM roles ORDER BY id ASC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['role_name']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
