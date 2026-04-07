<?php

require_once "config.php";
if (!isLoggedIn() || currentUserType()!=='alumni') { header("Location: login.php"); exit; }

if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'] === 'accept' ? 'accepted' : 'rejected';

    if ($action === 'accepted') {
        
        $stmt = $pdo->prepare("SELECT student_id FROM Enrollment WHERE Enrollment_ID=?");
        $stmt->execute([$id]);
        $student_id = $stmt->fetchColumn();

        $pdo->prepare("UPDATE Enrollment SET status='rejected' WHERE student_id=? AND status='accepted'")
            ->execute([$student_id]);
    }

    $stmt = $pdo->prepare("UPDATE Enrollment SET status=? WHERE Enrollment_ID=?");
    $stmt->execute([$action,$id]);
}

$alumni_id = currentUserId();

$stmt = $pdo->prepare("
    SELECT e.Enrollment_ID,
           e.student_id,
           e.alumni_id,
           e.status,
           e.requested_at,
           u.Name AS student_name
    FROM Enrollment e
    JOIN User u ON e.student_id = u.User_ID
    WHERE e.alumni_id = ?
    ORDER BY e.requested_at DESC
");
$stmt->execute([$alumni_id]);
$req = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "header.php";
?>
<h3 class="mb-3">Mentorship Requests</h3>
<table class="table table-hover bg-white">
  <thead>
    <tr>
      <th>Student</th>
      <th>Status</th>
      <th>Requested At</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach($req as $r): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['student_name']); ?></td>
      <td>
        <span class="badge bg-<?php echo $r['status']=='pending'?'warning':'success'; ?>">
          <?php echo htmlspecialchars($r['status']); ?>
        </span>
      </td>
      <td><?php echo htmlspecialchars($r['requested_at']); ?></td>
      <td>
        <?php if($r['status']=='pending'): ?>
          <a href="?action=accept&id=<?php echo $r['Enrollment_ID']; ?>" class="btn btn-sm btn-success">Accept</a>
          <a href="?action=reject&id=<?php echo $r['Enrollment_ID']; ?>" class="btn btn-sm btn-danger">Reject</a>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php include "footer.php"; ?>
