<?php
include '../includes/auth.php';
if (!is_admin()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

$feedbacks = $pdo->query('SELECT f.*, u.name, u.role FROM feedback f JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC')->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>Feedback</h2>
<table class="table table-bordered table-hover">
  <thead class="table-light">
    <tr>
      <th>User</th><th>Role</th><th>Rating</th><th>Comment</th><th>Screenshot</th><th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($feedbacks as $f): ?>
    <tr>
      <td><?= htmlspecialchars($f['name']) ?></td>
      <td><?= ucfirst($f['role']) ?></td>
      <td>
        <?php for ($i=1; $i<=5; $i++): ?>
          <span class="text-warning">&#9733;</span>
        <?php endfor; ?>
        (<?= $f['rating'] ?>)
      </td>
      <td><?= nl2br(htmlspecialchars($f['comment'])) ?></td>
      <td>
        <?php if ($f['screenshot']): ?>
          <a href="../assets/images/<?= htmlspecialchars($f['screenshot']) ?>" target="_blank">View</a>
        <?php else: ?>-
        <?php endif; ?>
      </td>
      <td><?= $f['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?> 