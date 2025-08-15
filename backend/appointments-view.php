<?php
include("auth_check.php");
include("db.php");
include("header.php");

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM appointments WHERE appointment_id=$id");
    echo "<script>window.location.href='appointments-view.php';</script>";
    exit;
}

$query = "
    SELECT a.appointment_id, c.name AS client_name, s.name AS staff_name, sv.service_name, 
           a.appointment_datetime, a.status, a.notes
    FROM appointments a
    JOIN clients c ON a.client_id = c.client_id
    LEFT JOIN staff s ON a.staff_id = s.staff_id
    JOIN services sv ON a.service_id = sv.service_id
    ORDER BY a.appointment_datetime DESC
";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <h2>Appointments</h2>
    <a href="appointments.php" class="btn btn-primary mb-3">Add Appointment</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Staff</th>
                <th>Service</th>
                <th>Date & Time</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['appointment_id'] ?></td>
                    <td><?= $row['client_name'] ?></td>
                    <td><?= $row['staff_name'] ?? '-' ?></td>
                    <td><?= $row['service_name'] ?></td>
                    <td><?= $row['appointment_datetime'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['notes'] ?></td>
                    <td>
                        <a href="appointments.php?edit=<?= $row['appointment_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="appointments-view.php?delete=<?= $row['appointment_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this appointment?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
