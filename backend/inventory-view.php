<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM inventory WHERE inventory_id=$id");
    echo "<script>window.location.href='inventory-view.php';</script>";
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM inventory ORDER BY last_updated DESC");
?>

<div class="container mt-4">
    <h2>Inventory List</h2>
    <a href="inventory.php" class="btn btn-primary mb-3">Add New Item</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Unit</th>
                <th>Threshold</th>
                <th>Supplier</th>
                <th>Last Updated</th>
                <th>Stock Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { 
                $status = ($row['quantity'] <= $row['threshold']) ? "<span class='badge bg-danger'>Low Stock</span>" : "<span class='badge bg-success'>In Stock</span>";
            ?>
                <tr>
                    <td><?= $row['inventory_id'] ?></td>
                    <td><?= $row['product_name'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['unit'] ?></td>
                    <td><?= $row['threshold'] ?></td>
                    <td><?= $row['supplier'] ?></td>
                    <td><?= $row['last_updated'] ?></td>
                    <td><?= $status ?></td>
                    <td>
                        <a href="inventory.php?edit=<?= $row['inventory_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="inventory-view.php?delete=<?= $row['inventory_id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Delete this item?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
