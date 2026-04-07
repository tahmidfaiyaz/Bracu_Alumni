<?php
require_once "config.php";
if (!isLoggedIn()) { header("Location: login.php"); exit; }

$type = currentUserType();
$uid  = currentUserId();


if ($type==='alumni' && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create_assessment'])) {
    $student_id = (int)$_POST['student_id'];
    $task_id    = $_POST['task_id'] !== '' ? (int)$_POST['task_id'] : null;
    $code       = trim($_POST['assessment_code'] ?? '');
    $atype      = trim($_POST['assessment_type'] ?? '');
    $score      = $_POST['score'] !== '' ? (int)$_POST['score'] : null;
    $grade      = trim($_POST['grade'] ?? '');
    $feedback   = trim($_POST['feedback'] ?? '');

    $check = $pdo->prepare("SELECT COUNT(*) FROM Enrollment WHERE student_id=? AND alumni_id=? AND status='accepted'");
    $check->execute([$student_id,$uid]);
    if ($check->fetchColumn() > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO Assessments (Assessment_code,assessment_type,assessment_results,grade,feedback,Mentor_ID,Mentee_ID,Task_ID)
            VALUES (?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([$code,$atype,$score,$grade,$feedback,$uid,$student_id,$task_id]);
    }
}


if ($type==='alumni' && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_assessment'])) {
    $aid       = (int)$_POST['assessment_id']; 
    $code      = trim($_POST['assessment_code'] ?? '');
    $atype     = trim($_POST['assessment_type'] ?? '');
    $score     = $_POST['score'] !== '' ? (int)$_POST['score'] : null;
    $grade     = trim($_POST['grade'] ?? '');
    $feedback  = trim($_POST['feedback'] ?? '');
    $task_id   = $_POST['task_id'] !== '' ? (int)$_POST['task_id'] : null;

    $stmt = $pdo->prepare("
        UPDATE Assessments
        SET Assessment_code=?, assessment_type=?, assessment_results=?, grade=?, feedback=?, Task_ID=?
        WHERE Assessment_code=? AND Mentor_ID=?
    ");
    $stmt->execute([$code,$atype,$score,$grade,$feedback,$task_id,$aid,$uid]);
}


if ($type==='alumni' && isset($_GET['delete_assessment'])) {
    $code = $_GET['delete_assessment'];
    $stmt = $pdo->prepare("DELETE FROM Assessments WHERE Assessment_code=? AND Mentor_ID=?");
    $stmt->execute([$code,$uid]);
    header("Location: assessments.php");
    exit;
}


if ($type==='alumni') {
    $stmtM = $pdo->prepare("
        SELECT e.student_id AS Mentee_ID, u.Name AS mentee_name
        FROM Enrollment e
        JOIN User u ON e.student_id = u.User_ID
        WHERE e.alumni_id = ? AND e.status = 'accepted'
        ORDER BY u.Name
    ");
    $stmtM->execute([$uid]);
    $mentees = $stmtM->fetchAll(PDO::FETCH_ASSOC);

    $stmtT = $pdo->prepare("SELECT Task_ID, task_title FROM Tasks WHERE Mentor_ID=? ORDER BY Task_ID DESC");
    $stmtT->execute([$uid]);
    $tasks = $stmtT->fetchAll(PDO::FETCH_ASSOC);

    $stmtA = $pdo->prepare("
        SELECT a.*, u.Name AS mentee_name, t.task_title
        FROM Assessments a
        JOIN User u ON a.Mentee_ID = u.User_ID
        LEFT JOIN Tasks t ON a.Task_ID = t.Task_ID
        WHERE a.Mentor_ID=?
        ORDER BY a.Assessment_code DESC
    ");
    $stmtA->execute([$uid]);
    $assessments = $stmtA->fetchAll(PDO::FETCH_ASSOC);
} elseif ($type==='student') {
    $stmtA = $pdo->prepare("
        SELECT a.*, muser.Name AS mentor_name, t.task_title
        FROM Assessments a
        JOIN User muser ON a.Mentor_ID = muser.User_ID
        LEFT JOIN Tasks t ON a.Task_ID = t.Task_ID
        WHERE a.Mentee_ID=?
        ORDER BY a.Assessment_code DESC
    ");
    $stmtA->execute([$uid]);
    $assessments = $stmtA->fetchAll(PDO::FETCH_ASSOC);
} else {
    $assessments = [];
}

include "header.php";
?>
<h3 class="mb-3">Assessments</h3>

<?php if($type==='alumni'): ?>
<div class="card border-0 mb-4">
  <div class="card-body">
    <h5 class="card-title">Create Assessment</h5>
    <form method="post" class="row g-3">
      <input type="hidden" name="create_assessment" value="1">
      <div class="col-md-4">
        <label class="form-label">Mentee</label>
        <select name="student_id" class="form-select" required>
          <option value="">-- Choose --</option>
          <?php foreach($mentees as $m): ?>
            <option value="<?php echo $m['Mentee_ID']; ?>">
              <?php echo htmlspecialchars($m['mentee_name']); ?> (ID: <?php echo $m['Mentee_ID']; ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Linked Task (optional)</label>
        <select name="task_id" class="form-select">
          <option value="">(None)</option>
          <?php foreach($tasks as $t): ?>
            <option value="<?php echo $t['Task_ID']; ?>">
              #<?php echo $t['Task_ID']; ?> - <?php echo htmlspecialchars($t['task_title']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Assessment Code</label>
        <input name="assessment_code" class="form-control" placeholder="EX-1" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Type</label>
        <input name="assessment_type" class="form-control" placeholder="Quiz/Exam/Project">
      </div>
      <div class="col-md-2">
        <label class="form-label">Score</label>
        <input name="score" type="number" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Grade</label>
        <select name="grade" class="form-select">
          <option value="">Grade</option>
          <option>A+</option><option>A</option><option>A-</option>
          <option>B+</option><option>B</option><option>B-</option>
          <option>C+</option><option>C</option><option>C-</option>
          <option>D</option><option>F</option>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label">Feedback</label>
        <textarea name="feedback" class="form-control" rows="2"></textarea>
      </div>
      <div class="col-12">
        <button class="btn btn-gradient text-white">Create Assessment</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="card border-0">
  <div class="card-body">
    <h5 class="card-title">Assessments List</h5>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Code</th>
          <?php if($type==='alumni'): ?><th>Mentee</th><?php else: ?><th>Mentor</th><?php endif; ?>
          <th>Task</th>
          <th>Type</th>
          <th>Score</th>
          <th>Grade</th>
          <th>Feedback</th>
          <?php if($type==='alumni'): ?><th>Actions</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
      <?php foreach($assessments as $a): ?>
        <tr>
          <td><?php echo htmlspecialchars($a['Assessment_code']); ?></td>
          <?php if($type==='alumni'): ?>
            <td><?php echo htmlspecialchars($a['mentee_name']); ?></td>
          <?php else: ?>
            <td><?php echo htmlspecialchars($a['mentor_name']); ?></td>
          <?php endif; ?>
          <td><?php echo htmlspecialchars($a['task_title'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($a['assessment_type']); ?></td>
          <td><?php echo htmlspecialchars($a['assessment_results']); ?></td>
          <td><?php echo htmlspecialchars($a['grade']); ?></td>
          <td><?php echo htmlspecialchars($a['feedback']); ?></td>
          <?php if($type==='alumni'): ?>
            <td>
              <button class="btn btn-sm btn-outline-primary" type="button"
                      onclick="document.getElementById('editA_<?php echo $a['Assessment_code']; ?>').classList.toggle('d-none');">
                Edit
              </button>
              <a href="?delete_assessment=<?php echo urlencode($a['Assessment_code']); ?>"
                 class="btn btn-sm btn-outline-danger"
                 onclick="return confirm('Delete this assessment?');">Delete</a>

              <div id="editA_<?php echo $a['Assessment_code']; ?>" class="mt-2 d-none">
                <form method="post" class="row g-2">
                  <input type="hidden" name="update_assessment" value="1">
                  <input type="hidden" name="assessment_id" value="<?php echo htmlspecialchars($a['Assessment_code']); ?>">
                  <div class="col-md-3">
                    <input name="assessment_code" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($a['Assessment_code']); ?>">
                  </div>
                  <div class="col-md-2">
                    <input name="assessment_type" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($a['assessment_type']); ?>">
                  </div>
                  <div class="col-md-2">
                    <input name="score" type="number" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($a['assessment_results']); ?>">
                  </div>
                  <div class="col-md-2">
                    <select name="grade" class="form-select form-select-sm">
                      <option value="">Grade</option>
                      <?php foreach(['A+','A','A-','B+','B','B-','C+','C','C-','D','F'] as $g): ?>
                        <option value="<?php echo $g; ?>" <?php if($a['grade']===$g) echo 'selected'; ?>><?php echo $g; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <select name="task_id" class="form-select form-select-sm">
                      <option value="">(Task)</option>
                      <?php foreach($tasks as $t): ?>
                        <option value="<?php echo $t['Task_ID']; ?>"
                          <?php if($a['Task_ID']==$t['Task_ID']) echo 'selected'; ?>>
                          #<?php echo $t['Task_ID']; ?> - <?php echo htmlspecialchars($t['task_title']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-12">
                    <input name="feedback" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($a['feedback']); ?>">
                  </div>
                  <div class="col-12">
                    <button class="btn btn-sm btn-success mt-1">Save</button>
                  </div>
                </form>
              </div>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "footer.php"; ?>
