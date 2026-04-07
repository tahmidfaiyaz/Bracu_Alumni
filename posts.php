<?php
require_once "config.php";
if (!isLoggedIn()) { header("Location: login.php"); exit; }

$type = currentUserType();
$uid  = currentUserId();

if ($type==='alumni' && $_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['create'])) {
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        if ($title && $content) {
            $pdo->prepare("INSERT INTO Posts (Alumni_ID,title,content) VALUES (?,?,?)")
                ->execute([$uid,$title,$content]);
        }
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['post_id'];
        $pdo->prepare("DELETE FROM Posts WHERE Post_ID=? AND Alumni_ID=?")->execute([$id,$uid]);
    }
}
$stmt = $pdo->query("SELECT p.*, u.Name AS alumni_name
                     FROM Posts p JOIN User u ON p.Alumni_ID = u.User_ID
                     ORDER BY p.created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "header.php";
?>
<h3 class="mb-3">Alumni Posts</h3>

<?php if($type==='alumni'): ?>
<div class="card border-0 mb-4">
  <div class="card-body">
    <h5 class="card-title">Create Post</h5>
    <form method="post">
      <input type="hidden" name="create" value="1">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Content</label>
        <textarea name="content" rows="3" class="form-control" required></textarea>
      </div>
      <button class="btn btn-gradient text-white">Publish</button>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="row g-3">
<?php foreach($posts as $p): ?>
  <div class="col-md-6">
    <div class="card border-0 h-100">
      <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h5>
        <p class="text-muted small mb-1">
          By <?php echo htmlspecialchars($p['alumni_name']); ?> · <?php echo htmlspecialchars($p['created_at']); ?>
        </p>
        <p class="card-text"><?php echo nl2br(htmlspecialchars($p['content'])); ?></p>
        <?php if($type==='alumni' && $p['Alumni_ID']==$uid): ?>
          <form method="post" class="d-inline">
            <input type="hidden" name="post_id" value="<?php echo $p['Post_ID']; ?>">
            <button name="delete" value="1" class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include "footer.php"; ?>
