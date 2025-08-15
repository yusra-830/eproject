<?php
$conn = new mysqli("localhost", "root", "", "ghub");

// Fetch schedules with staff names
$sql = "
    SELECT sch.id, st.name AS staff_name, sch.work_day, sch.start_time, sch.end_time
    FROM schedules sch
    JOIN staff st ON sch.staff_id = st.id
    ORDER BY st.name, FIELD(sch.work_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')
";
$schedules = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Staff Schedules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Staff Working Schedules</h3>

    <table class="table table-bordered table-striped mt-4">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Staff Name</th>
                <th>Work Day</th>
                <th>Start Time</th>
                <th>End Time</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($schedules->num_rows > 0): ?>
            <?php $count = 1; ?>
            <?php while ($row = $schedules->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= htmlspecialchars($row['staff_name']) ?></td>
                    <td><?= htmlspecialchars($row['work_day']) ?></td>
                    <td><?= $row['start_time'] ?></td>
                    <td><?= $row['end_time'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No schedules found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
