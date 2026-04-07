<?php
require_once "config.php";
if (!isLoggedIn()) { header("Location: login.php"); exit; }

$uid  = currentUserId();
$type = currentUserType();
$message = "";


if (isset($_POST['delete_account'])) {
    $stmt = $pdo->prepare("DELETE FROM User WHERE User_ID=?");
    $stmt->execute([$uid]);
    session_destroy();
    header("Location: index.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_profile'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $dept  = trim($_POST['department']);
    $linkedin = trim($_POST['linkedin']);

    $stmt = $pdo->prepare("UPDATE User SET Name=?, Email=?, Department=?, LinkedIn_profile=? WHERE User_ID=?");
    $stmt->execute([$name,$email,$dept,$linkedin,$uid]);

    if ($type==='student') {
        $sem = trim($_POST['semester']);
        $pdo->prepare("UPDATE Student SET semester=? WHERE Student_ID=?")->execute([$sem,$uid]);
    } elseif ($type==='alumni') {
        $cur = trim($_POST['current_work_place']);
        $grad = (int)$_POST['graduation_year'];
        $pdo->prepare("UPDATE Alumni SET Current_work_place=?, graduation_year=? WHERE Alumni_ID=?")
            ->execute([$cur,$grad,$uid]);
    } elseif ($type==='authority') {
        $dept2 = trim($_POST['department']);
        $pdo->prepare("UPDATE Authority SET department=? WHERE User_ID=?")->execute([$dept2,$uid]);
    }

    $_SESSION['name'] = $name;
    $message = "Profile updated successfully.";
}

$stmt = $pdo->prepare("SELECT * FROM User WHERE User_ID=?");
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$extra = [];
if ($type==='student') {
    $stmt = $pdo->prepare("SELECT semester FROM Student WHERE Student_ID=?");
} elseif ($type==='alumni') {
    $stmt = $pdo->prepare("SELECT Current_work_place,graduation_year FROM Alumni WHERE Alumni_ID=?");
} elseif ($type==='authority') {
    $stmt = $pdo->prepare("SELECT department FROM Authority WHERE User_ID=?");
}
if (isset($stmt)) {
    $stmt->execute([$uid]);
    $extra = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

include "header.php";
?>
<h3 class="mb-3">My Profile</h3>
<?php if($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<div class="row">
  <div class="col-md-7">
    <div class="card border-0">
      <div class="card-body">
        <h5 class="card-title mb-3">Edit Profile</h5>
        <form method="post">
          <input type="hidden" name="update_profile" value="1">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="<?php echo htmlspecialchars($user['Name']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Department</label>
            <input name="department" class="form-control" value="<?php echo htmlspecialchars($user['Department']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">LinkedIn</label>
            <input name="linkedin" class="form-control" value="<?php echo htmlspecialchars($user['LinkedIn_profile']); ?>">
          </div>

          <?php if($type==='student'): ?>
            <div class="mb-3">
              <label class="form-label">Semester</label>
              <input name="semester" class="form-control" value="<?php echo htmlspecialchars($extra['semester'] ?? ''); ?>">
            </div>
          <?php endif; ?>

          <?php if($type==='alumni'): ?>
            <div class="mb-3">
              <label class="form-label">Current Workplace</label>
              <input name="current_work_place" class="form-control" value="<?php echo htmlspecialchars($extra['Current_work_place'] ?? ''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Graduation Year</label>
              <input name="graduation_year" type="number" class="form-control" value="<?php echo htmlspecialchars($extra['graduation_year'] ?? ''); ?>">
            </div>
          <?php endif; ?>

          <button class="btn btn-gradient text-white">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card border-0">
      <div class="card-body">
        <h5 class="card-title mb-3">Danger Zone</h5>
        <form method="post" onsubmit="return confirm('Delete your account permanently?');">
          <button name="delete_account" value="1" class="btn btn-danger">Delete My Account</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include "footer.php"; ?>
