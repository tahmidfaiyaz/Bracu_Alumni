<?php include "header.php"; ?>
<div class="hero rounded-4 mb-4">
  <div class="row align-items-center">
    <div class="col-md-7">
      <h1 class="display-5 fw-bold mb-3">BRACU Alumni Network</h1>
      <p class="lead mb-4">
        Connect students and alumni, manage mentorship, tasks, assessments, and events in a single platform.
      </p>
      <a href="alumni_search.php" class="btn btn-light btn-lg me-2">Find Alumni</a>
      <a href="events.php" class="btn btn-outline-light btn-lg">View Events</a>
    </div>
    <div class="col-md-5 text-center">
      <img src="https://dummyimage.com/420x280/ffffff/0d6efd&text=BRACU+Alumni" 
           class="img-fluid rounded-4 shadow" alt="BRACU Alumni">
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-4">
    <div class="card border-0 h-100">
      <div class="card-body">
        <h5 class="card-title">Student–Alumni Chat</h5>
        <p class="card-text">One-to-one messaging between students and alumni with stored history and timestamps.</p>
        <a href="chat.php" class="btn btn-gradient text-white">Open Chat</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 h-100">
      <div class="card-body">
        <h5 class="card-title">Mentorship & Tasks</h5>
        <p class="card-text">Alumni mentors assign tasks and evaluate students via exams.</p>
        <a href="tasks.php" class="btn btn-gradient text-white">Manage Tasks</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 h-100">
      <div class="card-body">
        <h5 class="card-title">Events & Posts</h5>
        <p class="card-text">Authorities manage events; alumni share posts and updates.</p>
        <a href="events.php" class="btn btn-gradient text-white">Events</a>
      </div>
    </div>
  </div>
</div>
<?php include "footer.php"; ?>
