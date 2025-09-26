<?php
include '../includes/auth.php';
if (!is_teacher()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';
$teacher_id = $_SESSION['user_id'];
// Get sections
$sections = $pdo->query('SELECT * FROM sections ORDER BY grade_level, subject, name')->fetchAll();
$selected_section = $_GET['section_id'] ?? '';
$students = [];
if ($selected_section) {
    $students = $pdo->prepare('SELECT * FROM users WHERE section_id = ? AND role = "student"');
    $students->execute([$selected_section]);
    $students = $students->fetchAll();
}
?>
<h2>Student Performance</h2>
<form method="get" class="mb-3">
  <label>Select Section:</label>
  <select name="section_id" class="form-select w-auto d-inline" onchange="this.form.submit()">
    <option value="">Choose...</option>
    <?php foreach ($sections as $s): ?>
      <option value="<?= $s['id'] ?>" <?= $selected_section == $s['id'] ? 'selected' : '' ?>><?= $s['name'] ?> (<?= $s['subject'] ?> G<?= $s['grade_level'] ?>)</option>
    <?php endforeach; ?>
  </select>
</form>
<?php if ($selected_section && $students): ?>
<table class="table table-bordered table-hover">
  <thead class="table-light">
    <tr>
      <th>Student</th><th>Badge</th><th>Score</th><th>Completion Time</th><th>Level</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($students as $stu):
      $progress = $pdo->prepare('SELECT sp.*, b.name AS badge_name FROM student_progress sp LEFT JOIN badges b ON sp.badge_id = b.id WHERE sp.student_id = ? ORDER BY sp.completed_at DESC LIMIT 1');
      $progress->execute([$stu['id']]);
      $progress = $progress->fetch();
    ?>
    <tr>
      <td><?= htmlspecialchars($stu['name']) ?></td>
      <td><?= $progress['badge_name'] ?? '-' ?></td>
      <td><?= $progress['score'] ?? '-' ?></td>
      <td><?= $progress['completion_time'] ? $progress['completion_time'].'s' : '-' ?></td>
      <td><?= $stu['section_id'] ? 'G'.$sections[array_search($stu['section_id'], array_column($sections, 'id'))]['grade_level'] : '-' ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php elseif ($selected_section): ?>
<div class="alert alert-info">No students found in this section.</div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?> 