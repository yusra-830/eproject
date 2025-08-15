<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Handle Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name   = mysqli_real_escape_string($conn, $_POST['product_name']);
    $description    = mysqli_real_escape_string($conn, $_POST['description']);
    $price          = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];

    // Handle file upload
    $image_path = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/products/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_path = $target_dir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $sql = "INSERT INTO products (product_name, description, price, stock_quantity, image)
            VALUES ('$product_name', '$description', '$price', '$stock_quantity', '$image_path')";

    if (mysqli_query($conn, $sql)) {
        $message = "Product added successfully.";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="container mt-4">
    <h2>Add Product</h2>
    <?php if ($message) { echo "<div class='alert alert-info'>$message</div>"; } ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="product_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stock Quantity</label>
            <input type="number" name="stock_quantity" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Save Product</button>
        <a href="products-view.php" class="btn btn-success">View All Products</a>
    </form>
</div>

<?php include("footer.php"); ?>
