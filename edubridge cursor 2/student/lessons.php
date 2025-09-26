<?php
include '../includes/auth.php';
if (!is_student()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';
$student_id = $_SESSION['user_id'];
$student = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$student->execute([$student_id]);
$student = $student->fetch();

// Get student's sections
$student_sections = $pdo->prepare('SELECT s.* FROM sections s JOIN student_sections ss ON s.id = ss.section_id WHERE ss.student_id = ?');
$student_sections->execute([$student_id]);
$student_sections = $student_sections->fetchAll();

// Get lessons from all student's sections
$section_ids = array_column($student_sections, 'id');
$lessons = [];
if (!empty($section_ids)) {
    $placeholders = str_repeat('?,', count($section_ids) - 1) . '?';
    $lessons_query = $pdo->prepare("SELECT l.*, s.name as section_name FROM lessons l JOIN sections s ON l.section_id = s.id WHERE l.section_id IN ($placeholders) AND l.status = 'approved' ORDER BY l.created_at DESC");
    $lessons_query->execute($section_ids);
    $lessons = $lessons_query->fetchAll();
}
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>My Lessons</h2>

<?php if (empty($student_sections)): ?>
    <div class="alert alert-warning">
        <h5>⚠️ No Sections Assigned</h5>
        <p>You haven't been assigned to any sections yet. Please contact your administrator.</p>
    </div>
<?php else: ?>
    <div class="mb-3">
        <h6>📚 Your Sections:</h6>
        <div class="row">
            <?php foreach ($student_sections as $section): ?>
                <div class="col-md-4 mb-2">
                    <div class="badge-item">
                        <?= htmlspecialchars($section['name']) ?> (<?= $section['subject'] ?> G<?= $section['grade_level'] ?>)
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($lessons)): ?>
        <div class="alert alert-info">
            <h5>📖 No Lessons Available</h5>
            <p>No lessons have been approved for your sections yet. Check back later!</p>
        </div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Lesson Name</th>
                    <th>Section</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lessons as $l):
                    $progress = $pdo->prepare('SELECT * FROM student_progress WHERE student_id = ? AND lesson_id = ?');
                    $progress->execute([$student_id, $l['id']]);
                    $progress = $progress->fetch();
                ?>
                <tr>
                    <td><?= htmlspecialchars($l['name']) ?></td>
                    <td><?= htmlspecialchars($l['section_name']) ?></td>
                    <td><?= $l['subject'] ?></td>
                    <td>
                        <?php if ($progress): ?>
                            <span class="badge bg-success">✅ Completed</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">⏳ Pending</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="take_lesson.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-primary">Take Lesson</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?> 