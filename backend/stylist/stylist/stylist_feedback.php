<?php
$conn = new mysqli("localhost", "root", "", "ghub");

$message = '';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];      // stylist or client name
    $email = $_POST['email'];
    $message_text = $_POST['message'];

    // Simple insertion query without prepared statement (not recommended for production)
    $sql = "INSERT INTO feedback (name, email, message) 
            VALUES ('$name', '$email', '$message_text')";

    if ($conn->query($sql)) {
        $message = "Feedback submitted successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Feedback / Notes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <h3 class="mb-4">Add Feedback / Notes</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form id="feedbackForm" method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-control" name="name" required />
        </div>

        <div class="mb-3">
            <label class="form-label">Your Email (optional)</label>
            <input type="email" class="form-control" name="email" />
        </div>

        <div class="mb-3">
            <label class="form-label">Message / Notes</label>
            <textarea class="form-control" name="message" rows="5" required></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Submit Feedback</button>
    </form>
</div>

<script>
    $(document).ready(function(){
        $('#feedbackForm').on('submit', function() {
            if (!$('input[name="name"]').val().trim()) {
                alert('Please enter your name.');
                return false;
            }
            if (!$('textarea[name="message"]').val().trim()) {
                alert('Please enter a message.');
                return false;
            }
            return true;
        });
    });
</script>
</body>
</html>
