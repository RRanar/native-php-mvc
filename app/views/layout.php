<?php
require_once __DIR__ . '/../helpers/functions.php';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'App') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= e(base_url('index.php?route=dashboard')) ?>">TestApp</a>
    <div class="d-flex">
      <?php if (!empty($_SESSION['user'])): ?>
        <span class="navbar-text me-3">Hi, <?= e($_SESSION['user']['first_name']) ?></span>
        <a class="btn btn-outline-light btn-sm" href="<?= e(base_url('index.php?route=logout')) ?>">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm me-2" href="<?= e(base_url('index.php?route=login')) ?>">Login</a>
        <a class="btn btn-primary btn-sm" href="<?= e(base_url('index.php?route=register')) ?>">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container">
  <?php include $viewFile; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
