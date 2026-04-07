<?php
require_once "config.php";
if (!isLoggedIn()) { header("Location: login.php"); exit; }

$me = currentUserId();
$with = (int)($_GET['with'] ?? 0);


if (isset($_GET['delete_msg'])) {
    $msg_id = (int)$_GET['delete_msg'];
    $stmt = $pdo->prepare("DELETE FROM Messages WHERE Message_ID=? AND sender_id=?");
    $stmt->execute([$msg_id,$me]);
    header("Location: chat.php?with=".$with);
    exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit_msg_id'])) {
    $msg_id = (int)$_POST['edit_msg_id'];
    $new_text = trim($_POST['edit_text']);
    if ($new_text !== '') {
        $stmt = $pdo->prepare("UPDATE Messages SET message_text=? WHERE Message_ID=? AND sender_id=?");
        $stmt->execute([$new_text,$msg_id,$me]);
    }
    header("Location: chat.php?with=".$with);
    exit;
}


if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['message']) && $with) {
    $msg = trim($_POST['message']);
    if ($msg !== '') {
        $stmt = $pdo->prepare("INSERT INTO Messages (sender_id,receiver_id,message_text) VALUES (?,?,?)");
        $stmt->execute([$me,$with,$msg]);
    }
    header("Location: chat.php?with=".$with);
    exit;
}


$users = $pdo->query("SELECT User_ID,Name FROM User ORDER BY Name")->fetchAll(PDO::FETCH_ASSOC);


$messages = [];
if ($with) {
    $stmt = $pdo->prepare("SELECT m.*, s.Name AS sender_name
                           FROM Messages m
                           JOIN User s ON m.sender_id = s.User_ID
                           WHERE (sender_id=? AND receiver_id=?)
                              OR (sender_id=? AND receiver_id=?)
                           ORDER BY sent_at ASC");
    $stmt->execute([$me,$with,$with,$me]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

include "header.php";
?>
<div class="row">
  <div class="col-md-4">
    <div class="card border-0 h-100">
      <div class="card-body">
        <h5 class="card-title">Conversations</h5>
        <ul class="list-group list-group-flush">
          <?php foreach($users as $u): if($u['User_ID']==$me) continue; ?>
          <li class="list-group-item <?php echo $with==$u['User_ID']?'active text-white':''; ?>">
            <a class="<?php echo $with==$u['User_ID']?'text-white':'text-decoration-none'; ?>"
               href="?with=<?php echo $u['User_ID']; ?>">
               <?php echo htmlspecialchars($u['Name']); ?>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card border-0 h-100 d-flex flex-column">
      <div class="card-body" style="max-height:500px;overflow-y:auto;">
        <?php if(!$with): ?>
          <p class="text-muted">Select a user to start chatting.</p>
        <?php else: ?>
          <?php foreach($messages as $m): ?>
            <div class="mb-2">
              <strong><?php echo htmlspecialchars($m['sender_name']); ?>:</strong>
              <span><?php echo nl2br(htmlspecialchars($m['message_text'])); ?></span>
              <div class="text-muted small d-flex justify-content-between">
                <span><?php echo htmlspecialchars($m['sent_at']); ?></span>
                <?php if($m['sender_id']==$me): ?>
                  <span>
                    <a href="#" onclick="
                      const t=prompt('Edit message:', '<?php echo htmlspecialchars(addslashes($m['message_text'])); ?>');
                      if(t!==null){ 
                        const f=document.getElementById('editForm_<?php echo $m['Message_ID']; ?>'); 
                        f.edit_text.value=t; 
                        f.submit();
                      }
                    " class="text-primary small me-2">Edit</a>
                    <a href="?with=<?php echo $with; ?>&delete_msg=<?php echo $m['Message_ID']; ?>" 
                       class="text-danger small"
                       onclick="return confirm('Delete this message?');">Delete</a>
                    <form id="editForm_<?php echo $m['Message_ID']; ?>" method="post" style="display:none;">
                      <input type="hidden" name="edit_msg_id" value="<?php echo $m['Message_ID']; ?>">
                      <input type="hidden" name="edit_text" value="">
                    </form>
                  </span>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <?php if($with): ?>
      <div class="card-footer">
        <form method="post" class="d-flex">
          <input name="message" class="form-control me-2" placeholder="Type your message..." autocomplete="off">
          <button class="btn btn-gradient text-white">Send</button>
        </form>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include "footer.php"; ?>
