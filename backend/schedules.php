<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";
$edit_mode = false;
$edit_data = [
    "schedule_id" => "",
    "staff_id"    => "",
    "work_day"    => "",
    "start_time"  => "",
    "end_time"    => ""
];

// Fetch staff list for dropdown
$staff_result = mysqli_query($conn, "SELECT staff_id, name FROM staff");

// Handle Add or Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staff_id   = $_POST['staff_id'];
    $work_day   = mysqli_real_escape_string($conn, $_POST['work_day']);
    $start_time = $_POST['start_time'];
    $end_time   = $_POST['end_time'];
    
    if (!empty($_POST['schedule_id'])) {
        // Update
        $id = $_POST['schedule_id'];
        $sql = "UPDATE schedules SET 
                staff_id='$staff_id',
                work_day='$work_day',
                start_time='$start_time',
                end_time='$end_time'
                WHERE schedule_id=$id";
        if (mysqli_query($conn, $sql)) {
            $message = "Schedule updated successfully.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    } else {
        // Insert
        $sql = "INSERT INTO schedules (staff_id, work_day, start_time, end_time)
                VALUES ('$staff_id', '$work_day', '$start_time', '$end_time')";
        if (mysqli_query($conn, $sql)) {
            $message = "Schedule added successfully.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Edit Request
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM schedules WHERE schedule_id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}
?>

<div class="container mt-4">
    <h2><?= $edit_mode ? "Edit Schedule" : "Add Schedule" ?></h2>
    <?php if ($message) { echo "<div class='alert alert-info'>$message</div>"; } ?>

    <form method="POST">
        <input type="hidden" name="schedule_id" value="<?= $edit_data['schedule_id'] ?>">

        <div class="mb-3">
            <label>Staff Member</label>
            <select name="staff_id" class="form-control" required>
                <option value="">Select Staff</option>
                <?php
                mysqli_data_seek($staff_result, 0);
                while ($staff = mysqli_fetch_assoc($staff_result)) {
                    $selected = ($staff['staff_id'] == $edit_data['staff_id']) ? "selected" : "";
                    echo "<option value='{$staff['staff_id']}' $selected>{$staff['name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Work Day</label>
            <input type="text" name="work_day" class="form-control" value="<?= $edit_data['work_day'] ?>" placeholder="e.g. Monday">
        </div>

        <div class="mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" value="<?= $edit_data['start_time'] ?>">
        </div>

        <div class="mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" value="<?= $edit_data['end_time'] ?>">
        </div>

        <button type="submit" class="btn btn-primary"><?= $edit_mode ? "Update" : "Add" ?></button>
        <a href="schedules-view.php" class="btn btn-success">View Schedules</a>
    </form>
</div>

<?php include("footer.php"); ?>
