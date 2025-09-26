<?php
include '../includes/auth.php';
if (!is_teacher()) { header('Location: ../login.php'); exit(); }
include '../includes/header.php';
require '../config/db.php';

$teacher_id = $_SESSION['user_id'];
$msg = '';

// Get sections
$sections = $pdo->query('SELECT * FROM sections ORDER BY grade_level, subject, name')->fetchAll();

// Get teacher's badges
$badges = $pdo->prepare('SELECT * FROM badges WHERE created_by = ? ORDER BY name');
$badges->execute([$teacher_id]);
$badges = $badges->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_id = $_POST['section_id'];
    $name = $_POST['name'];
    $content = $_POST['content'];
    $exercise_type = $_POST['exercise_type'];
    $badge_id = $_POST['badge_id'] ?? null;
    
    // Get section info for subject
    $section = $pdo->prepare('SELECT * FROM sections WHERE id = ?');
    $section->execute([$section_id]);
    $section = $section->fetch();
    $subject = $section['subject'];
    
    // Process exercise data based on type
    $exercise_data = [];
    if ($exercise_type === 'multiple_choice') {
        $questions = $_POST['exercise_data']['questions'] ?? [];
        foreach ($questions as $index => $question) {
            $exercise_data[] = [
                'question' => $question['question'],
                'choices' => $question['choices'],
                'answer' => $question['answer']
            ];
        }
    } elseif ($exercise_type === 'matching') {
        $questions = $_POST['exercise_data']['questions'] ?? [];
        foreach ($questions as $index => $question) {
            $exercise_data[] = [
                'left' => $question['left'],
                'right' => $question['right'],
                'answer' => $question['answer']
            ];
        }
    } elseif ($exercise_type === 'fill_blank') {
        $questions = $_POST['exercise_data']['questions'] ?? [];
        foreach ($questions as $index => $question) {
            $exercise_data[] = [
                'sentence' => $question['sentence'],
                'answer' => $question['answer']
            ];
        }
    } elseif ($exercise_type === 'identification') {
        $questions = $_POST['exercise_data']['questions'] ?? [];
        foreach ($questions as $index => $question) {
            $exercise_data[] = [
                'question' => $question['question'],
                'answer' => $question['answer']
            ];
        }
    } elseif ($exercise_type === 'essay') {
        $questions = $_POST['exercise_data']['questions'] ?? [];
        foreach ($questions as $index => $question) {
            $exercise_data[] = [
                'question' => $question['question'],
                'answer' => $question['answer']
            ];
        }
    }
    
    $stmt = $pdo->prepare('INSERT INTO lessons (section_id, subject, name, content, exercise_type, exercise_data, badge_id, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    try {
        $stmt->execute([$section_id, $subject, $name, $content, $exercise_type, json_encode($exercise_data), $badge_id, $teacher_id]);
        $msg = 'Lesson created and submitted for approval! 📚';
    } catch (PDOException $e) {
        $msg = 'Error: ' . $e->getMessage();
    }
}
?>
<a href="lessons.php" class="back-btn">← Back to My Lessons</a>
<h2>Create New Lesson</h2>
<?php if ($msg): ?><div class="alert alert-success text-center"><?= $msg ?></div><?php endif; ?>

<form method="post" class="mb-4">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">📚 Section</label>
      <select name="section_id" class="form-select" required>
        <option value="">Choose Section</option>
        <?php foreach ($sections as $s): ?>
          <option value="<?= $s['id'] ?>"><?= $s['name'] ?> (<?= $s['subject'] ?> G<?= $s['grade_level'] ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">🏆 Badge (Optional)</label>
      <select name="badge_id" class="form-select">
        <option value="">No Badge</option>
        <?php foreach ($badges as $b): ?>
          <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?> (Level <?= $b['level_id'] ?>)</option>
        <?php endforeach; ?>
      </select>
      <?php if (empty($badges)): ?>
        <small class="text-muted">No badges created yet. <a href="badges.php">Create badges first</a>.</small>
      <?php endif; ?>
    </div>
  </div>
  
  <div class="mb-3">
    <label class="form-label">📝 Lesson Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  
  <div class="mb-3">
    <label class="form-label">📖 Content</label>
    <textarea name="content" class="form-control" rows="6" required></textarea>
  </div>
  
  <div class="mb-3">
    <label class="form-label">🎮 Exercise Type</label>
    <select name="exercise_type" class="form-select" required onchange="showExerciseFields(this.value)">
      <option value="">Choose Type</option>
      <option value="multiple_choice">Multiple Choice</option>
      <option value="matching">Matching Type</option>
      <option value="fill_blank">Fill in the Blanks</option>
      <option value="identification">Identification</option>
      <option value="essay">Essay</option>
    </select>
  </div>
  
  <!-- Multiple Choice Exercise -->
  <div id="multipleChoiceFields" style="display:none;">
    <h5>Multiple Choice Questions</h5>
    <div id="mcQuestions">
      <div class="mc-question mb-3 p-3 border rounded">
        <div class="mb-2">
          <input type="text" name="exercise_data[questions][0][question]" class="form-control" placeholder="Question">
        </div>
        <div class="row">
          <div class="col-md-6">
            <input type="text" name="exercise_data[questions][0][choices][0]" class="form-control mb-2" placeholder="Choice A">
            <input type="text" name="exercise_data[questions][0][choices][1]" class="form-control mb-2" placeholder="Choice B">
          </div>
          <div class="col-md-6">
            <input type="text" name="exercise_data[questions][0][choices][2]" class="form-control mb-2" placeholder="Choice C">
            <input type="text" name="exercise_data[questions][0][choices][3]" class="form-control mb-2" placeholder="Choice D">
          </div>
        </div>
        <div class="mb-2">
          <select name="exercise_data[questions][0][answer]" class="form-select">
            <option value="">Correct Answer</option>
            <option value="0">A</option>
            <option value="1">B</option>
            <option value="2">C</option>
            <option value="3">D</option>
          </select>
        </div>
      </div>
    </div>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addMCQuestion()">+ Add Question</button>
  </div>
  
  <!-- Matching Exercise -->
  <div id="matchingFields" style="display:none;">
    <h5>Matching Questions</h5>
    <div id="matchQuestions">
      <div class="match-question mb-3 p-3 border rounded">
        <div class="row">
          <div class="col-md-6">
            <input type="text" name="exercise_data[questions][0][left]" class="form-control mb-2" placeholder="Left Item">
          </div>
          <div class="col-md-6">
            <input type="text" name="exercise_data[questions][0][right]" class="form-control mb-2" placeholder="Right Item">
          </div>
        </div>
        <div class="mb-2">
          <input type="text" name="exercise_data[questions][0][answer]" class="form-control" placeholder="Correct Answer">
        </div>
      </div>
    </div>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addMatchQuestion()">+ Add Question</button>
  </div>
  
  <!-- Fill in the Blanks -->
  <div id="fillBlankFields" style="display:none;">
    <h5>Fill in the Blanks</h5>
    <div id="fillQuestions">
      <div class="fill-question mb-3 p-3 border rounded">
        <div class="mb-2">
          <textarea name="exercise_data[questions][0][sentence]" class="form-control" rows="2" placeholder="Sentence with blank (use ___ for blank)"></textarea>
        </div>
        <div class="mb-2">
          <input type="text" name="exercise_data[questions][0][answer]" class="form-control" placeholder="Correct Answer">
        </div>
      </div>
    </div>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addFillQuestion()">+ Add Question</button>
  </div>
  
  <!-- Identification -->
  <div id="identificationFields" style="display:none;">
    <h5>Identification Questions</h5>
    <div id="identQuestions">
      <div class="ident-question mb-3 p-3 border rounded">
        <div class="mb-2">
          <input type="text" name="exercise_data[questions][0][question]" class="form-control" placeholder="Question">
        </div>
        <div class="mb-2">
          <input type="text" name="exercise_data[questions][0][answer]" class="form-control" placeholder="Correct Answer">
        </div>
      </div>
    </div>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addIdentQuestion()">+ Add Question</button>
  </div>
  
  <!-- Essay -->
  <div id="essayFields" style="display:none;">
    <h5>Essay Questions</h5>
    <div id="essayQuestions">
      <div class="essay-question mb-3 p-3 border rounded">
        <div class="mb-2">
          <textarea name="exercise_data[questions][0][question]" class="form-control" rows="3" placeholder="Essay Question"></textarea>
        </div>
        <div class="mb-2">
          <textarea name="exercise_data[questions][0][answer]" class="form-control" rows="3" placeholder="Sample Answer"></textarea>
        </div>
      </div>
    </div>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addEssayQuestion()">+ Add Question</button>
  </div>
  
  <button type="submit" class="btn btn-primary btn-lg">Create Lesson</button>
</form>

<script>
let mcCount = 1, matchCount = 1, fillCount = 1, identCount = 1, essayCount = 1;

function showExerciseFields(type) {
  document.getElementById('multipleChoiceFields').style.display = 'none';
  document.getElementById('matchingFields').style.display = 'none';
  document.getElementById('fillBlankFields').style.display = 'none';
  document.getElementById('identificationFields').style.display = 'none';
  document.getElementById('essayFields').style.display = 'none';
  
  if (type === 'multiple_choice') {
    document.getElementById('multipleChoiceFields').style.display = 'block';
  } else if (type === 'matching') {
    document.getElementById('matchingFields').style.display = 'block';
  } else if (type === 'fill_blank') {
    document.getElementById('fillBlankFields').style.display = 'block';
  } else if (type === 'identification') {
    document.getElementById('identificationFields').style.display = 'block';
  } else if (type === 'essay') {
    document.getElementById('essayFields').style.display = 'block';
  }
}

function addMCQuestion() {
  const container = document.getElementById('mcQuestions');
  const div = document.createElement('div');
  div.className = 'mc-question mb-3 p-3 border rounded';
  div.innerHTML = `
    <div class="mb-2">
      <input type="text" name="exercise_data[questions][${mcCount}][question]" class="form-control" placeholder="Question">
    </div>
    <div class="row">
      <div class="col-md-6">
        <input type="text" name="exercise_data[questions][${mcCount}][choices][0]" class="form-control mb-2" placeholder="Choice A">
        <input type="text" name="exercise_data[questions][${mcCount}][choices][1]" class="form-control mb-2" placeholder="Choice B">
      </div>
      <div class="col-md-6">
        <input type="text" name="exercise_data[questions][${mcCount}][choices][2]" class="form-control mb-2" placeholder="Choice C">
        <input type="text" name="exercise_data[questions][${mcCount}][choices][3]" class="form-control mb-2" placeholder="Choice D">
      </div>
    </div>
    <div class="mb-2">
      <select name="exercise_data[questions][${mcCount}][answer]" class="form-select">
        <option value="">Correct Answer</option>
        <option value="0">A</option>
        <option value="1">B</option>
        <option value="2">C</option>
        <option value="3">D</option>
      </select>
    </div>
  `;
  container.appendChild(div);
  mcCount++;
}

function addMatchQuestion() {
  const container = document.getElementById('matchQuestions');
  const div = document.createElement('div');
  div.className = 'match-question mb-3 p-3 border rounded';
  div.innerHTML = `
    <div class="row">
      <div class="col-md-6">
        <input type="text" name="exercise_data[questions][${matchCount}][left]" class="form-control mb-2" placeholder="Left Item">
      </div>
      <div class="col-md-6">
        <input type="text" name="exercise_data[questions][${matchCount}][right]" class="form-control mb-2" placeholder="Right Item">
      </div>
    </div>
    <div class="mb-2">
      <input type="text" name="exercise_data[questions][${matchCount}][answer]" class="form-control" placeholder="Correct Answer">
    </div>
  `;
  container.appendChild(div);
  matchCount++;
}

function addFillQuestion() {
  const container = document.getElementById('fillQuestions');
  const div = document.createElement('div');
  div.className = 'fill-question mb-3 p-3 border rounded';
  div.innerHTML = `
    <div class="mb-2">
      <textarea name="exercise_data[questions][${fillCount}][sentence]" class="form-control" rows="2" placeholder="Sentence with blank (use ___ for blank)"></textarea>
    </div>
    <div class="mb-2">
      <input type="text" name="exercise_data[questions][${fillCount}][answer]" class="form-control" placeholder="Correct Answer">
    </div>
  `;
  container.appendChild(div);
  fillCount++;
}

function addIdentQuestion() {
  const container = document.getElementById('identQuestions');
  const div = document.createElement('div');
  div.className = 'ident-question mb-3 p-3 border rounded';
  div.innerHTML = `
    <div class="mb-2">
      <input type="text" name="exercise_data[questions][${identCount}][question]" class="form-control" placeholder="Question">
    </div>
    <div class="mb-2">
      <input type="text" name="exercise_data[questions][${identCount}][answer]" class="form-control" placeholder="Correct Answer">
    </div>
  `;
  container.appendChild(div);
  identCount++;
}

function addEssayQuestion() {
  const container = document.getElementById('essayQuestions');
  const div = document.createElement('div');
  div.className = 'essay-question mb-3 p-3 border rounded';
  div.innerHTML = `
    <div class="mb-2">
      <textarea name="exercise_data[questions][${essayCount}][question]" class="form-control" rows="3" placeholder="Essay Question"></textarea>
    </div>
    <div class="mb-2">
      <textarea name="exercise_data[questions][${essayCount}][answer]" class="form-control" rows="3" placeholder="Sample Answer"></textarea>
    </div>
  `;
  container.appendChild(div);
  essayCount++;
}
</script>

<?php include '../includes/footer.php'; ?> 