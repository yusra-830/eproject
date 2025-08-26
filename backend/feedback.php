<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM feedback WHERE id = $id");
    echo "<script>window.location.href='feedback.php';</script>";
    exit;
}

// Fetch Data
$result = mysqli_query($conn, "SELECT * FROM feedback ORDER BY created_at DESC");
?>

<div class="container mt-4">
    <h2 class="mb-4">Feedback Messages</h2>

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Message</th>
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
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['subject']) ?></td>
                    <td style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?= htmlspecialchars($row['message']) ?>
                    </td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="feedback-view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View</a>
                        <a href="feedback.php?delete=<?= $row['id'] ?>" 
                           onclick="return confirm('Are you sure you want to delete this feedback?');" 
                           class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
