<?php include __DIR__ . '/../partials/flash.php'; ?>
<div class="row">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4">Dashboard</h1>
        <p class="mb-0">Welcome, <?= e($_SESSION['user']['first_name'] . ' ' . $_SESSION['user']['last_name']) ?>!</p>
        <p class="text-muted">You're logged in as <?= e($_SESSION['user']['email']) ?>.</p>
      </div>
    </div>
  </div>
</div>
