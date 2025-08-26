<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM schedules WHERE schedule_id=$id");
    echo "<script>window.location.href='schedules-view.php';</script>";
    exit;
}

// Fetch schedules with staff names
$result = mysqli_query($conn, "
    SELECT s.schedule_id, st.name AS staff_name, s.work_day, s.start_time, s.end_time
    FROM schedules s
    JOIN staff st ON s.staff_id = st.staff_id
    ORDER BY s.work_day
");
?>

<div class="container mt-4">
    <h2>Staff Schedules</h2>
    <a href="schedules.php" class="btn btn-primary mb-3">Add New Schedule</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Staff</th>
                <th>Work Day</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['schedule_id'] ?></td>
                    <td><?= $row['staff_name'] ?></td>
                    <td><?= $row['work_day'] ?></td>
                    <td><?= date("h:i A", strtotime($row['start_time'])) ?></td>
                    <td><?= date("h:i A", strtotime($row['end_time'])) ?></td>
                    <td>
                        <a href="schedules.php?edit=<?= $row['schedule_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="schedules-view.php?delete=<?= $row['schedule_id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Delete this schedule?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
