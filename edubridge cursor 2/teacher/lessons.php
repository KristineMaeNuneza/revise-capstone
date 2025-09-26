<?php
include '../includes/auth.php';
if (!is_teacher()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

$teacher_id = $_SESSION['user_id'];
$lessons = $pdo->prepare('SELECT l.*, s.name AS section_name FROM lessons l JOIN sections s ON l.section_id = s.id WHERE l.created_by = ? ORDER BY l.created_at DESC');
$lessons->execute([$teacher_id]);
$lessons = $lessons->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>My Lessons</h2>
<a href="create_lesson.php" class="btn btn-success mb-3">Create New Lesson</a>
<table class="table table-bordered table-hover">
  <thead class="table-light">
    <tr>
      <th>Lesson Name</th><th>Section</th><th>Subject</th><th>Status</th><th>Notes</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($lessons as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['name']) ?></td>
      <td><?= $l['section_name'] ?></td>
      <td><?= $l['subject'] ?></td>
      <td>
        <?php if ($l['status'] === 'approved'): ?>
          <span class="badge bg-success">Approved</span>
        <?php elseif ($l['status'] === 'pending'): ?>
          <span class="badge bg-warning text-dark">Pending</span>
        <?php else: ?>
          <span class="badge bg-danger">Rejected</span>
        <?php endif; ?>
      </td>
      <td><?= nl2br(htmlspecialchars($l['notes'])) ?></td>
      <td>
        <a href="edit_lesson.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?> 