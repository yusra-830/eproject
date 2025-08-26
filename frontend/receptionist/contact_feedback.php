<?php
$conn = new mysqli("localhost", "root", "", "glammerhub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch Contact Us and Feedback
$contact_queries = $conn->query("SELECT * FROM contact_us ORDER BY created_at DESC");
$feedback_entries = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
?>
<?php include ("nav.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Contact & Feedback Viewer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
  <h2>Contact & Feedback Viewer</h2>
  <a href="dashboard.php" class="btn btn-secondary mb-4">← Dashboard</a>

  <!-- Tabs for Contact Us and Feedback -->
  <ul class="nav nav-tabs mb-4" id="viewerTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">Contact Us</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="feedback-tab" data-bs-toggle="tab" data-bs-target="#feedback" type="button" role="tab">Feedback</button>
    </li>
  </ul>

  <div class="tab-content" id="viewerTabsContent">
    <!-- Contact Us Tab -->
    <div class="tab-pane fade show active" id="contact" role="tabpanel">
      <h5>Contact Us Submissions</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($contact_queries->num_rows > 0): ?>
              <?php while ($row = $contact_queries->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['subject'] ?? '-') ?></td>
                  <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                  <td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center">No contact submissions found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Feedback Tab -->
    <div class="tab-pane fade" id="feedback" role="tabpanel">
      <h5>Feedback Entries</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($feedback_entries->num_rows > 0): ?>
              <?php while ($row = $feedback_entries->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                  <td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center">No feedback entries found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<br>
<br>
<br>
<br>
<?php include ("footer.php"); ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
