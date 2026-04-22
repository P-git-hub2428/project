<?php
session_start();
include 'db.php';

// Count stats
$total      = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM submissions"));
$collected  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM submissions WHERE status='Collected'"));
$pending    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM submissions WHERE status='Not Collected'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CleanTrack — Admin</title>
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

    <a class="sidebar-link active">🛡️ All Submissions</a>

    <div class="sidebar-spacer"></div>

    <a class="sidebar-link" href="index.html">🚪 Logout</a>
  </aside>

  <!-- Main -->
  <main class="main-content">
    <h1 class="page-title">Admin Overview</h1>
    <p class="page-desc">Monitor all garbage collection reports across all areas</p>

    <!-- Stats -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">Total Reports</div>
        <div class="stat-value cyan"><?= $total ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Collected</div>
        <div class="stat-value green"><?= $collected ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-value warn"><?= $pending ?></div>
      </div>
    </div>

    <!-- Table -->
    <div class="table-wrap">
      <table>
        <thead>
<tr>
            <th>#</th>
            <th>Area</th>
            <th>Status</th>
            <th>Photo</th>
            <th>User ID</th>
            <th>Name</th>
          </tr>
        </thead>
        <tbody>
          <?php
$result = mysqli_query($conn, "SELECT submissions.*, u.name FROM submissions LEFT JOIN users u ON submissions.user_id = u.id ORDER BY area_name");
          $i = 1;
          while($row = mysqli_fetch_assoc($result)):
          ?>
          <tr>
            <td style="color:var(--muted)"><?= $i++ ?></td>
            <td style="font-weight:500"><?= htmlspecialchars($row['area_name']) ?></td>
            <td>
              <?php if($row['status'] == 'Collected'): ?>
                <span class="badge badge-green">✓ Collected</span>
              <?php else: ?>
                <span class="badge badge-red">✗ Not Collected</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if($row['image']): ?>
                <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="photo"
                     onclick="openLightbox('uploads/<?= htmlspecialchars($row['image']) ?>', '<?= htmlspecialchars($row['area_name']) ?>')"
                     style="cursor:zoom-in;" title="Click to enlarge">
              <?php else: ?>
                <span style="color:var(--muted); font-size:0.8rem;">—</span>
              <?php endif; ?>
            </td>
<td style="color:var(--muted)"><?= htmlspecialchars($row['user_id']) ?></td>
            <td><?= htmlspecialchars($row['name'] ?? '—') ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Lightbox Modal -->
<div id="lightbox" onclick="closeLightbox()" style="
  display:none; position:fixed; inset:0; z-index:1000;
  background:rgba(0,0,0,0.85); backdrop-filter:blur(6px);
  align-items:center; justify-content:center; padding:24px;
  animation: fadeIn 0.2s ease;">
  <div onclick="event.stopPropagation()" style="
    position:relative; max-width:860px; width:100%;
    background:var(--surface); border:1px solid var(--border);
    border-radius:16px; overflow:hidden; box-shadow:0 24px 60px rgba(0,0,0,0.6);
    animation: scaleIn 0.25s ease;">

    <!-- Header -->
    <div style="display:flex; align-items:center; justify-content:space-between;
                padding:16px 20px; border-bottom:1px solid var(--border);">
      <div>
        <div id="lightbox-title" style="font-family:'Syne',sans-serif; font-weight:700; font-size:1rem;"></div>
        <div style="color:var(--muted); font-size:0.8rem; margin-top:2px;">Submitted photo</div>
      </div>
      <div style="display:flex; gap:10px; align-items:center;">
        <a id="lightbox-download" download style="
          display:inline-flex; align-items:center; gap:6px;
          padding:8px 14px; background:var(--surface2); border:1px solid var(--border);
          border-radius:8px; color:var(--accent2); text-decoration:none;
          font-size:0.82rem; font-weight:600; transition:all 0.2s;">
          ⬇ Download
        </a>
        <button onclick="closeLightbox()" style="
          width:32px; height:32px; border-radius:8px;
          background:var(--surface2); border:1px solid var(--border);
          color:var(--muted); font-size:1.1rem; cursor:pointer;
          display:flex; align-items:center; justify-content:center; transition:all 0.2s;"
          title="Close">✕</button>
      </div>
    </div>

    <!-- Image -->
    <div style="background:#000; display:flex; align-items:center; justify-content:center; min-height:300px; max-height:70vh; overflow:hidden;">
      <img id="lightbox-img" src="" alt="Full size"
           style="max-width:100%; max-height:70vh; object-fit:contain; display:block;">
    </div>

  </div>
</div>

<style>
@keyframes fadeIn  { from { opacity:0 } to { opacity:1 } }
@keyframes scaleIn { from { opacity:0; transform:scale(0.94) } to { opacity:1; transform:scale(1) } }
</style>

<script>
function openLightbox(src, area) {
  document.getElementById('lightbox-img').src = src;
  document.getElementById('lightbox-title').textContent = area;
  document.getElementById('lightbox-download').href = src;
  const lb = document.getElementById('lightbox');
  lb.style.display = 'flex';
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('lightbox').style.display = 'none';
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if(e.key === 'Escape') closeLightbox(); });
</script>

</body>
</html>