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

// Get student's progress stats
$total_lessons = 0;
$completed_lessons = 0;
$progress_percentage = 0;

if (!empty($student_sections)) {
    $section_ids = array_column($student_sections, 'id');
    $placeholders = str_repeat('?,', count($section_ids) - 1) . '?';
    
    $total_lessons_query = $pdo->prepare("SELECT COUNT(*) as total FROM lessons WHERE section_id IN ($placeholders) AND status = 'approved'");
    $total_lessons_query->execute($section_ids);
    $total_lessons = $total_lessons_query->fetch()['total'];
    
    $completed_lessons_query = $pdo->prepare('SELECT COUNT(*) as completed FROM student_progress WHERE student_id = ? AND status = "passed"');
    $completed_lessons_query->execute([$student_id]);
    $completed_lessons = $completed_lessons_query->fetch()['completed'];
    
    $progress_percentage = $total_lessons > 0 ? round(($completed_lessons / $total_lessons) * 100) : 0;
}

// Get recent badges
$recent_badges = $pdo->prepare('SELECT b.* FROM student_progress sp JOIN badges b ON sp.badge_id = b.id WHERE sp.student_id = ? AND sp.status = "passed" ORDER BY sp.completed_at DESC LIMIT 3');
$recent_badges->execute([$student_id]);
$recent_badges = $recent_badges->fetchAll();

// Get XP/score
$total_score = $pdo->prepare('SELECT SUM(score) as total FROM student_progress WHERE student_id = ?');
$total_score->execute([$student_id]);
$total_score = $total_score->fetch()['total'] ?? 0;

// Get current time for greeting
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good morning";
} elseif ($hour < 17) {
    $greeting = "Good afternoon";
} else {
    $greeting = "Good evening";
}

// Get section info for greeting (use first section if available)
$section_info = !empty($student_sections) ? $student_sections[0] : null;
?>
<div class="row">
    <!-- Sidebar -->
    <div class="col-md-4 mb-4">
        <div class="sidebar">
            <h4 class="text-center mb-4">📊 My Progress</h4>
            
            <!-- Progress Bar -->
            <div class="mb-4">
                <h6>📚 Lesson Progress</h6>
                <div class="progress mb-2">
                    <div class="progress-bar" role="progressbar" style="width: <?= $progress_percentage ?>%" aria-valuenow="<?= $progress_percentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted"><?= $completed_lessons ?> of <?= $total_lessons ?> lessons completed (<?= $progress_percentage ?>%)</small>
            </div>
            
            <!-- XP Score -->
            <div class="mb-4">
                <h6>⭐ Total XP</h6>
                <div class="badge-item">
                    <?= $total_score ?> Points
                </div>
            </div>
            
            <!-- Recent Badges -->
            <div class="mb-4">
                <h6>🏆 Recent Badges</h6>
                <?php if (empty($recent_badges)): ?>
                    <div class="text-muted text-center">No badges earned yet</div>
                <?php else: ?>
                    <?php foreach ($recent_badges as $badge): ?>
                        <div class="badge-item">
                            <?= htmlspecialchars($badge['name']) ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Quick Actions -->
            <div>
                <h6>⚡ Quick Actions</h6>
                <div class="d-grid gap-2">
                    <a href="lessons.php" class="btn btn-outline-primary btn-sm">📖 My Lessons</a>
                    <a href="badges.php" class="btn btn-outline-primary btn-sm">🏆 All Badges</a>
                    <a href="leaderboard.php" class="btn btn-outline-primary btn-sm">🏆 Leaderboard</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2 class="mb-3"><?= $greeting ?>, <?= htmlspecialchars($student['name']) ?>! 👋</h2>
                <?php if ($section_info): ?>
                    <p class="lead">Welcome to your learning dashboard. You're doing great in <?= $section_info['subject'] ?> Grade <?= $section_info['grade_level'] ?>!</p>
                <?php else: ?>
                    <p class="lead">Welcome to your learning dashboard! You haven't been assigned to any sections yet.</p>
                <?php endif; ?>
                
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-primary"><?= $completed_lessons ?></h3>
                                <p class="mb-0">Lessons Completed</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-success"><?= count($recent_badges) ?></h3>
                                <p class="mb-0">Badges Earned</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="lessons.php" class="btn btn-primary btn-lg">Start Learning! 📚</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?> 