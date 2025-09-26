<?php
include '../includes/auth.php';
if (!is_admin()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

// Handle add section
$sec_msg = '';
if (isset($_POST['add_section'])) {
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $grade = $_POST['grade_level'];
    $stmt = $pdo->prepare('INSERT INTO sections (name, subject, grade_level) VALUES (?, ?, ?)');
    try {
        $stmt->execute([$name, $subject, $grade]);
        $sec_msg = 'Section added!';
    } catch (PDOException $e) {
        $sec_msg = 'Error: ' . $e->getMessage();
    }
}

// Handle edit section
if (isset($_POST['edit_section'])) {
    $section_id = $_POST['section_id'];
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $grade = $_POST['grade_level'];
    $stmt = $pdo->prepare('UPDATE sections SET name=?, subject=?, grade_level=? WHERE id=?');
    try {
        $stmt->execute([$name, $subject, $grade, $section_id]);
        $sec_msg = 'Section updated!';
    } catch (PDOException $e) {
        $sec_msg = 'Error: ' . $e->getMessage();
    }
}

// Handle delete section
if (isset($_POST['delete_section'])) {
    $sid = $_POST['section_id'];
    $pdo->prepare('DELETE FROM sections WHERE id=?')->execute([$sid]);
}

// Fetch sections
$sections = $pdo->query('SELECT * FROM sections ORDER BY grade_level, subject, name')->fetchAll();
?>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h2>Manage Sections</h2>
<?php if ($sec_msg): ?><div class="alert alert-info"> <?= $sec_msg ?> </div><?php endif; ?>

<div class="card mb-4">
  <div class="card-header">Add New Section</div>
  <div class="card-body">
    <form method="post" class="row g-2 align-items-end">
      <div class="col-md-4">
        <input type="text" name="name" class="form-control" placeholder="Section Name" required>
      </div>
      <div class="col-md-3">
        <select name="subject" class="form-select" required>
          <option value="">Subject</option>
          <option value="English">English</option>
          <option value="Math">Math</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="grade_level" class="form-select" required>
          <option value="">Grade Level</option>
          <?php for ($g=1; $g<=6; $g++): ?>
            <option value="<?= $g ?>">Grade <?= $g ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" name="add_section" class="btn btn-primary">Add</button>
      </div>
    </form>
  </div>
</div>

<table class="table table-bordered table-hover">
  <thead class="table-light">
    <tr>
      <th>Name</th><th>Subject</th><th>Grade</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($sections as $s): ?>
    <tr>
      <td><?= htmlspecialchars($s['name']) ?></td>
      <td><?= $s['subject'] ?></td>
      <td><?= $s['grade_level'] ?></td>
      <td>
        <button class="btn btn-sm btn-info" onclick="editSection(<?= htmlspecialchars(json_encode($s)) ?>)">Edit</button>
        <form method="post" class="d-inline">
          <input type="hidden" name="section_id" value="<?= $s['id'] ?>">
          <button type="submit" name="delete_section" class="btn btn-sm btn-danger" onclick="return confirm('Delete section?')">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- Edit Section Modal -->
<div class="modal fade" id="editSectionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Edit Section</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="section_id" id="edit_section_id">
          <div class="mb-3">
            <label class="form-label">Section Name</label>
            <input type="text" name="name" id="edit_section_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Subject</label>
            <select name="subject" id="edit_section_subject" class="form-select" required>
              <option value="English">English</option>
              <option value="Math">Math</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Grade Level</label>
            <select name="grade_level" id="edit_section_grade" class="form-select" required>
              <?php for ($g=1; $g<=6; $g++): ?>
                <option value="<?= $g ?>">Grade <?= $g ?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="edit_section" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function editSection(section) {
    document.getElementById('edit_section_id').value = section.id;
    document.getElementById('edit_section_name').value = section.name;
    document.getElementById('edit_section_subject').value = section.subject;
    document.getElementById('edit_section_grade').value = section.grade_level;
    
    new bootstrap.Modal(document.getElementById('editSectionModal')).show();
}
</script>

<?php include '../includes/footer.php'; ?> 