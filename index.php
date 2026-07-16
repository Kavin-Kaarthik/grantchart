<?php require_once __DIR__.'/includes/functions.php'; $pageTitle='GrantMatch – Discover Scholarships You Deserve';
$latest = db()->query("SELECT * FROM scholarships WHERE status='active' ORDER BY id DESC LIMIT 6")->fetchAll();
include __DIR__.'/includes/header.php'; ?>
<section class="gm-hero">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <h1>Find scholarships you actually qualify for.</h1>
      <p class="lead opacity-75 mt-3">GrantMatch matches your academic profile against thousands of eligibility rules to surface only the scholarships you can realistically win.</p>
      <div class="mt-4 d-flex gap-2 flex-wrap">
        <a href="register.php" class="btn btn-warning btn-lg fw-semibold">Get Started</a>
        <a href="controllers/scholarships.php" class="btn btn-outline-light btn-lg">Browse Scholarships</a>
      </div>
    </div>
    <div class="col-lg-5 text-center">
      <i class="bi bi-mortarboard-fill" style="font-size:12rem;opacity:.85"></i>
    </div>
  </div>
</section>
<h3 class="mb-3">Featured Scholarships</h3>
<div class="row g-3">
<?php foreach($latest as $s): ?>
  <div class="col-md-6 col-lg-4">
    <div class="card card-schol h-100">
      <div class="card-img-top d-flex align-items-center justify-content-center"><i class="bi bi-award-fill text-primary" style="font-size:3rem"></i></div>
      <div class="card-body">
        <span class="badge badge-cat mb-2"><?= e($s['category']) ?></span>
        <h6 class="card-title"><?= e($s['title']) ?></h6>
        <div class="text-muted small mb-2"><i class="bi bi-building"></i> <?= e($s['provider']) ?></div>
        <div class="small"><i class="bi bi-calendar"></i> <span data-countdown="<?= e($s['deadline']) ?>"><?= e($s['deadline']) ?></span></div>
      </div>
      <div class="card-footer bg-white border-0">
        <a class="btn btn-sm btn-primary" href="controllers/scholarship_view.php?id=<?= (int)$s['id'] ?>">View Details</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
