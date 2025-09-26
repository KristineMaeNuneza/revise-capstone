<?php
include '../includes/auth.php';
if (!is_student()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $screenshot = null;
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['size'] > 0) {
        $screenshot = uniqid('fb_') . '_' . basename($_FILES['screenshot']['name']);
        move_uploaded_file($_FILES['screenshot']['tmp_name'], '../assets/images/' . $screenshot);
    }
    $stmt = $pdo->prepare('INSERT INTO feedback (user_id, role, rating, comment, screenshot) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$_SESSION['user_id'], 'student', $rating, $comment, $screenshot]);
    $msg = 'Feedback submitted!';
}
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>Submit Feedback</h2>
<?php if ($msg): ?><div class="alert alert-success"> <?= $msg ?> </div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="mb-4">
  <div class="mb-3">
    <label class="form-label">Rating</label>
    <select name="rating" class="form-select w-auto" required>
      <option value="">Select</option>
      <?php for ($i=1; $i<=5; $i++): ?>
        <option value="<?= $i ?>"><?= $i ?> Star<?= $i>1?'s':'' ?></option>
      <?php endfor; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Comment</label>
    <textarea name="comment" class="form-control" rows="3"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Screenshot (optional)</label>
    <input type="file" name="screenshot" class="form-control">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
<?php include '../includes/footer.php'; ?> 