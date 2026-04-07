<?php
require_once "config.php";
if (!isLoggedIn()) { header("Location: login.php"); exit; }

$type = currentUserType();
$uid  = currentUserId();


$mentees = [];
if ($type === 'alumni') {
    $stmtM = $pdo->prepare("
        SELECT e.student_id AS Mentee_ID, u.Name AS mentee_name
        FROM Enrollment e
        JOIN User u ON e.student_id = u.User_ID
        WHERE e.alumni_id = ? AND e.status = 'accepted'
        ORDER BY u.Name
    ");
    $stmtM->execute([$uid]);
    $mentees = $stmtM->fetchAll(PDO::FETCH_ASSOC);
}


if ($type==='alumni' && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create_task'])) {
    $student_id = (int)$_POST['student_id'];
    $title   = trim($_POST['task_title']);
    $details = trim($_POST['task_details']);
    $due     = $_POST['due_date'] ?: null;
    $skill   = trim($_POST['skill_focus'] ?? '');

    $check = $pdo->prepare("SELECT COUNT(*) FROM Enrollment WHERE student_id=? AND alumni_id=? AND status='accepted'");
    $check->execute([$student_id,$uid]);
    if ($check->fetchColumn() > 0) {
        $stmt = $pdo->prepare("INSERT INTO Tasks (Task_type,Mentor_ID,Mentee_ID,task_title,task_details,due_date,skill_focus,status)
                               VALUES ('assignment',?,?,?, ?, ?, ?, 'assigned')");
        $stmt->execute([$uid,$student_id,$title,$details,$due,$skill]);
    }
}


if ($type==='alumni' && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_task'])) {
    $task_id = (int)$_POST['task_id'];
    $title   = trim($_POST['task_title']);
    $details = trim($_POST['task_details']);
    $due     = $_POST['due_date'] ?: null;
    $skill   = trim($_POST['skill_focus'] ?? '');
    $stmt = $pdo->prepare("UPDATE Tasks
                           SET task_title=?, task_details=?, due_date=?, skill_focus=?
                           WHERE Task_ID=? AND Mentor_ID=?");
    $stmt->execute([$title,$details,$due,$skill,$task_id,$uid]);
}


if ($type==='alumni' && isset($_GET['delete_task'])) {
    $task_id = (int)$_GET['delete_task'];
    $stmt = $pdo->prepare("DELETE FROM Tasks WHERE Task_ID=? AND Mentor_ID=?");
    $stmt->execute([$task_id,$uid]);
    header("Location: tasks.php");
    exit;
}


if ($type==='student' && isset($_GET['done_task'])) {
    $task_id = (int)$_GET['done_task'];
    $pdo->prepare("UPDATE Tasks SET status='submitted' WHERE Task_ID=? AND Mentee_ID=?")
        ->execute([$task_id,$uid]);
    header("Location: tasks.php");
    exit;
}


if ($type==='alumni') {
    $stmt = $pdo->prepare("SELECT t.*, u.Name AS mentee_name
                           FROM Tasks t
                           JOIN User u ON t.Mentee_ID = u.User_ID
                           WHERE t.Mentor_ID=? ORDER BY t.due_date");
    $stmt->execute([$uid]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($type==='student') {
    $stmt = $pdo->prepare("SELECT t.*, muser.Name AS mentor_name
                           FROM Tasks t
                           JOIN User muser ON t.Mentor_ID = muser.User_ID
                           WHERE t.Mentee_ID=? ORDER BY t.due_date");
    $stmt->execute([$uid]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $tasks = [];
}

include "header.php";
?>
<h3 class="mb-3">Tasks</h3>

<?php if($type==='alumni'): ?>
<div class="card border-0 mb-4">
  <div class="card-body">
    <h5 class="card-title">Create Task</h5>
    <form method="post" class="row g-3">
      <input type="hidden" name="create_task" value="1">
      <div class="col-md-4">
        <label class="form-label">Select Mentee</label>
        <select name="student_id" class="form-select" required>
          <option value="">-- Choose mentee --</option>
          <?php foreach($mentees as $m): ?>
            <option value="<?php echo $m['Mentee_ID']; ?>">
              <?php echo htmlspecialchars($m['mentee_name']); ?> (ID: <?php echo $m['Mentee_ID']; ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Task Title</label>
        <input name="task_title" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Deadline</label>
        <input name="due_date" type="date" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Skill Focus</label>
        <input name="skill_focus" class="form-control" placeholder="e.g. Web Dev, Data Science">
      </div>
      <div class="col-12">
        <label class="form-label">Details</label>
        <textarea name="task_details" class="form-control" rows="2"></textarea>
      </div>
      <div class="col-12">
        <button class="btn btn-gradient text-white">Create Task</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="card border-0 mb-4">
  <div class="card-body">
    <h5 class="card-title">All Tasks</h5>
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <?php if($type==='alumni'): ?><th>Mentee</th><?php else: ?><th>Mentor</th><?php endif; ?>
          <th>Title</th>
          <th>Skill</th>
          <th>Deadline</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($tasks as $t): ?>
        <tr>
          <td><?php echo $t['Task_ID']; ?></td>
          <?php if($type==='alumni'): ?>
            <td><?php echo htmlspecialchars($t['mentee_name']); ?> (<?php echo $t['Mentee_ID']; ?>)</td>
          <?php else: ?>
            <td><?php echo htmlspecialchars($t['mentor_name']); ?></td>
          <?php endif; ?>
          <td><?php echo htmlspecialchars($t['task_title']); ?></td>
          <td><?php echo htmlspecialchars($t['skill_focus']); ?></td>
          <td><?php echo htmlspecialchars($t['due_date']); ?></td>
          <td><span class="badge bg-secondary"><?php echo htmlspecialchars($t['status']); ?></span></td>
          <td>
            <?php if($type==='alumni'): ?>
              <button class="btn btn-sm btn-outline-primary" type="button"
                      onclick="document.getElementById('edit_<?php echo $t['Task_ID']; ?>').classList.toggle('d-none');">
                Edit
              </button>
              <a href="?delete_task=<?php echo $t['Task_ID']; ?>" class="btn btn-sm btn-outline-danger"
                 onclick="return confirm('Delete this task?');">Delete</a>

              <div id="edit_<?php echo $t['Task_ID']; ?>" class="mt-2 d-none">
                <form method="post" class="row g-2">
                  <input type="hidden" name="update_task" value="1">
                  <input type="hidden" name="task_id" value="<?php echo $t['Task_ID']; ?>">
                  <div class="col-md-4">
                    <input name="task_title" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($t['task_title']); ?>">
                  </div>
                  <div class="col-md-3">
                    <input name="due_date" type="date" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($t['due_date']); ?>">
                  </div>
                  <div class="col-md-3">
                    <input name="skill_focus" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($t['skill_focus']); ?>">
                  </div>
                  <div class="col-12">
                    <input name="task_details" class="form-control form-control-sm"
                           value="<?php echo htmlspecialchars($t['task_details']); ?>">
                  </div>
                  <div class="col-12">
                    <button class="btn btn-sm btn-success mt-1">Save</button>
                  </div>
                </form>
              </div>

            <?php elseif($type==='student'): ?>
              <?php if($t['status']==='assigned'): ?>
                <a href="?done_task=<?php echo $t['Task_ID']; ?>" class="btn btn-sm btn-primary">
                  Task Done
                </a>
              <?php endif; ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "footer.php"; ?>
