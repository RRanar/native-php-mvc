<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
include __DIR__ . '/../partials/flash.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Create an account</h1>
        <form method="POST" action="<?= e(base_url('index.php?route=register_submit')) ?>">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">First name</label>
            <input type="text" name="first_name" class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>" value="<?= e($old['first_name'] ?? '') ?>">
            <div class="invalid-feedback"><?= e($errors['first_name'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Last name</label>
            <input type="text" name="last_name" class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>" value="<?= e($old['last_name'] ?? '') ?>">
            <div class="invalid-feedback"><?= e($errors['last_name'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($old['email'] ?? '') ?>">
            <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Mobile phone</label>
            <input type="text" name="mobile_phone" class="form-control" value="<?= e($old['mobile_phone'] ?? '') ?>">
            <div class="form-text">Optional</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= e($errors['password'] ?? '') ?></div>
          </div>
          <button class="btn btn-primary w-100">Register</button>
        </form>
        <p class="mt-3 mb-0">Already have an account? <a href="<?= e(base_url('index.php?route=login')) ?>">Log in</a></p>
      </div>
    </div>
  </div>
</div>
