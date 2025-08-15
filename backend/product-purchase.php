<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Handle Add Purchase
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id      = $_POST['product_id'];
    $quantity        = $_POST['quantity'];
    $customer_name   = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_contact= mysqli_real_escape_string($conn, $_POST['customer_contact']);
    $total_price     = $_POST['total_price'];

    // Handle file upload
    $purchase_image = "";
    if (!empty($_FILES['purchase_image']['name'])) {
        $target_dir = "uploads/purchases/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $purchase_image = $target_dir . basename($_FILES['purchase_image']['name']);
        move_uploaded_file($_FILES['purchase_image']['tmp_name'], $purchase_image);
    }

    $sql = "INSERT INTO product_purchases (product_id, quantity, customer_name, customer_contact, total_price, purchase_image)
            VALUES ('$product_id', '$quantity', '$customer_name', '$customer_contact', '$total_price', '$purchase_image')";

    if (mysqli_query($conn, $sql)) {
        $message = "Purchase recorded successfully.";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Fetch products for dropdown
$products = mysqli_query($conn, "SELECT product_id, product_name FROM products ORDER BY product_name ASC");
?>

<div class="container mt-4">
    <h2>Add Product Purchase</h2>
    <?php if ($message) { echo "<div class='alert alert-info'>$message</div>"; } ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Product</label>
            <select name="product_id" class="form-control" required>
                <option value="">Select Product</option>
                <?php while ($row = mysqli_fetch_assoc($products)) { ?>
                    <option value="<?= $row['product_id'] ?>"><?= $row['product_name'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Customer Name</label>
            <input type="text" name="customer_name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Customer Contact</label>
            <input type="text" name="customer_contact" class="form-control">
        </div>

        <div class="mb-3">
            <label>Total Price</label>
            <input type="number" step="0.01" name="total_price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Purchase Image</label>
            <input type="file" name="purchase_image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Save Purchase</button>
        <a href="product-purchases-view.php" class="btn btn-success">View All Purchases</a>
    </form>
</div>

<?php include("footer.php"); ?>
