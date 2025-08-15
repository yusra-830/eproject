<?php
include("auth_check.php");
include("db.php");
include("header.php");

$result = mysqli_query($conn, "
    SELECT s.*, c.category_name 
    FROM services s
    JOIN service_categories c ON s.category_id = c.category_id
    ORDER BY s.service_id ASC
");
?>

<div class="container mt-4">
    <h2>All Services</h2>
    <a href="services.php" class="btn btn-primary mb-3">Add New Service</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Service Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Category</th>
                <th>Image</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['service_id'] ?></td>
                    <td><?= $row['service_name'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td>PKR <?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['category_name'] ?></td>
                    <td>
                        <?php if (!empty($row['image'])) { ?>
                            <img src="<?= $row['image'] ?>" width="80">
                        <?php } ?>
                    </td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="services.php?edit=<?= $row['service_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="services.php?delete=<?= $row['service_id'] ?>" onclick="return confirm('Delete this service?')" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
