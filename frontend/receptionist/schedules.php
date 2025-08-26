<?php
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle day filter
$selected_day = $_GET['day'] ?? '';

// Fetch distinct working days for dropdown
$days = $conn->query("SELECT DISTINCT work_day FROM schedules ORDER BY FIELD(work_day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')");

// Build the WHERE clause if day filter is applied
$where = $selected_day ? "WHERE s.work_day = '$selected_day'" : "";

// Fetch schedule with staff info
$schedules = $conn->query("
    SELECT s.*, st.name AS staff_name
    FROM schedules s
    JOIN staff st ON s.staff_id = st.staff_id
    $where
    ORDER BY FIELD(s.work_day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), s.start_time
");
?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Schedule Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
    <h2>Staff Schedule Viewer</h2>
    <br>
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Dashboard</a>

    <!-- Day filter dropdown -->
    <form method="GET" class="row mb-4">
        <div class="col-md-4">
            <label for="day" class="form-label">Show Schedule for All Days</label>
            <select name="day" id="day" class="form-select" onchange="this.form.submit()">
                
                <option value="2025-08-26">2025-08-26</option>
                <option value="2025-08-27">2025-08-27</option>
                <option value="2025-08-28">2025-08-28</option>
                <option value="2025-08-29">2025-08-29</option>
                <option value="2025-08-30">2025-08-30</option>
                <option value="2025-08-31">2025-08-31</option>
                <option value="2025-09-01">2025-09-01</option>
                <option value="2025-09-02">2025-09-02</option>
                <option value="2025-09-03">2025-09-03</option>
                <option value="2025-09-04">2025-09-04</option>
                <?php while ($day = $days->fetch_assoc()): ?>
                    <option value="<?= $day['work_day'] ?>" <?= $selected_day == $day['work_day'] ? 'selected' : '' ?>>
                        <?= $day['work_day'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>

    <!-- Schedule Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Staff Name</th>
                    <th>Day</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($schedules->num_rows > 0): ?>
                    <?php while ($row = $schedules->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['staff_name']) ?></td>
                            <td><?= $row['work_day'] ?></td>
                            <td><?= date("h:i A", strtotime($row['start_time'])) ?></td>
                            <td><?= date("h:i A", strtotime($row['end_time'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">No schedules found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<?php include ("footer.php"); ?>
</body>
</html>
