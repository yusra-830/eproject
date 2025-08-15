<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Delete purchase
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM product_purchases WHERE purchase_id=$id");
    echo "<script>window.location.href='product-purchases-view.php';</script>";
    exit;
}

$sql = "SELECT pp.*, p.product_name 
        FROM product_purchases pp
        JOIN products p ON pp.product_id = p.product_id
        ORDER BY pp.purchase_date DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <h2>Product Purchases</h2>
    <a href="product-purchases.php" class="btn btn-primary mb-3">Add Purchase</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Customer Name</th>
                <th>Customer Contact</th>
                <th>Total Price</th>
                <th>Image</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['purchase_id'] ?></td>
                    <td><?= $row['product_name'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['customer_name'] ?></td>
                    <td><?= $row['customer_contact'] ?></td>
                    <td><?= number_format($row['total_price'], 2) ?></td>
                    <td>
                        <?php if ($row['purchase_image']) { ?>
                            <img src="<?= $row['purchase_image'] ?>" width="60" height="60" style="object-fit:cover;">
                        <?php } else { ?>
                            No Image
                        <?php } ?>
                    </td>
                    <td><?= $row['purchase_date'] ?></td>
                    <td>
                        <a href="product-purchases-view.php?delete=<?= $row['purchase_id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Delete this purchase?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
