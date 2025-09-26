<?php
include '../includes/auth.php';
if (!is_admin()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

// Get stats
$total_users = $pdo->query('SELECT COUNT(*) as count FROM users')->fetch()['count'];
$total_lessons = $pdo->query('SELECT COUNT(*) as count FROM lessons')->fetch()['count'];
$pending_lessons = $pdo->query('SELECT COUNT(*) as count FROM lessons WHERE status = "pending"')->fetch()['count'];
$total_sections = $pdo->query('SELECT COUNT(*) as count FROM sections')->fetch()['count'];

// Get recent feedback
$recent_feedback = $pdo->query('SELECT f.*, u.name FROM feedback f JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC LIMIT 5')->fetchAll();
?>
<h2>Admin Dashboard</h2>
<div class="row g-3">
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h3 class="text-primary"><?= $total_users ?></h3>
        <p class="mb-0">Total Users</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h3 class="text-success"><?= $total_lessons ?></h3>
        <p class="mb-0">Total Lessons</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h3 class="text-warning"><?= $pending_lessons ?></h3>
        <p class="mb-0">Pending Lessons</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h3 class="text-info"><?= $total_sections ?></h3>
        <p class="mb-0">Total Sections</p>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">Quick Actions</div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <a href="users.php" class="btn btn-outline-primary w-100">👥 Manage Users</a>
          </div>
          <div class="col-md-6">
            <a href="sections.php" class="btn btn-outline-primary w-100">🏫 Manage Sections</a>
          </div>
          <div class="col-md-6">
            <a href="lessons.php" class="btn btn-outline-primary w-100">📚 Review Lessons</a>
          </div>
          <div class="col-md-6">
            <a href="leaderboard.php" class="btn btn-outline-primary w-100">🏆 View Leaderboard</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">Recent Feedback</div>
      <div class="card-body">
        <?php if (empty($recent_feedback)): ?>
          <p class="text-muted">No feedback yet.</p>
        <?php else: ?>
          <?php foreach ($recent_feedback as $fb): ?>
            <div class="mb-2 p-2 border rounded">
              <div class="d-flex justify-content-between">
                <strong><?= htmlspecialchars($fb['name']) ?></strong>
                <span class="badge bg-primary"><?= $fb['rating'] ?>⭐</span>
              </div>
              <small class="text-muted"><?= $fb['role'] ?></small>
              <p class="mb-0 small"><?= htmlspecialchars(substr($fb['comment'], 0, 50)) ?>...</p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?> 