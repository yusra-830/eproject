<?php
$conn = new mysqli("localhost", "root", "", "ghub");

// Example stylist id (replace with session user id)
$stylist_id = 3;

// Fetch schedule for this stylist
$sql = "
    SELECT work_day, start_time, end_time
    FROM schedules
    WHERE staff_id = '$stylist_id'
    ORDER BY FIELD(work_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')
";

$schedules = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Work Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">My Work Schedule</h3>

    <?php if ($schedules->num_rows > 0): ?>
        <table class="table table-bordered table-striped w-50">
            <thead class="table-dark">
                <tr>
                    <th>Day</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $schedules->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['work_day']) ?></td>
                        <td><?= htmlspecialchars(substr($row['start_time'], 0, 5)) ?></td>
                        <td><?= htmlspecialchars(substr($row['end_time'], 0, 5)) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No schedule found for you.</div>
    <?php endif; ?>
</div>
</body>
</html>
