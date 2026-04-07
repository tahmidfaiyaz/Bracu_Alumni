<?php

require_once "config.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM User WHERE Email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['User_ID'];
        $_SESSION['name']    = $user['Name'];
        $_SESSION['user_type'] = $user['user_type'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}
include "header.php";
?>
<div class="row justify-content-center">
  <div class="col-md-4">
    <div class="card border-0">
      <div class="card-body">
        <h3 class="mb-3">Login</h3>
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <button class="btn btn-gradient text-white">Login</button>
          <a href="register.php" class="btn btn-link">Create account</a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include "footer.php"; ?>
