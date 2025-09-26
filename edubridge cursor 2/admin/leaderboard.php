<?php
include '../includes/auth.php';
if (!is_admin()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

$grade_filter = $_GET['grade'] ?? '';
$subject_filter = $_GET['subject'] ?? '';
$section_filter = $_GET['section_id'] ?? '';

// Get all sections with filters
$where_conditions = [];
$params = [];

if ($grade_filter) {
    $where_conditions[] = 's.grade_level = ?';
    $params[] = $grade_filter;
}

if ($subject_filter) {
    $where_conditions[] = 's.subject = ?';
    $params[] = $subject_filter;
}

if ($section_filter) {
    $where_conditions[] = 's.id = ?';
    $params[] = $section_filter;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$sections_query = "SELECT s.*, 
    (SELECT COUNT(DISTINCT sp.student_id) FROM student_progress sp JOIN lessons l ON sp.lesson_id = l.id WHERE l.section_id = s.id) as active_students,
    (SELECT SUM(sp.score) FROM student_progress sp JOIN lessons l ON sp.lesson_id = l.id WHERE l.section_id = s.id) as total_xp
    FROM sections s $where_clause ORDER BY s.grade_level, s.subject, s.name";
$sections_stmt = $pdo->prepare($sections_query);
$sections_stmt->execute($params);
$sections = $sections_stmt->fetchAll();

// Get leaderboard data for selected section
$leaderboard = [];
if ($section_filter) {
    $leaderboard_query = $pdo->prepare('SELECT u.name, SUM(sp.score) as xp, COUNT(sp.id) as lessons_completed 
        FROM student_progress sp 
        JOIN lessons l ON sp.lesson_id = l.id 
        JOIN users u ON sp.student_id = u.id 
        WHERE l.section_id = ? 
        GROUP BY sp.student_id 
        ORDER BY xp DESC');
    $leaderboard_query->execute([$section_filter]);
    $leaderboard = $leaderboard_query->fetchAll();
}

// Get unique grade levels and subjects for filters
$grades = $pdo->query('SELECT DISTINCT grade_level FROM sections ORDER BY grade_level')->fetchAll();
$subjects = $pdo->query('SELECT DISTINCT subject FROM sections ORDER BY subject')->fetchAll();
$all_sections = $pdo->query('SELECT * FROM sections ORDER BY grade_level, subject, name')->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>🏆 Admin Leaderboard</h2>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">🔍 Filter Options</h5>
    </div>
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">📚 Grade Level</label>
                <select name="grade" class="form-select">
                    <option value="">All Grades</option>
                    <?php foreach ($grades as $grade): ?>
                        <option value="<?= $grade['grade_level'] ?>" <?= $grade_filter == $grade['grade_level'] ? 'selected' : '' ?>>
                            Grade <?= $grade['grade_level'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">📖 Subject</label>
                <select name="subject" class="form-select">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= $subject['subject'] ?>" <?= $subject_filter == $subject['subject'] ? 'selected' : '' ?>>
                            <?= $subject['subject'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">🏫 Section</label>
                <select name="section_id" class="form-select">
                    <option value="">All Sections</option>
                    <?php foreach ($all_sections as $section): ?>
                        <option value="<?= $section['id'] ?>" <?= $section_filter == $section['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($section['name']) ?> (<?= $section['subject'] ?> G<?= $section['grade_level'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center">
                <h5 class="mb-0">📊 Section Overview</h5>
            </div>
            <div class="card-body">
                <?php if (empty($sections)): ?>
                    <div class="text-center text-muted">
                        <p>No sections found with the selected filters.</p>
                    </div>
                <?php else: ?>
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>🏫 Section</th>
                                <th>📚 Grade</th>
                                <th>📖 Subject</th>
                                <th>👥 Active Students</th>
                                <th>⭐ Total XP</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sections as $section): ?>
                            <tr>
                                <td><?= htmlspecialchars($section['name']) ?></td>
                                <td>Grade <?= $section['grade_level'] ?></td>
                                <td><?= $section['subject'] ?></td>
                                <td><?= $section['active_students'] ?? 0 ?></td>
                                <td><strong><?= $section['total_xp'] ?? 0 ?></strong></td>
                                <td>
                                    <a href="?section_id=<?= $section['id'] ?>&grade=<?= $grade_filter ?>&subject=<?= $subject_filter ?>" 
                                       class="btn btn-sm btn-info">View Details</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <?php if ($section_filter && !empty($leaderboard)): ?>
            <div class="card">
                <div class="card-header text-center">
                    <h5 class="mb-0">🏆 Top Performers</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Student</th>
                                <th>XP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rank = 1; foreach (array_slice($leaderboard, 0, 10) as $row): ?>
                            <tr>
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
        <?php elseif ($section_filter): ?>
            <div class="card">
                <div class="card-body text-center">
                    <p class="text-muted">No student data available for this section.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?> 