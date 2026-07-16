<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('student');
$u=current_user(); $p=get_profile($u['id']); $pdo=db();
$eligible=[]; if($p) $eligible = array_filter(compute_eligibility($p), fn($x)=>$x['matched']);
$bm = $pdo->prepare("SELECT COUNT(*) FROM bookmarks WHERE user_id=?"); $bm->execute([$u['id']]); $bmCount=$bm->fetchColumn();
$latest = $pdo->query("SELECT * FROM scholarships WHERE status='active' ORDER BY id DESC LIMIT 5")->fetchAll();
$upcoming = $pdo->query("SELECT * FROM scholarships WHERE deadline>=CURDATE() ORDER BY deadline ASC LIMIT 5")->fetchAll();
$pageTitle='Student Dashboard';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<?php if(!$p): ?><div class="alert alert-warning">Please <a href="profile.php">complete your profile</a> to unlock eligibility matching.</div><?php endif; ?>
<div class="row g-3 mb-3">
  <?php
  $cards=[['Eligible Scholarships',count($eligible),'bi-check2-circle','#0a66c2'],
          ['Saved Scholarships',$bmCount,'bi-bookmark-heart','#f5a623'],
          ['Total Scholarships',$pdo->query("SELECT COUNT(*) FROM scholarships")->fetchColumn(),'bi-award','#22c55e'],
          ['Upcoming Deadlines',count($upcoming),'bi-calendar-event','#ef4444']];
  foreach($cards as $c): ?>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="d-flex align-items-center gap-3"><div class="icon" style="background:<?= $c[3] ?>"><i class="bi <?= $c[2] ?>"></i></div><div><div class="text-muted small"><?= $c[0] ?></div><h4 class="mb-0"><?= (int)$c[1] ?></h4></div></div></div></div>
  <?php endforeach; ?>
</div>
<div class="row g-3">
<div class="col-lg-6"><div class="card p-3"><h5>Latest Scholarships</h5><ul class="list-group list-group-flush">
<?php foreach($latest as $s): ?><li class="list-group-item d-flex justify-content-between"><a href="../../controllers/scholarship_view.php?id=<?= $s['id'] ?>"><?= e($s['title']) ?></a><span class="badge bg-light text-dark"><?= e($s['category']) ?></span></li><?php endforeach; ?>
</ul></div></div>
<div class="col-lg-6"><div class="card p-3"><h5>Upcoming Deadlines</h5><ul class="list-group list-group-flush">
<?php foreach($upcoming as $s): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($s['title']) ?></span><span class="text-danger small" data-countdown="<?= e($s['deadline']) ?>"><?= e($s['deadline']) ?></span></li><?php endforeach; ?>
</ul></div></div>
</div>
</div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
