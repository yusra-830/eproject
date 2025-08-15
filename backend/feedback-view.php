<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Delete feedback
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM feedback WHERE feedback_id=$id");
    echo "<div class='alert alert-success'>Feedback deleted successfully!</div>";
}

// Fetch all feedback
$result = mysqli_query($conn, "SELECT * FROM feedback ORDER BY created_at DESC");
?>

<div class="container mt-4">
    <h2>All Feedback</h2>
    <a href="feedback.php" class="btn btn-primary mb-3">Add New Feedback</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['feedback_id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['message']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="feedback-view.php?delete=<?php echo $row['feedback_id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this feedback?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
