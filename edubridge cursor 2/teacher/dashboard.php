<?php
include '../includes/auth.php';
if (!is_teacher()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

$teacher_id = $_SESSION['user_id'];
$teacher = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$teacher->execute([$teacher_id]);
$teacher = $teacher->fetch();

// Get teacher's lesson stats
$total_lessons = $pdo->prepare('SELECT COUNT(*) as total FROM lessons WHERE created_by = ?');
$total_lessons->execute([$teacher_id]);
$total_lessons = $total_lessons->fetch()['total'];

$approved_lessons = $pdo->prepare('SELECT COUNT(*) as approved FROM lessons WHERE created_by = ? AND status = "approved"');
$approved_lessons->execute([$teacher_id]);
$approved_lessons = $approved_lessons->fetch()['approved'];

$pending_lessons = $pdo->prepare('SELECT COUNT(*) as pending FROM lessons WHERE created_by = ? AND status = "pending"');
$pending_lessons->execute([$teacher_id]);
$pending_lessons = $pending_lessons->fetch()['pending'];

$rejected_lessons = $pdo->prepare('SELECT COUNT(*) as rejected FROM lessons WHERE created_by = ? AND status = "rejected"');
$rejected_lessons->execute([$teacher_id]);
$rejected_lessons = $rejected_lessons->fetch()['rejected'];

// Get recent lessons
$recent_lessons = $pdo->prepare('SELECT l.*, s.name as section_name FROM lessons l JOIN sections s ON l.section_id = s.id WHERE l.created_by = ? ORDER BY l.created_at DESC LIMIT 5');
$recent_lessons->execute([$teacher_id]);
$recent_lessons = $recent_lessons->fetchAll();

// Get current time for greeting
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good morning";
} elseif ($hour < 17) {
    $greeting = "Good afternoon";
} else {
    $greeting = "Good evening";
}
?>
<div class="row">
    <!-- Sidebar -->
    <div class="col-md-4 mb-4">
        <div class="sidebar">
            <h4 class="text-center mb-4">📊 Lesson Stats</h4>
            
            <!-- Lesson Status -->
            <div class="mb-4">
                <h6>📚 Lesson Status</h6>
                <div class="mb-2">
                    <small class="text-muted">Approved:</small>
                    <div class="badge-item"><?= $approved_lessons ?> Lessons</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Pending:</small>
                    <div class="badge-item" style="background: linear-gradient(45deg, #ffc107, #ffca2c);"><?= $pending_lessons ?> Lessons</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Rejected:</small>
                    <div class="badge-item" style="background: linear-gradient(45deg, #dc3545, #e74c3c);"><?= $rejected_lessons ?> Lessons</div>
                </div>
            </div>
            
            <!-- Total Lessons -->
            <div class="mb-4">
                <h6>📖 Total Lessons Created</h6>
                <div class="badge-item">
                    <?= $total_lessons ?> Lessons
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div>
                <h6>⚡ Quick Actions</h6>
                <div class="d-grid gap-2">
                    <a href="lessons.php" class="btn btn-outline-primary btn-sm">📖 My Lessons</a>
                    <a href="create_lesson.php" class="btn btn-outline-primary btn-sm">➕ Create Lesson</a>
                    <a href="badges.php" class="btn btn-outline-primary btn-sm">🏆 Manage Badges</a>
                    <a href="view_performance.php" class="btn btn-outline-primary btn-sm">📊 Student Performance</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2 class="mb-3"><?= $greeting ?>, <?= htmlspecialchars($teacher['name']) ?>! 👋</h2>
                <p class="lead">Welcome to your teaching dashboard. Keep inspiring your students!</p>
                
                <div class="row mt-4">
                    <div class="col-md-4 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-success"><?= $approved_lessons ?></h3>
                                <p class="mb-0">Approved Lessons</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-warning"><?= $pending_lessons ?></h3>
                                <p class="mb-0">Pending Review</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-danger"><?= $rejected_lessons ?></h3>
                                <p class="mb-0">Needs Revision</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Lessons -->
                <div class="mt-4">
                    <h5>📝 Recent Lessons</h5>
                    <?php if (empty($recent_lessons)): ?>
                        <div class="text-muted text-center">No lessons created yet</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($recent_lessons as $lesson): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($lesson['name']) ?></h6>
                                        <small class="text-muted"><?= $lesson['section_name'] ?> • <?= $lesson['subject'] ?></small>
                                    </div>
                                    <span class="badge <?php 
                                        if ($lesson['status'] === 'approved') echo 'bg-success';
                                        elseif ($lesson['status'] === 'pending') echo 'bg-warning';
                                        else echo 'bg-danger';
                                    ?> rounded-pill">
                                        <?= ucfirst($lesson['status']) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="text-center mt-4">
                    <a href="create_lesson.php" class="btn btn-primary btn-lg">Create New Lesson! 📚</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?> 