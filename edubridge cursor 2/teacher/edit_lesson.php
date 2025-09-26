<?php
include '../includes/auth.php';
if (!is_teacher()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';
$teacher_id = $_SESSION['user_id'];
$lesson_id = $_GET['id'] ?? null;
if (!$lesson_id) { echo '<div class="alert alert-danger">Lesson not found.</div>'; include '../includes/footer.php'; exit(); }
$lesson = $pdo->prepare('SELECT * FROM lessons WHERE id = ? AND created_by = ?');
$lesson->execute([$lesson_id, $teacher_id]);
$lesson = $lesson->fetch();
if (!$lesson) { echo '<div class="alert alert-danger">Lesson not found or access denied.</div>'; include '../includes/footer.php'; exit(); }
if ($lesson['status'] === 'approved') { echo '<div class="alert alert-info">Approved lessons cannot be edited.</div>'; include '../includes/footer.php'; exit(); }
$exercise = json_decode($lesson['exercise_data'], true);
$msg = '';
$badges = $pdo->query('SELECT * FROM badges')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $content = $_POST['content'];
    $exercise_type = $_POST['exercise_type'];
    $exercise_data = json_encode($_POST['exercise_data']);
    $badge_id = $_POST['badge_id'] ?? null;
    // Handle badge upload
    if (isset($_FILES['badge_icon']) && $_FILES['badge_icon']['size'] > 0) {
        $icon_name = uniqid('badge_') . '_' . basename($_FILES['badge_icon']['name']);
        move_uploaded_file($_FILES['badge_icon']['tmp_name'], '../assets/images/' . $icon_name);
        $stmt = $pdo->prepare('INSERT INTO badges (name, icon, level_id) VALUES (?, ?, ?)');
        $stmt->execute([$_POST['badge_name'], $icon_name, $lesson['section_id']]);
        $badge_id = $pdo->lastInsertId();
    }
    $stmt = $pdo->prepare('UPDATE lessons SET name=?, content=?, exercise_type=?, exercise_data=?, badge_id=?, status="pending", notes=NULL WHERE id=?');
    $stmt->execute([$name, $content, $exercise_type, $exercise_data, $badge_id, $lesson_id]);
    $msg = 'Lesson updated and resubmitted for approval!';
    // Reload lesson
    $lesson = $pdo->prepare('SELECT * FROM lessons WHERE id = ? AND created_by = ?');
    $lesson->execute([$lesson_id, $teacher_id]);
    $lesson = $lesson->fetch();
    $exercise = json_decode($lesson['exercise_data'], true);
}
?>
<h2>Edit Lesson</h2>
<?php if ($msg): ?><div class="alert alert-success"> <?= $msg ?> </div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">Lesson Name</label>
    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($lesson['name']) ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Lesson Content</label>
    <textarea name="content" class="form-control" rows="3" required><?= htmlspecialchars($lesson['content']) ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Exercise Type</label>
    <select name="exercise_type" class="form-select" id="exType" required onchange="showExerciseFields()">
      <option value="">Select Type</option>
      <option value="multiple_choice" <?= $lesson['exercise_type']=='multiple_choice'?'selected':'' ?>>Multiple Choice</option>
      <option value="matching" <?= $lesson['exercise_type']=='matching'?'selected':'' ?>>Matching Type</option>
      <option value="fill_blank" <?= $lesson['exercise_type']=='fill_blank'?'selected':'' ?>>Fill in the Blanks</option>
      <option value="identification" <?= $lesson['exercise_type']=='identification'?'selected':'' ?>>Identification</option>
      <option value="essay" <?= $lesson['exercise_type']=='essay'?'selected':'' ?>>Essay</option>
    </select>
  </div>
  <div id="exerciseFields"></div>
  <div class="mb-3">
    <label class="form-label">Badge</label>
    <select name="badge_id" class="form-select mb-2">
      <option value="">Select Existing Badge</option>
      <?php foreach ($badges as $b): ?>
        <option value="<?= $b['id'] ?>" <?= $lesson['badge_id']==$b['id']?'selected':'' ?>><?= htmlspecialchars($b['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <div class="mb-2">Or create new badge:</div>
    <input type="text" name="badge_name" class="form-control mb-2" placeholder="Badge Name">
    <input type="file" name="badge_icon" class="form-control">
  </div>
  <button type="submit" class="btn btn-primary">Update & Resubmit</button>
</form>
<script>
function showExerciseFields() {
  var type = document.getElementById('exType').value;
  var html = '';
  <?php $js_ex = json_encode($exercise); ?>
  var ex = <?= $js_ex ?>;
  if (type === 'multiple_choice') {
    html = `<div class='mb-3'><label>Question</label><input type='text' name='exercise_data[question]' class='form-control' value='${ex.question||''}' required></div>
      <div class='mb-3'><label>Choices (comma separated)</label><input type='text' name='exercise_data[choices]' class='form-control' value='${ex.choices||''}' required></div>
      <div class='mb-3'><label>Correct Answer</label><input type='text' name='exercise_data[answer]' class='form-control' value='${ex.answer||''}' required></div>`;
  } else if (type === 'matching') {
    html = `<div class='mb-3'><label>Pairs (format: A1-B1, A2-B2, ...)</label><input type='text' name='exercise_data[pairs]' class='form-control' value='${ex.pairs||''}' required></div>`;
  } else if (type === 'fill_blank') {
    html = `<div class='mb-3'><label>Sentence (use ___ for blank)</label><input type='text' name='exercise_data[sentence]' class='form-control' value='${ex.sentence||''}' required></div>
      <div class='mb-3'><label>Correct Answer</label><input type='text' name='exercise_data[answer]' class='form-control' value='${ex.answer||''}' required></div>`;
  } else if (type === 'identification') {
    html = `<div class='mb-3'><label>Question</label><input type='text' name='exercise_data[question]' class='form-control' value='${ex.question||''}' required></div>
      <div class='mb-3'><label>Correct Answer</label><input type='text' name='exercise_data[answer]' class='form-control' value='${ex.answer||''}' required></div>`;
  } else if (type === 'essay') {
    html = `<div class='mb-3'><label>Essay Prompt</label><input type='text' name='exercise_data[prompt]' class='form-control' value='${ex.prompt||''}' required></div>`;
  }
  document.getElementById('exerciseFields').innerHTML = html;
}
document.addEventListener('DOMContentLoaded', showExerciseFields);
document.getElementById('exType').addEventListener('change', showExerciseFields);
</script>
<?php include '../includes/footer.php'; ?> 