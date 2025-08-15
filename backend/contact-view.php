<?php
include("auth_check.php");
include("db.php");
include("header.php");

if (!isset($_GET['id'])) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>No message selected.</div></div>";
    include("footer.php");
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM contact_us WHERE id = $id");

if (mysqli_num_rows($result) == 0) {
    echo "<div class='container mt-4'><div class='alert alert-warning'>Message not found.</div></div>";
    include("footer.php");
    exit;
}

$row = mysqli_fetch_assoc($result);
?>

<div class="container mt-4">
    <h2>View Contact Message</h2>
    <div class="card">
        <div class="card-header">
            <strong>Subject:</strong> <?= htmlspecialchars($row['subject']) ?>
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
            <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($row['message'])) ?></p>
            <p><small><strong>Created At:</strong> <?= $row['created_at'] ?></small></p>
        </div>
    </div>
    <a href="contactus.php" class="btn btn-secondary mt-3">Back to List</a>
</div>

<?php include("footer.php"); ?>
