<?php
include("auth_check.php");
include("db.php");
include("header.php");

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE product_id=$id");
    echo "<script>window.location.href='products-view.php';</script>";
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at ASC");
?>

<div class="container mt-4">
    <h2>Products</h2>
    <a href="products.php" class="btn btn-primary mb-3">Add Product</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['product_id'] ?></td>
                    <td>
                        <?php if ($row['image']) { ?>
                            <img src="<?= $row['image'] ?>" width="60" height="60" style="object-fit:cover;">
                        <?php } else { ?>
                            No Image
                        <?php } ?>
                    </td>
                    <td><?= $row['product_name'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td><?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['stock_quantity'] ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="products.php?edit=<?= $row['product_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="products-view.php?delete=<?= $row['product_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
