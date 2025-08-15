<?php
include "db.php";
include("auth_check.php"); // Must be the very first thing

?>
<?php

include "header.php";

if (!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}
?>

<div class="container mt-4">
    <h1>Welcome, <?php echo $_SESSION['admin_name']; ?> 👋</h1>
    <p>Here’s your dashboard information...</p>
</div>

<?php
include "footer.php";
?>
