<?php
require_once "config.php";

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $dept  = trim($_POST['department']);
    $linkedin = trim($_POST['linkedin']);
    $pass  = $_POST['password'];
    $type  = $_POST['user_type'];

    if ($name === '' || $email === '' || $pass === '') {
        $errors[] = "Name, email, and password are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT User_ID FROM User WHERE Email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already exists.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO User (Name,Email,Department,LinkedIn_profile,password_hash,user_type)
                                   VALUES (?,?,?,?,?,?)");
            $stmt->execute([$name,$email,$dept,$linkedin,$hash,$type]);
            $uid = $pdo->lastInsertId();

            if ($type === 'student') {
                $sem = trim($_POST['semester']);
                $pdo->prepare("INSERT INTO Student (Student_ID,semester) VALUES (?,?)")
                    ->execute([$uid,$sem]);
            } elseif ($type === 'alumni') {
                $grad = (int)$_POST['graduation_year'];
                $cur  = trim($_POST['current_work_place']);
                $pdo->prepare("INSERT INTO Alumni (Alumni_ID,Current_work_place,graduation_year)
                               VALUES (?,?,?)")
                    ->execute([$uid,$cur,$grad]);
            } elseif ($type === 'authority') {
                $pdo->prepare("INSERT INTO Authority (department, User_ID) VALUES (?,?)")
                    ->execute([$dept,$uid]);
            }
            header("Location: login.php");
            exit;
        }
    }
}
include "header.php";
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card border-0">
      <div class="card-body">
        <h3 class="mb-3">Create Account</h3>
        <?php foreach($errors as $e): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div>
        <?php endforeach; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Department</label>
            <input name="department" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">LinkedIn Profile</label>
            <input name="linkedin" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">User Type</label>
            <select name="user_type" class="form-select" id="user_type" required>
              <option value="student">Student</option>
              <option value="alumni">Alumni</option>
              <option value="authority">Authority</option>
            </select>
          </div>
          <div id="extraFields"></div>
          <button class="btn btn-gradient text-white">Register</button>
          <a href="login.php" class="btn btn-link">Already registered?</a>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
const extra = document.getElementById('extraFields');
const select = document.getElementById('user_type');
function renderExtra() {
  const t = select.value;
  extra.innerHTML = '';
  if (t === 'student') {
    extra.innerHTML += `
      <div class="mb-3">
        <label class="form-label">Semester</label>
        <input name="semester" class="form-control">
      </div>`;
  }
  if (t === 'alumni') {
    extra.innerHTML += `
      <div class="mb-3">
        <label class="form-label">Current Workplace</label>
        <input name="current_work_place" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Graduation Year</label>
        <input name="graduation_year" type="number" class="form-control">
      </div>`;
  }
}
select.addEventListener('change', renderExtra);
renderExtra();
</script>
<?php include "footer.php"; ?>
