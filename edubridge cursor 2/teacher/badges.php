<?php
include '../includes/auth.php';
if (!is_teacher()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

$teacher_id = $_SESSION['user_id'];
$msg = '';

// Handle add badge
if (isset($_POST['add_badge'])) {
    $name = $_POST['name'];
    $level_id = $_POST['level_id'];
    $icon = null;
    
    if (isset($_FILES['icon']) && $_FILES['icon']['size'] > 0) {
        $icon = uniqid('badge_') . '_' . basename($_FILES['icon']['name']);
        move_uploaded_file($_FILES['icon']['tmp_name'], '../assets/images/' . $icon);
    }
    
    $stmt = $pdo->prepare('INSERT INTO badges (name, icon, level_id, created_by) VALUES (?, ?, ?, ?)');
    try {
        $stmt->execute([$name, $icon, $level_id, $teacher_id]);
        $msg = 'Badge created successfully! 🏆';
    } catch (PDOException $e) {
        $msg = 'Error: ' . $e->getMessage();
    }
}

// Handle edit badge
if (isset($_POST['edit_badge'])) {
    $badge_id = $_POST['badge_id'];
    $name = $_POST['name'];
    $level_id = $_POST['level_id'];
    $icon = $_POST['current_icon'];
    
    if (isset($_FILES['icon']) && $_FILES['icon']['size'] > 0) {
        $icon = uniqid('badge_') . '_' . basename($_FILES['icon']['name']);
        move_uploaded_file($_FILES['icon']['tmp_name'], '../assets/images/' . $icon);
    }
    
    $stmt = $pdo->prepare('UPDATE badges SET name=?, icon=?, level_id=? WHERE id=? AND created_by=?');
    try {
        $stmt->execute([$name, $icon, $level_id, $badge_id, $teacher_id]);
        $msg = 'Badge updated successfully! 🏆';
    } catch (PDOException $e) {
        $msg = 'Error: ' . $e->getMessage();
    }
}

// Handle delete badge
if (isset($_POST['delete_badge'])) {
    $badge_id = $_POST['badge_id'];
    $stmt = $pdo->prepare('DELETE FROM badges WHERE id=? AND created_by=?');
    $stmt->execute([$badge_id, $teacher_id]);
    $msg = 'Badge deleted successfully!';
}

// Fetch teacher's badges
$badges = $pdo->prepare('SELECT * FROM badges WHERE created_by = ? ORDER BY created_at DESC');
$badges->execute([$teacher_id]);
$badges = $badges->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>🏆 Manage Badges</h2>
<?php if ($msg): ?><div class="alert alert-success text-center"><?= $msg ?></div><?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header text-center">
                <h5 class="mb-0">➕ Create New Badge</h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">🏆 Badge Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">📊 Level ID</label>
                        <input type="number" name="level_id" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">🖼️ Badge Icon</label>
                        <input type="file" name="icon" class="form-control" accept="image/*" required>
                        <small class="text-muted">Upload an image for the badge</small>
                    </div>
                    <button type="submit" name="add_badge" class="btn btn-primary w-100">Create Badge</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center">
                <h5 class="mb-0">📋 My Badges</h5>
            </div>
            <div class="card-body">
                <?php if (empty($badges)): ?>
                    <div class="text-center text-muted">
                        <p>No badges created yet. Create your first badge!</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($badges as $badge): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <img src="../assets/images/<?= htmlspecialchars($badge['icon']) ?>" 
                                             class="mb-3" style="width:80px;height:80px;object-fit:contain;" 
                                             alt="Badge">
                                        <h6><?= htmlspecialchars($badge['name']) ?></h6>
                                        <small class="text-muted">Level <?= $badge['level_id'] ?></small>
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-info" onclick="editBadge(<?= htmlspecialchars(json_encode($badge)) ?>)">Edit</button>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="badge_id" value="<?= $badge['id'] ?>">
                                                <button type="submit" name="delete_badge" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Delete this badge?')">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Badge Modal -->
<div class="modal fade" id="editBadgeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Badge</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="badge_id" id="edit_badge_id">
                    <input type="hidden" name="current_icon" id="edit_current_icon">
                    <div class="mb-3">
                        <label class="form-label">🏆 Badge Name</label>
                        <input type="text" name="name" id="edit_badge_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">📊 Level ID</label>
                        <input type="number" name="level_id" id="edit_badge_level" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">🖼️ Badge Icon</label>
                        <input type="file" name="icon" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current icon</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Current Icon:</label>
                        <img id="edit_badge_icon_preview" src="" style="width:60px;height:60px;object-fit:contain;" alt="Current Badge">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_badge" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editBadge(badge) {
    document.getElementById('edit_badge_id').value = badge.id;
    document.getElementById('edit_badge_name').value = badge.name;
    document.getElementById('edit_badge_level').value = badge.level_id;
    document.getElementById('edit_current_icon').value = badge.icon;
    document.getElementById('edit_badge_icon_preview').src = '../assets/images/' + badge.icon;
    
    new bootstrap.Modal(document.getElementById('editBadgeModal')).show();
}
</script>

<?php include '../includes/footer.php'; ?> 