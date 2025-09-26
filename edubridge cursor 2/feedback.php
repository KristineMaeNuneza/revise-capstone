<?php
include 'includes/auth.php';
include 'includes/header.php';
require 'config/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $screenshot = null;
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['size'] > 0) {
        $screenshot = uniqid('fb_') . '_' . basename($_FILES['screenshot']['name']);
        move_uploaded_file($_FILES['screenshot']['tmp_name'], 'assets/images/' . $screenshot);
    }
    $stmt = $pdo->prepare('INSERT INTO feedback (user_id, role, rating, comment, screenshot) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$_SESSION['user_id'], $_SESSION['role'], $rating, $comment, $screenshot]);
    $msg = 'Feedback submitted successfully! 🎉';
}
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="text-center mb-4">💬 Submit Feedback</h2>
        <?php if ($msg): ?><div class="alert alert-success text-center"> <?= $msg ?> </div><?php endif; ?>
        
        <div class="card">
            <div class="card-header text-center">
                <h5 class="mb-0">📝 Share Your Thoughts</h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data" class="mb-4">
                    <div class="mb-3">
                        <label class="form-label">⭐ Rating</label>
                        <select name="rating" class="form-select w-auto" required>
                            <option value="">Select Rating</option>
                            <?php for ($i=1; $i<=5; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> Star<?= $i>1?'s':'' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">💭 Comment</label>
                        <textarea name="comment" class="form-control" rows="4" placeholder="Tell us what you think about EduBridge..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">📸 Screenshot (optional)</label>
                        <input type="file" name="screenshot" class="form-control" accept="image/*">
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg">Submit Feedback</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?> 