<?php require_once __DIR__.'/functions.php'; $u=current_user(); ?>
<!doctype html>
<html lang="en" data-bs-theme="<?= e($_COOKIE['gm_theme']??'light') ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'GrantMatch – Scholarship Discovery') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= defined('BASE')?BASE:'' ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg gm-navbar sticky-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold text-white" href="<?= defined('BASE')?BASE:'' ?>index.php"><i class="bi bi-mortarboard-fill"></i> GrantMatch</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link text-white" href="<?= defined('BASE')?BASE:'' ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="<?= defined('BASE')?BASE:'' ?>controllers/scholarships.php">Scholarships</a></li>
        <?php if($u): ?>
          <?php if($u['role']==='admin'): ?>
            <li class="nav-item"><a class="nav-link text-white" href="<?= defined('BASE')?BASE:'' ?>views/admin/dashboard.php">Admin</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link text-white" href="<?= defined('BASE')?BASE:'' ?>views/student/dashboard.php">Dashboard</a></li>
          <?php endif; ?>
          <li class="nav-item"><span class="nav-link text-white-50">Hi, <?= e($u['fullname']) ?></span></li>
          <li class="nav-item"><a class="btn btn-light btn-sm" href="<?= defined('BASE')?BASE:'' ?>logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link text-white" href="<?= defined('BASE')?BASE:'' ?>login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-warning btn-sm fw-semibold" href="<?= defined('BASE')?BASE:'' ?>register.php">Register</a></li>
        <?php endif; ?>
        <li class="nav-item"><button id="themeBtn" class="btn btn-outline-light btn-sm ms-lg-2" title="Toggle theme"><i class="bi bi-moon-stars"></i></button></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container-fluid px-lg-4 py-3">
<?php foreach(['success','error','info'] as $t): if($m=flash($t)): ?>
  <div class="alert alert-<?= $t==='error'?'danger':$t ?> alert-dismissible fade show"><?= e($m) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; endforeach; ?>
