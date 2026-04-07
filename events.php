<?php
require_once "config.php";
if (!isLoggedIn()) { header("Location: login.php"); exit; }

$type = currentUserType();
$uid  = currentUserId();

if ($type==='authority' && $_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['create'])) {
        $title   = trim($_POST['title']);
        $details = trim($_POST['details']);
        $etype   = trim($_POST['event_type']);
        $date    = $_POST['event_date'];

        $authRow = $pdo->prepare("SELECT Authority_ID FROM Authority WHERE User_ID=?");
        $authRow->execute([$uid]);
        $aid = $authRow->fetchColumn();

        if ($aid) {
            $pdo->prepare("INSERT INTO Events (event_title,event_details,event_type,Authority_ID,event_date)
                           VALUES (?,?,?,?,?)")
                ->execute([$title,$details,$etype,$aid,$date]);
        }
    } elseif (isset($_POST['status'])) {
        $eid    = (int)$_POST['event_id'];
        $status = $_POST['status'];
        $pdo->prepare("UPDATE Events SET event_status=? WHERE Event_ID=?")
            ->execute([$status,$eid]);
    } elseif (isset($_POST['delete'])) {
        $eid = (int)$_POST['event_id'];
        $pdo->prepare("DELETE FROM Events WHERE Event_ID=?")->execute([$eid]);
    }
}

if (isset($_GET['attend']) && $type!=='authority') {
    $eid = (int)$_GET['attend'];
    $pdo->prepare("INSERT IGNORE INTO Attend (Event_ID,User_ID) VALUES (?,?)")->execute([$eid,$uid]);
    header("Location: events.php");
    exit;
}

$events = $pdo->query("SELECT e.*, a.department
                       FROM Events e
                       LEFT JOIN Authority a ON e.Authority_ID = a.Authority_ID
                       ORDER BY e.event_date DESC")->fetchAll(PDO::FETCH_ASSOC);

include "header.php";
?>
<h3 class="mb-3">Events</h3>

<?php if($type==='authority'): ?>
<div class="card border-0 mb-4">
  <div class="card-body">
    <h5 class="card-title">Create / Manage Events</h5>
    <form method="post" class="row g-3 mb-3">
      <input type="hidden" name="create" value="1">
      <div class="col-md-4">
        <label class="form-label">Title</label>
        <input name="title" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Type</label>
        <input name="event_type" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">Date & Time</label>
        <input name="event_date" type="datetime-local" class="form-control">
      </div>
      <div class="col-12">
        <label class="form-label">Details</label>
        <textarea name="details" rows=2 class="form-control"></textarea>
      </div>
      <div class="col-12">
        <button class="btn btn-gradient text-white">Create Event</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="row g-3">
<?php foreach($events as $e): ?>
  <div class="col-md-6">
    <div class="card border-0 h-100">
      <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($e['event_title']); ?></h5>
        <p class="text-muted small mb-1">
          <?php echo htmlspecialchars($e['event_type']); ?> ·
          <?php echo htmlspecialchars($e['department'] ?? ''); ?> ·
          <?php echo htmlspecialchars($e['event_date']); ?>
        </p>
        <span class="badge bg-<?php
          echo $e['event_status']=='active'?'success':($e['event_status']=='postponed'?'warning text-dark':'danger');
        ?>">
          <?php echo htmlspecialchars($e['event_status']); ?>
        </span>
        <p class="mt-2"><?php echo nl2br(htmlspecialchars($e['event_details'])); ?></p>
      </div>
      <div class="card-footer d-flex justify-content-between">
        <div>
          <?php if($type!=='authority'): ?>
            <a href="?attend=<?php echo $e['Event_ID']; ?>" class="btn btn-sm btn-gradient text-white">Attend</a>
          <?php endif; ?>
        </div>
        <?php if($type==='authority'): ?>
          <form method="post" class="d-flex">
            <input type="hidden" name="event_id" value="<?php echo $e['Event_ID']; ?>">
            <select name="status" class="form-select form-select-sm me-2">
              <option value="active"   <?php if($e['event_status']=='active')   echo 'selected'; ?>>Active</option>
              <option value="postponed"<?php if($e['event_status']=='postponed')echo 'selected'; ?>>Postponed</option>
              <option value="cancelled"<?php if($e['event_status']=='cancelled')echo 'selected'; ?>>Cancelled</option>
            </select>
            <button class="btn btn-sm btn-outline-secondary">Update</button>
            <button name="delete" value="1" class="btn btn-sm btn-outline-danger ms-2">Delete</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include "footer.php"; ?>
