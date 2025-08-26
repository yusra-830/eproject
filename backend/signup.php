<?php
session_start();
include("db.php");
include("header.php");

$message = "";

// If user is already logged in, skip signup
if (isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='dashboard.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role_id = intval($_POST['role_id']);

    $hashed_password = md5($password);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "<div class='alert alert-danger'>Email already registered! <a href='login.php'>Login here</a></div>";
    } else {
        $sql = "INSERT INTO admins (name, email, password, role_id) 
                VALUES ('$name', '$email', '$hashed_password', '$role_id')";
        if (mysqli_query($conn, $sql)) {
            // header("Location: login.php");
            echo "<script>window.location.href='login.php';</script>";
            exit;
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<div class="container mt-5">
    <h2>Signup</h2>
    <?= $message; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role_id" class="form-control" required>
                <?php
                $roles = mysqli_query($conn, "SELECT * FROM roles");
                while ($r = mysqli_fetch_assoc($roles)) {
                    echo "<option value='{$r['id']}'>{$r['role_name']}</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Signup</button>
    </form>
    <p class="mt-3">Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php include("footer.php"); ?>
