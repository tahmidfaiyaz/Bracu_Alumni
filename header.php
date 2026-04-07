<?php require_once "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BRACU Alumni Network</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f5f7fb;font-family:system-ui;}
.navbar-brand{font-weight:700;letter-spacing:1px;}
.hero{background:linear-gradient(135deg,#0d6efd,#6610f2);color:#fff;padding:60px 0;}
.card{border-radius:16px;box-shadow:0 10px 25px rgba(15,23,42,.1);}
.btn-gradient{background:linear-gradient(135deg,#0d6efd,#20c997);border:none;}
.btn-gradient:hover{opacity:.9;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">BRACU Alumni</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="alumni_search.php">Alumni Search</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="chat.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="tasks.php">Tasks</a></li>
        <li class="nav-item"><a class="nav-link" href="assessments.php">Assessments</a></li>

        <li class="nav-item"><a class="nav-link" href="posts.php">Posts</a></li>
        <?php if(isLoggedIn() && currentUserType()==='alumni'): ?>
          <li class="nav-item"><a class="nav-link" href="enroll_manage.php">Mentorship Requests</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if(isLoggedIn()): ?>
          <li class="nav-item">
            <a class="nav-link" href="profile.php">
              <?php echo htmlspecialchars($_SESSION['name']); ?> (<?php echo htmlspecialchars(currentUserType()); ?>)
            </a>
          </li>
          <li class="nav-item"><a class="btn btn-sm btn-outline-light" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-sm btn-outline-light me-2" href="login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-gradient text-white" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mb-5">
