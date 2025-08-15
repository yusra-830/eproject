<?php
include("auth_check.php");
include("db.php");
include("header.php");
?>

<div class="container mt-4">
    <h2>All Staff Members</h2>
    <a href="staff.php" class="btn btn-primary mb-3">Back to Manage Staff</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Created At</th>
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
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
