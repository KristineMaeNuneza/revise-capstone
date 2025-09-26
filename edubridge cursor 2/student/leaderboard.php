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

$selected_section = $_GET['section_id'] ?? '';
$leaderboard = [];

if ($selected_section && !empty($student_sections)) {
    // Verify student has access to this section
    $has_access = false;
    foreach ($student_sections as $section) {
        if ($section['id'] == $selected_section) {
            $has_access = true;
            break;
        }
    }
    
    if ($has_access) {
        $xp = $pdo->prepare('SELECT u.name, SUM(sp.score) as xp FROM student_progress sp JOIN lessons l ON sp.lesson_id = l.id JOIN users u ON sp.student_id = u.id WHERE l.section_id = ? GROUP BY sp.student_id ORDER BY xp DESC');
        $xp->execute([$selected_section]);
        $leaderboard = $xp->fetchAll();
    }
}

// If no section selected, default to first section
if (empty($selected_section) && !empty($student_sections)) {
    $selected_section = $student_sections[0]['id'];
    $xp = $pdo->prepare('SELECT u.name, SUM(sp.score) as xp FROM student_progress sp JOIN lessons l ON sp.lesson_id = l.id JOIN users u ON sp.student_id = u.id WHERE l.section_id = ? GROUP BY sp.student_id ORDER BY xp DESC');
    $xp->execute([$selected_section]);
    $leaderboard = $xp->fetchAll();
}
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>🏆 Section Leaderboard</h2>

<?php if (empty($student_sections)): ?>
    <div class="alert alert-warning">
        <h5>⚠️ No Sections Assigned</h5>
        <p>You haven't been assigned to any sections yet. Please contact your administrator.</p>
    </div>
<?php else: ?>
    <form method="get" class="mb-3">
        <label class="form-label">📚 Select Section:</label>
        <select name="section_id" class="form-select w-auto d-inline" onchange="this.form.submit()">
            <?php foreach ($student_sections as $section): ?>
                <option value="<?= $section['id'] ?>" <?= $selected_section == $section['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($section['name']) ?> (<?= $section['subject'] ?> G<?= $section['grade_level'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if (!empty($leaderboard)): ?>
        <div class="card">
            <div class="card-header text-center">
                <h5 class="mb-0">🏆 Top Performers</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>🏅 Rank</th>
                            <th>👤 Student</th>
                            <th>⭐ XP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1; foreach ($leaderboard as $row): ?>
                        <tr <?= $row['name'] === $student['name'] ? 'class="table-warning"' : '' ?>>
                            <td>
                                <?php if ($rank == 1): ?>🥇
                                <?php elseif ($rank == 2): ?>🥈
                                <?php elseif ($rank == 3): ?>🥉
                                <?php else: ?>#<?= $rank ?>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><strong><?= $row['xp'] ?></strong></td>
                        </tr>
                        <?php $rank++; endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <h5>📊 No Data Yet</h5>
            <p>No students have completed lessons in this section yet. Be the first to earn XP!</p>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?> 