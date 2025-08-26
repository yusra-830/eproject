<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// ADD CATEGORY
if (isset($_POST['add'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $sql = "INSERT INTO service_categories (category_name) VALUES ('$category_name')";
    if (mysqli_query($conn, $sql)) {
        $message = "Category added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// UPDATE CATEGORY
if (isset($_POST['update'])) {
    $id = $_POST['category_id'];
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $sql = "UPDATE service_categories SET category_name='$category_name' WHERE category_id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "Category updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// DELETE CATEGORY
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM service_categories WHERE category_id=$id");
       echo "<script>window.location.href=' service-categories.php';</script>";
    exit();
}

// FETCH FOR EDIT
$edit_id = "";
$edit_name = "";
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM service_categories WHERE category_id=$id");
    if ($row = mysqli_fetch_assoc($result)) {
        $edit_id = $row['category_id'];
        $edit_name = $row['category_name'];
    }
}
?>

<div class="container mt-4">
    <h2>Service Categories</h2>
    <p style="color:green;"><?= $message ?></p>

    <form method="POST">
        <input type="hidden" name="category_id" value="<?= $edit_id ?>">
        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="category_name" value="<?= $edit_name ?>" required class="form-control">
        </div>
        <?php if ($edit_id) { ?>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="service-categories.php" class="btn btn-secondary">Cancel</a>
        <?php } else { ?>
            <button type="submit" name="add" class="btn btn-success">Add</button>
        <?php } ?>
    </form>

    <hr>
    <a href="service-categories-view.php" class="btn btn-info">View All Categories</a>
</div>

<?php include("footer.php"); ?>
