<?php
include '../includes/auth.php';
if (!is_admin()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

// Handle registration
$reg_msg = '';
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $default_password = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    try {
        $stmt->execute([$name, $email, $default_password, $role]);
        $user_id = $pdo->lastInsertId();
        
        // If student, assign to selected sections
        if ($role === 'student' && isset($_POST['sections'])) {
            foreach ($_POST['sections'] as $section_id) {
                $stmt = $pdo->prepare('INSERT INTO student_sections (student_id, section_id) VALUES (?, ?)');
                $stmt->execute([$user_id, $section_id]);
            }
        }
        
        $reg_msg = 'User registered! Default password: password123';
    } catch (PDOException $e) {
        $reg_msg = 'Error: ' . $e->getMessage();
    }
}

// Handle user editing
if (isset($_POST['edit_user'])) {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    $stmt = $pdo->prepare('UPDATE users SET name=?, email=?, role=? WHERE id=?');
    $stmt->execute([$name, $email, $role, $user_id]);
    
    // Update student sections
    if ($role === 'student') {
        // Remove existing sections
        $stmt = $pdo->prepare('DELETE FROM student_sections WHERE student_id=?');
        $stmt->execute([$user_id]);
        
        // Add new sections
        if (isset($_POST['sections'])) {
            foreach ($_POST['sections'] as $section_id) {
                $stmt = $pdo->prepare('INSERT INTO student_sections (student_id, section_id) VALUES (?, ?)');
                $stmt->execute([$user_id, $section_id]);
            }
        }
    }
    
    $reg_msg = 'User updated successfully!';
}

// Handle reset password
if (isset($_POST['reset_pw'])) {
    $uid = $_POST['user_id'];
    $new_pw = password_hash('password123', PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([$new_pw, $uid]);
}

// Handle delete user
if (isset($_POST['delete_user'])) {
    $uid = $_POST['user_id'];
    $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$uid]);
}

// Fetch users with their sections
$users = $pdo->query('SELECT u.*, GROUP_CONCAT(s.name) as section_names FROM users u LEFT JOIN student_sections ss ON u.id = ss.student_id LEFT JOIN sections s ON ss.section_id = s.id GROUP BY u.id ORDER BY u.role, u.name')->fetchAll();

// Fetch sections
$sections = $pdo->query('SELECT * FROM sections ORDER BY grade_level, subject, name')->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>Manage Users</h2>
<?php if ($reg_msg): ?><div class="alert alert-info"> <?= $reg_msg ?> </div><?php endif; ?>

<div class="card mb-4">
  <div class="card-header">Register New User</div>
  <div class="card-body">
    <form method="post" class="row g-2 align-items-end">
      <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
      </div>
      <div class="col-md-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="col-md-2">
        <select name="role" class="form-select" required onchange="toggleSectionField(this.value)">
          <option value="">Role</option>
          <option value="teacher">Teacher</option>
          <option value="student">Student</option>
        </select>
      </div>
      <div class="col-md-3" id="sectionField" style="display:none;">
        <select name="sections[]" class="form-select" multiple>
          <?php foreach ($sections as $sec): ?>
            <option value="<?= $sec['id'] ?>"><?= $sec['name'] ?> (<?= $sec['subject'] ?> G<?= $sec['grade_level'] ?>)</option>
          <?php endforeach; ?>
        </select>
        <small class="text-muted">Hold Ctrl/Cmd to select multiple sections</small>
      </div>
      <div class="col-md-1">
        <button type="submit" name="register" class="btn btn-primary">Register</button>
      </div>
    </form>
    <small class="text-muted">Default password: <b>password123</b></small>
  </div>
</div>

<table class="table table-bordered table-hover">
  <thead class="table-light">
    <tr>
      <th>Name</th><th>Email</th><th>Role</th><th>Sections</th><th>Status</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['name']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><?= ucfirst($u['role']) ?></td>
      <td><?= $u['section_names'] ?? '-' ?></td>
      <td><?= ucfirst($u['status']) ?></td>
      <td>
        <button class="btn btn-sm btn-info" onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)">Edit</button>
        <form method="post" class="d-inline">
          <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
          <button type="submit" name="reset_pw" class="btn btn-sm btn-warning" onclick="return confirm('Reset password to default?')">Reset PW</button>
        </form>
        <form method="post" class="d-inline">
          <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
          <button type="submit" name="delete_user" class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="user_id" id="edit_user_id">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input type="text" name="name" id="edit_name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" id="edit_email" class="form-control" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Role</label>
              <select name="role" id="edit_role" class="form-select" required onchange="toggleEditSectionField(this.value)">
                <option value="teacher">Teacher</option>
                <option value="student">Student</option>
              </select>
            </div>
            <div class="col-md-6" id="editSectionField" style="display:none;">
              <label class="form-label">Sections</label>
              <select name="sections[]" id="edit_sections" class="form-select" multiple>
                <?php foreach ($sections as $sec): ?>
                  <option value="<?= $sec['id'] ?>"><?= $sec['name'] ?> (<?= $sec['subject'] ?> G<?= $sec['grade_level'] ?>)</option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">Hold Ctrl/Cmd to select multiple sections</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="edit_user" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function toggleSectionField(role) {
    const sectionField = document.getElementById('sectionField');
    if (role === 'student') {
        sectionField.style.display = 'block';
    } else {
        sectionField.style.display = 'none';
    }
}

function toggleEditSectionField(role) {
    const sectionField = document.getElementById('editSectionField');
    if (role === 'student') {
        sectionField.style.display = 'block';
    } else {
        sectionField.style.display = 'none';
    }
}

function editUser(user) {
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_name').value = user.name;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('edit_role').value = user.role;
    
    // Show/hide section field based on role
    toggleEditSectionField(user.role);
    
    // Set sections if available
    if (user.section_names) {
        const sections = user.section_names.split(',');
        const select = document.getElementById('edit_sections');
        for (let option of select.options) {
            option.selected = sections.some(section => option.text.includes(section.trim()));
        }
    }
    
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}
</script>

<?php include '../includes/footer.php'; ?> 