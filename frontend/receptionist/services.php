<?php
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch categories for filter dropdown
$categories = $conn->query("SELECT * FROM service_categories ORDER BY category_name");

// Handle filter
$selected_category = $_GET['category'] ?? '';

// Build query based on filter
$where = $selected_category ? "WHERE sc.category_id = $selected_category" : "";

// Fetch services
$services = $conn->query("
    SELECT s.*, sc.category_name
    FROM services s
    JOIN service_categories sc ON s.category_id = sc.category_id
    $where
    ORDER BY sc.category_name, s.service_name
");
?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Services Overview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .service-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Services Overview</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Dashboard</a>

    <!-- Filter by category -->
    <form method="GET" class="mb-4 row">
        <div class="col-md-4">
            <label for="category" class="form-label">Filter by Category:</label>
            <select name="category" id="category" class="form-select" onchange="this.form.submit()">
                <option value="">-- All Categories --</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['category_id'] ?>" <?= $selected_category == $cat['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>

    <!-- Services Grid -->
    <div class="row">
        <?php if ($services->num_rows > 0): ?>
            <?php while ($service = $services->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow-sm h-100">
                        <?php if (!empty($service['image'])): ?>
                            <img src="receptionist\img\<?= $service['image'] ?>" alt="<?= $service['service_name'] ?>" class="card-img-top">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($service['service_name']) ?></h5>
                            <p class="card-text text-muted"><strong>Category:</strong> <?= htmlspecialchars($service['category_name']) ?></p>
                            <p class="card-text"><?= nl2br(htmlspecialchars($service['description'])) ?></p>
                            <p class="card-text"><strong>Price:</strong> PKR <?= number_format($service['price'], 2) ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">No services found for this category.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include ("footer.php"); ?>
</body>
</html>
