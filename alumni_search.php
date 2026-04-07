<?php
require_once "config.php";
include "header.php";

$dept = $_GET['department'] ?? '';
$grad = $_GET['graduation_year'] ?? '';
$work = $_GET['workplace'] ?? '';


$hasSearch = ($dept !== '' || $grad !== '' || $work !== '');

$rows = [];
if ($hasSearch) {
    $sql = "SELECT u.User_ID,
                   u.Name,
                   u.Department,
                   u.LinkedIn_profile,
                   a.Current_work_place,
                   a.graduation_year
            FROM Alumni a
            JOIN User u ON a.Alumni_ID = u.User_ID
            LEFT JOIN Student s ON a.Student_ID = s.Student_ID
            WHERE 1=1";
    $params = [];

    if ($dept !== '') {
        $sql .= " AND u.Department LIKE ?";
        $params[] = "%$dept%";
    }
    if ($grad !== '') {
        $sql .= " AND a.graduation_year = ?";
        $params[] = $grad;
    }
    if ($work !== '') {
        $sql .= " AND a.Current_work_place LIKE ?";
        $params[] = "%$work%";
    }

    $sql .= " GROUP BY u.User_ID";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<h3 class="mb-3">Find Alumni</h3>
<form class="row g-3 mb-4" method="get">
  <div class="col-md-3">
    <label class="form-label">Department</label>
    <input name="department" class="form-control" value="<?php echo htmlspecialchars($dept); ?>">
  </div>
  <div class="col-md-2">
    <label class="form-label">Graduation Year</label>
    <input name="graduation_year" type="number" class="form-control" value="<?php echo htmlspecialchars($grad); ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Current Workplace</label>
    <input name="workplace" class="form-control" value="<?php echo htmlspecialchars($work); ?>">
  </div>
  <div class="col-md-1 d-flex align-items-end">
    <button class="btn btn-gradient text-white w-100">Search</button>
  </div>
</form>

<?php if(!$hasSearch): ?>
  <p class="text-muted">Search by department, graduation year or workplace to see alumni.</p>
<?php else: ?>
  <div class="row g-3">
    <?php foreach($rows as $al): ?>
      <div class="col-md-4">
        <div class="card border-0 h-100">
          <div class="card-body">
            <h5 class="card-title mb-1"><?php echo htmlspecialchars($al['Name']); ?></h5>
            <p class="text-muted mb-2">
              <?php echo htmlspecialchars($al['Department']); ?>
              · Class of <?php echo htmlspecialchars($al['graduation_year']); ?>
            </p>
            <p class="mb-2">
              <strong>Workplace:</strong> <?php echo htmlspecialchars($al['Current_work_place']); ?>
            </p>
            <?php if($al['LinkedIn_profile']): ?>
              <a href="<?php echo htmlspecialchars($al['LinkedIn_profile']); ?>"
                 target="_blank"
                 class="btn btn-sm btn-outline-primary">LinkedIn</a>
            <?php endif; ?>
            <?php if (isLoggedIn() && currentUserType()==='student'): ?>
              <a href="enroll_request.php?alumni_id=<?php echo $al['User_ID']; ?>"
                 class="btn btn-sm btn-gradient text-white ms-2">Request Mentorship</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include "footer.php"; ?>
