<?php
include '../includes/auth.php';
if (!is_student()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';
$student_id = $_SESSION['user_id'];
$lesson_id = $_GET['id'] ?? null;
if (!$lesson_id) { echo '<div class="alert alert-danger">Lesson not found.</div>'; include '../includes/footer.php'; exit(); }
$lesson = $pdo->prepare('SELECT l.*, b.name AS badge_name, b.icon FROM lessons l LEFT JOIN badges b ON l.badge_id = b.id WHERE l.id = ?');
$lesson->execute([$lesson_id]);
$lesson = $lesson->fetch();
if (!$lesson) { echo '<div class="alert alert-danger">Lesson not found.</div>'; include '../includes/footer.php'; exit(); }
$exercise = json_decode($lesson['exercise_data'], true);
$msg = '';
$already_done = $pdo->prepare('SELECT * FROM student_progress WHERE student_id = ? AND lesson_id = ?');
$already_done->execute([$student_id, $lesson_id]);
$already_done = $already_done->fetch();
if ($already_done) {
    echo '<div class="alert alert-success">You have already completed this lesson.</div>';
    include '../includes/footer.php';
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $max = 1;
    $start = $_POST['start_time'];
    $end = time();
    $time_taken = $end - $start;
    $status = 'failed';
    $badge_id = null;
    // Evaluate answer
    if ($lesson['exercise_type'] === 'multiple_choice') {
        $score = (strtolower(trim($_POST['answer'])) == strtolower(trim($exercise['answer']))) ? 1 : 0;
    } elseif ($lesson['exercise_type'] === 'matching') {
        $score = (strtolower(trim($_POST['answer'])) == strtolower(trim($exercise['pairs']))) ? 1 : 0;
    } elseif ($lesson['exercise_type'] === 'fill_blank') {
        $score = (strtolower(trim($_POST['answer'])) == strtolower(trim($exercise['answer']))) ? 1 : 0;
    } elseif ($lesson['exercise_type'] === 'identification') {
        $score = (strtolower(trim($_POST['answer'])) == strtolower(trim($exercise['answer']))) ? 1 : 0;
    } elseif ($lesson['exercise_type'] === 'essay') {
        $score = 1; // Essays are always passed for prototype
    }
    $percent = ($score / $max) * 100;
    if ($percent >= 75) {
        $status = 'passed';
        $badge_id = $lesson['badge_id'];
        $msg = '<div class="alert alert-success">Congratulations! You passed and earned a badge!</div>';
    } else {
        $msg = '<div class="alert alert-danger">You did not pass. Please review the lesson and try again.</div>';
    }
    $stmt = $pdo->prepare('INSERT INTO student_progress (student_id, lesson_id, score, completion_time, badge_id, status) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$student_id, $lesson_id, $score, $time_taken, $badge_id, $status]);
    if ($status === 'passed') {
        echo $msg;
        include '../includes/footer.php';
        exit();
    } else {
        echo $msg;
        echo '<a href="take_lesson.php?id='.$lesson_id.'" class="btn btn-warning">Review Lesson</a>';
        include '../includes/footer.php';
        exit();
    }
}
?>
<h2><?= htmlspecialchars($lesson['name']) ?></h2>
<div class="mb-3"><b>Content:</b><br><?= nl2br(htmlspecialchars($lesson['content'])) ?></div>
<form method="post">
  <input type="hidden" name="start_time" value="<?= time() ?>">
  <?php if ($lesson['exercise_type'] === 'multiple_choice'): ?>
    <div class="mb-3"><b>Question:</b> <?= htmlspecialchars($exercise['question']) ?></div>
    <div class="mb-3">
      <?php $choices = explode(',', $exercise['choices']); foreach ($choices as $c): ?>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="answer" value="<?= trim($c) ?>" required>
          <label class="form-check-label"> <?= htmlspecialchars($c) ?> </label>
        </div>
      <?php endforeach; ?>
    </div>
  <?php elseif ($lesson['exercise_type'] === 'matching'): ?>
    <div class="mb-3"><b>Pairs:</b> <?= htmlspecialchars($exercise['pairs']) ?></div>
    <div class="mb-3">
      <label>Enter all pairs as shown above:</label>
      <input type="text" name="answer" class="form-control" required>
    </div>
  <?php elseif ($lesson['exercise_type'] === 'fill_blank'): ?>
    <div class="mb-3"><b>Sentence:</b> <?= htmlspecialchars($exercise['sentence']) ?></div>
    <div class="mb-3">
      <label>Fill in the blank:</label>
      <input type="text" name="answer" class="form-control" required>
    </div>
  <?php elseif ($lesson['exercise_type'] === 'identification'): ?>
    <div class="mb-3"><b>Question:</b> <?= htmlspecialchars($exercise['question']) ?></div>
    <div class="mb-3">
      <label>Your Answer:</label>
      <input type="text" name="answer" class="form-control" required>
    </div>
  <?php elseif ($lesson['exercise_type'] === 'essay'): ?>
    <div class="mb-3"><b>Essay Prompt:</b> <?= htmlspecialchars($exercise['prompt']) ?></div>
    <div class="mb-3">
      <label>Your Answer:</label>
      <textarea name="answer" class="form-control" rows="4" required></textarea>
    </div>
  <?php endif; ?>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
<?php include '../includes/footer.php'; ?> 