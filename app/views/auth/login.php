<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
include __DIR__ . '/../partials/flash.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Log in</h1>
        <form method="POST" action="<?= e(base_url('index.php?route=login_submit')) ?>">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($old['email'] ?? '') ?>">
            <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= e($errors['password'] ?? '') ?></div>
          </div>
          <button class="btn btn-primary w-100">Log in</button>
        </form>
        <p class="mt-3 mb-0">No account? <a href="<?= e(base_url('index.php?route=register')) ?>">Register</a></p>
      </div>
    </div>
  </div>
</div>
