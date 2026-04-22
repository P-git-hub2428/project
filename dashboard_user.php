<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.html");
}

$user_id = $_SESSION['user_id'];

// Count stats
$total    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM submissions WHERE user_id='$user_id'"));
$collected    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM submissions WHERE user_id='$user_id' AND status='Collected'"));
$not_collected = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM submissions WHERE user_id='$user_id' AND status='Not Collected'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CleanTrack — My Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body style="align-items:flex-start; padding:0;">

<div class="dashboard">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-icon">🗑️</div>
      <span class="brand-name">CleanTrack</span>
    </div>

    <a class="sidebar-link active">📋 My Reports</a>

    <div class="sidebar-spacer"></div>

    <a class="sidebar-link" href="index.html">🚪 Logout</a>
  </aside>

  <!-- Main -->
  <main class="main-content">
    <h1 class="page-title">My Reports</h1>
    <p class="page-desc">Track garbage collection status in your areas</p>

    <!-- Stats -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">Total Submissions</div>
        <div class="stat-value cyan"><?= $total ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Collected</div>
        <div class="stat-value green"><?= $collected ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Not Collected</div>
        <div class="stat-value warn"><?= $not_collected ?></div>
      </div>
    </div>

    <!-- Submit Form -->
    <div class="submit-card" id="submit-section">
      <div class="submit-card-title">➕ Submit New Report</div>
      <form action="submit.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Area Name</label>
          <input type="text" name="area" placeholder="e.g. MG Road, Sector 12" required>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
          <div class="form-group">
            <label>Collection Status</label>
            <select name="status">
              <option value="Collected">✅ Collected</option>
              <option value="Not Collected">❌ Not Collected</option>
            </select>
          </div>
          <div class="form-group">
            <label>Upload Photo (optional)</label>
            <input type="file" name="image" accept="image/*">
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="max-width:200px;">Submit Report →</button>
      </form>
    </div>

    <!-- Submissions -->
    <h2 style="font-family:'Syne',sans-serif; font-size:1.1rem; font-weight:700; margin-bottom:16px;">Recent Submissions</h2>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM submissions WHERE user_id='$user_id' ORDER BY id DESC");
    $rows = [];
    while($row = mysqli_fetch_assoc($result)) $rows[] = $row;
    ?>

    <?php if(empty($rows)): ?>
      <p style="color:var(--muted); font-size:0.9rem;">No submissions yet. Use the form above to get started.</p>
    <?php else: ?>
    <div class="submissions-grid">
      <?php foreach($rows as $row): ?>
      <div class="submission-card">
        <div class="submission-img">
          <?php if($row['image']): ?>
            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Area photo">
          <?php else: ?>
            📷 No image
          <?php endif; ?>
        </div>
        <div class="submission-body">
          <div class="submission-area"><?= htmlspecialchars($row['area_name']) ?></div>
          <div class="submission-meta">
            <?php if($row['status'] == 'Collected'): ?>
              <span class="badge badge-green">✓ Collected</span>
            <?php else: ?>
              <span class="badge badge-red">✗ Not Collected</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </main>
</div>

</body>
</html>