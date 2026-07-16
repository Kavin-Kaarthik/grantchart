<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('student');
$u=current_user(); $p=get_profile($u['id']);
$pageTitle='Find My Scholarships';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<h4 class="mb-3">Your Matching Scholarships</h4>
<?php if(!$p): ?>
  <div class="alert alert-warning">Please <a href="profile.php">complete your profile</a> first.</div>
<?php else:
  $results = compute_eligibility($p);
  if(!$results): ?><div class="alert alert-info">No scholarships available.</div><?php endif;
  foreach($results as $r): $s=$r['scholarship']; ?>
  <div class="card mb-3 card-schol">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <h5 class="mb-1"><?= e($s['title']) ?> <?php if($r['matched']): ?><span class="badge bg-success">Eligible</span><?php else: ?><span class="badge bg-secondary">Partial Match</span><?php endif; ?></h5>
          <div class="text-muted small mb-2"><i class="bi bi-building"></i> <?= e($s['provider']) ?> · <span class="badge badge-cat"><?= e($s['category']) ?></span></div>
        </div>
        <div class="text-end" style="min-width:180px">
          <div class="small text-muted">Eligibility Score</div>
          <div class="fw-bold text-primary fs-4"><?= $r['score'] ?>%</div>
          <div class="meter"><span style="width:<?= $r['score'] ?>%"></span></div>
        </div>
      </div>
      <div class="row mt-3 g-2">
        <div class="col-md-6">
          <?php foreach($r['reasons'] as $x): ?><div class="reason"><?= e($x) ?></div><?php endforeach; ?>
        </div>
        <div class="col-md-6">
          <?php foreach($r['fails'] as $x): ?><div class="fail"><?= e($x) ?></div><?php endforeach; ?>
        </div>
      </div>
      <div class="mt-3 d-flex gap-2">
        <a class="btn btn-sm btn-primary" href="../../controllers/scholarship_view.php?id=<?= $s['id'] ?>">Details</a>
        <a class="btn btn-sm btn-outline-warning" href="../../controllers/bookmark.php?id=<?= $s['id'] ?>">Save</a>
        <?php if($s['website']): ?><a target="_blank" class="btn btn-sm btn-outline-secondary" href="<?= e($s['website']) ?>">Apply</a><?php endif; ?>
      </div>
    </div>
  </div>
  <?php endforeach;
endif; ?>
</div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
