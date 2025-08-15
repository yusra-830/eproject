<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM contact_us WHERE id = $id");
    echo "<script>window.location.href='contactus.php';</script>";
    exit;
}

// Fetch Data
$result = mysqli_query($conn, "SELECT * FROM contact_us ORDER BY created_at DESC");
?>

<div class="container mt-4">
    <h2 class="mb-4">Contact Us Messages</h2>

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['subject']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="contact-view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View</a>
                        <a href="contactus.php?delete=<?= $row['id'] ?>" 
                           onclick="return confirm('Are you sure you want to delete this message?');" 
                           class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
