<?php
include '../includes/auth.php';
if (!is_admin()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

// Approve lesson
if (isset($_POST['approve'])) {
    $lid = $_POST['lesson_id'];
    $pdo->prepare('UPDATE lessons SET status="approved", approved_by=? WHERE id=?')->execute([$_SESSION['user_id'], $lid]);
}
// Reject lesson
if (isset($_POST['reject'])) {
    $lid = $_POST['lesson_id'];
    $notes = $_POST['notes'];
    $pdo->prepare('UPDATE lessons SET status="rejected", notes=?, approved_by=? WHERE id=?')->execute([$notes, $_SESSION['user_id'], $lid]);
}
// Fetch pending lessons
$lessons = $pdo->query('SELECT l.*, s.name AS section_name, u.name AS teacher_name FROM lessons l JOIN sections s ON l.section_id = s.id JOIN users u ON l.created_by = u.id WHERE l.status = "pending" ORDER BY l.created_at')->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<div class="row justify-content-center">
    <div class="col-md-12">
        <h2 class="text-center mb-4">📋 Approve Lessons</h2>
        
        <?php if (empty($lessons)): ?>
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">🎉 No pending lessons to approve!</h5>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header text-center">
                    <h5 class="mb-0">⏳ Pending Lessons</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>📚 Lesson Name</th>
                                    <th>👥 Section</th>
                                    <th>📖 Subject</th>
                                    <th>👨‍🏫 Teacher</th>
                                    <th>📅 Submitted</th>
                                    <th>📝 Previous Notes</th>
                                    <th>⚡ Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lessons as $l): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($l['name']) ?></strong></td>
                                    <td><?= $l['section_name'] ?></td>
                                    <td><?= $l['subject'] ?></td>
                                    <td><?= $l['teacher_name'] ?></td>
                                    <td><?= date('M d, Y', strtotime($l['created_at'])) ?></td>
                                    <td>
                                        <?php if ($l['notes']): ?>
                                            <span class="badge bg-warning text-dark" data-bs-toggle="tooltip" title="<?= htmlspecialchars($l['notes']) ?>">
                                                📝 Has Notes
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="lesson_id" value="<?= $l['id'] ?>">
                                                <button type="submit" name="approve" class="btn btn-success btn-sm" onclick="return confirm('Approve this lesson?')">
                                                    ✅ Approve
                                                </button>
                                            </form>
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $l['id'] ?>">
                                                ❌ Reject
                                            </button>
                                        </div>
                                        
                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal<?= $l['id'] ?>" tabindex="-1" aria-labelledby="rejectModalLabel<?= $l['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="post">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="rejectModalLabel<?= $l['id'] ?>">
                                                                ❌ Reject Lesson: <?= htmlspecialchars($l['name']) ?>
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="lesson_id" value="<?= $l['id'] ?>">
                                                            
                                                            <?php if ($l['notes']): ?>
                                                                <div class="alert alert-info mb-3">
                                                                    <strong>📝 Previous Notes:</strong><br>
                                                                    <?= nl2br(htmlspecialchars($l['notes'])) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <div class="mb-3">
                                                                <label for="notes<?= $l['id'] ?>" class="form-label">📝 Notes (reason for rejection):</label>
                                                                <textarea name="notes" id="notes<?= $l['id'] ?>" class="form-control" rows="4" required placeholder="Please provide feedback for the teacher..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" name="reject" class="btn btn-danger">Reject Lesson</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
})
</script>

<?php include '../includes/footer.php'; ?> 