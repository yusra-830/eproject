<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Handle Add Service
if (isset($_POST['add'])) {
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $description  = mysqli_real_escape_string($conn, $_POST['description']);
    $price        = mysqli_real_escape_string($conn, $_POST['price']);
    $category_id  = mysqli_real_escape_string($conn, $_POST['category_id']);

    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = "uploads/" . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $sql = "INSERT INTO services (service_name, description, price, image, category_id)
            VALUES ('$service_name', '$description', '$price', '$image', '$category_id')";
    $message = mysqli_query($conn, $sql) ? "Service added successfully!" : "Error: " . mysqli_error($conn);
}

// Handle Update Service
if (isset($_POST['update'])) {
    $service_id   = $_POST['service_id'];
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $description  = mysqli_real_escape_string($conn, $_POST['description']);
    $price        = mysqli_real_escape_string($conn, $_POST['price']);
    $category_id  = mysqli_real_escape_string($conn, $_POST['category_id']);

    if (!empty($_FILES['image']['name'])) {
        $image = "uploads/" . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
        $sql = "UPDATE services SET service_name='$service_name', description='$description', price='$price', image='$image', category_id='$category_id' WHERE service_id=$service_id";
    } else {
        $sql = "UPDATE services SET service_name='$service_name', description='$description', price='$price', category_id='$category_id' WHERE service_id=$service_id";
    }

    $message = mysqli_query($conn, $sql) ? "Service updated successfully!" : "Error: " . mysqli_error($conn);
}

// Handle Delete Service
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM services WHERE service_id=$id");
    echo "<script>window.location.href='services.php';</script>";
    exit();
}

// Fetch categories for dropdown
$categories = mysqli_query($conn, "SELECT * FROM service_categories ORDER BY category_name ASC");

// Fetch service for editing
$edit_id = "";
$edit_data = [];
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM services WHERE service_id=$edit_id");
    $edit_data = mysqli_fetch_assoc($result);
}
?>

<div class="container mt-4">
    <h2>Services</h2>
    <p style="color:green;"><?= $message ?></p>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="service_id" value="<?= $edit_id ?>">

        <!-- Category -->
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" id="categorySelect" class="form-control" required>
                <option value="">-- Select Category --</option>
                <?php mysqli_data_seek($categories, 0); while ($cat = mysqli_fetch_assoc($categories)) { ?>
                    <option value="<?= $cat['category_id'] ?>" <?= ($edit_data['category_id'] ?? '') == $cat['category_id'] ? 'selected' : '' ?>>
                        <?= $cat['category_name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Service Name -->
        <div class="mb-3">
            <label>Service Name</label>
            <select name="service_name" id="serviceNameSelect" class="form-control" required>
                <option value="">-- Select Service --</option>
            </select>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= $edit_data['description'] ?? '' ?></textarea>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label>Price (PKR)</label>
            <input type="number" step="0.01" name="price" value="<?= $edit_data['price'] ?? '' ?>" required class="form-control">
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            <?php if (!empty($edit_data['image'])) { ?>
                <img src="<?= $edit_data['image'] ?>" width="100" class="mt-2">
            <?php } ?>
        </div>

        <!-- Buttons -->
        <?php if ($edit_id) { ?>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="services.php" class="btn btn-secondary">Cancel</a>
        <?php } else { ?>
            <button type="submit" name="add" class="btn btn-success">Add</button>
        <?php } ?>
    </form>

    <hr>
    <a href="services-view.php" class="btn btn-info">View All Services</a>
</div>

<script>
// Predefined services by category
const servicesByCategory = {
    1: [
        'Haircut - Ladies',
        'Haircut - Girls',
        'Hair Coloring - Full',
        'Hair Coloring - Streaks',
        'Hair Coloring - Roots',
        'Hair Coloring - Balayage',
        'Hair Rebonding',
        'Hair and Scalp Treatment',
        'Keratin Treatment',
        'Step Cutting',
        'Blow-dry Hair Styling',
        'Deep Wave',
        'Curls'


    ],
    2: [
        'Basic Manicure',
        'Basic Pedicure',
        'Luxury Manicure',
        'Luxury Pedicure',
        'Nail Polish',
        'Gel Nail Polish',
        'French Manicure',
        'Nail Art',
        'Acrylic Nails',
        'Nail Extensions',
    ],
    3: [
        'Basic Facial',
        'Whitening Facial',
        'Anti-Aging Facial',
        'Gold Facial',
        'Hydrating Facial',
       
        'Brightening Facial',
        'Acne Treatment Facial',
        'Oxygen Facial',
        'Detox Facial',
        'Glutathione Facial',
        'LED Light Therapy Facial',
    ],
    5: [
        'Full Body Wax',
        'Arms Wax',
        'Legs Wax',
        'Face Wax'
    ]
};

const categorySelect = document.getElementById('categorySelect');
const serviceNameSelect = document.getElementById('serviceNameSelect');
const selectedServiceName = "<?= $edit_data['service_name'] ?? '' ?>";

function updateServiceOptions() {
    const categoryId = categorySelect.value;
    serviceNameSelect.innerHTML = '<option value="">-- Select Service --</option>';

    if (servicesByCategory[categoryId]) {
        servicesByCategory[categoryId].forEach(service => {
            const option = document.createElement('option');
            option.value = service;
            option.textContent = service;
            if (service === selectedServiceName) {
                option.selected = true;
            }
            serviceNameSelect.appendChild(option);
        });
    }
}

// Populate on category change
categorySelect.addEventListener('change', updateServiceOptions);

// Populate on page load for edit
if (categorySelect.value) {
    updateServiceOptions();
}
</script>

<?php include("footer.php"); ?>
