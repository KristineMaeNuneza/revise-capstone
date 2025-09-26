<?php
include '../includes/auth.php';
if (!is_student()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';
$student_id = $_SESSION['user_id'];
$badges = $pdo->prepare('SELECT b.* FROM student_progress sp JOIN badges b ON sp.badge_id = b.id WHERE sp.student_id = ? AND sp.status = "passed"');
$badges->execute([$student_id]);
$badges = $badges->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>My Badges</h2>
<div class="row">
  <?php foreach ($badges as $b): ?>
    <div class="col-md-3 mb-3">
      <div class="card text-center">
        <img src="../assets/images/<?= htmlspecialchars($b['icon']) ?>" class="card-img-top mx-auto" style="width:80px;height:80px;object-fit:contain;" alt="Badge">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($b['name']) ?></h5>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (empty($badges)): ?>
    <div class="col-12"><div class="alert alert-info">No badges earned yet.</div></div>
  <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?> 