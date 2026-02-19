<div class="row">
  <div class="col-md-12">
    <h3>Dashboard</h3>
    <p>Welcome, <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</p>
  </div>
</div>
<div class="row mt-4">
  <div class="col-md-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Total Students</h5>
        <p class="card-text"><?php echo htmlspecialchars($totalStudents ?? 0); ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Total Competencies</h5>
        <p class="card-text">--</p>
      </div>
    </div>
  </div>
</div>
