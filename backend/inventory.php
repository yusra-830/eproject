<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";
$edit_mode = false;
$edit_data = [
    "inventory_id" => "",
    "product_name" => "",
    "quantity"     => "",
    "unit"         => "",
    "threshold"    => "",
    "supplier"     => ""
];

// Handle Add or Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $quantity     = $_POST['quantity'];
    $unit         = mysqli_real_escape_string($conn, $_POST['unit']);
    $threshold    = $_POST['threshold'];
    $supplier     = mysqli_real_escape_string($conn, $_POST['supplier']);
    
    if (!empty($_POST['inventory_id'])) {
        // Update
        $id = $_POST['inventory_id'];
        $sql = "UPDATE inventory SET 
                product_name='$product_name',
                quantity='$quantity',
                unit='$unit',
                threshold='$threshold',
                supplier='$supplier'
                WHERE inventory_id=$id";
        if (mysqli_query($conn, $sql)) {
            $message = "Inventory updated successfully.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    } else {
        // Insert
        $sql = "INSERT INTO inventory (product_name, quantity, unit, threshold, supplier)
                VALUES ('$product_name', '$quantity', '$unit', '$threshold', '$supplier')";
        if (mysqli_query($conn, $sql)) {
            $message = "Inventory item added successfully.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Edit Request
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM inventory WHERE inventory_id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}
?>

<div class="container mt-4">
    <h2><?= $edit_mode ? "Edit Inventory" : "Add Inventory" ?></h2>
    <?php if ($message) { echo "<div class='alert alert-info'>$message</div>"; } ?>

    <form method="POST">
        <input type="hidden" name="inventory_id" value="<?= $edit_data['inventory_id'] ?>">

        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="product_name" class="form-control" value="<?= $edit_data['product_name'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?= $edit_data['quantity'] ?>">
        </div>

        <div class="mb-3">
            <label>Unit</label>
            <input type="text" name="unit" class="form-control" value="<?= $edit_data['unit'] ?>">
        </div>

        <div class="mb-3">
            <label>Threshold</label>
            <input type="number" name="threshold" class="form-control" value="<?= $edit_data['threshold'] ?>">
        </div>

        <div class="mb-3">
            <label>Supplier</label>
            <input type="text" name="supplier" class="form-control" value="<?= $edit_data['supplier'] ?>">
        </div>

        <button type="submit" class="btn btn-primary"><?= $edit_mode ? "Update" : "Add" ?></button>
        <a href="inventory-view.php" class="btn btn-success">View Inventory</a>
    </form>
</div>

<?php include("footer.php"); ?>
