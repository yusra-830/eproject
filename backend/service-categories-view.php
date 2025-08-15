<?php
include("auth_check.php");
include("db.php");
include("header.php");

$result = mysqli_query($conn, "SELECT * FROM service_categories ORDER BY category_id ASC");
?>

<div class="container mt-4">
    <h2>All Service Categories</h2>
    <a href="service-categories.php" class="btn btn-primary mb-3">Add New Category</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['category_id'] ?></td>
                    <td><?= $row['category_name'] ?></td>
                    <td>
                        <a href="service-categories.php?edit=<?= $row['category_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="service-categories.php?delete=<?= $row['category_id'] ?>" onclick="return confirm('Delete this category?')" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
