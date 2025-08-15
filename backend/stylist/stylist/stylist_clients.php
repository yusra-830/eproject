<?php
$conn = new mysqli("localhost", "root", "", "ghub");

// Example stylist id (replace with session user id)
$stylist_id = 3;

// Get distinct clients assigned to this stylist through appointments
$sql = "
    SELECT DISTINCT c.id, c.name, c.email, c.phone, c.notes
    FROM clients c
    JOIN appointments a ON c.id = a.client_id
    WHERE a.staff_id = '$stylist_id'
    ORDER BY c.name
";

$clients = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">My Clients</h3>

    <?php if ($clients->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($client = $clients->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['name']) ?></td>
                        <td><?= htmlspecialchars($client['email']) ?: '-' ?></td>
                        <td><?= htmlspecialchars($client['phone']) ?: '-' ?></td>
                        <td><?= nl2br(htmlspecialchars($client['notes'])) ?: '-' ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No clients assigned to you yet.</div>
    <?php endif; ?>
</div>
</body>
</html>
