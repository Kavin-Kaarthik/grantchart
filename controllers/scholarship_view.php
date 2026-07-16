<?php define('BASE','../'); require_once __DIR__.'/../includes/functions.php';
$id=(int)($_GET['id']??0);
$s=db()->prepare("SELECT * FROM scholarships WHERE id=?"); $s->execute([$id]); $row=$s->fetch();
if(!$row){ http_response_code(404); include __DIR__.'/../includes/header.php'; echo '<div class="alert alert-danger">Scholarship not found (404).</div>'; include __DIR__.'/../includes/footer.php'; exit; }
$rule=db()->prepare("SELECT * FROM eligibility_rules WHERE scholarship_id=?"); $rule->execute([$id]); $r=$rule->fetch();
$pageTitle=$row['title'];
include __DIR__.'/../includes/header.php'; ?>
<div class="card p-4">
<span class="badge badge-cat"><?= e($row['category']) ?></span>
<h2 class="mt-2"><?= e($row['title']) ?></h2>
<div class="text-muted mb-2"><i class="bi bi-building"></i> <?= e($row['provider']) ?> · <i class="bi bi-geo"></i> <?= e($row['country']) ?> · <i class="bi bi-calendar"></i> <span data-countdown="<?= e($row['deadline']) ?>"><?= e($row['deadline']) ?></span></div>
<p class="mt-2"><?= nl2br(e($row['description'])) ?></p>
<?php if($row['website']): ?><a class="btn btn-primary" target="_blank" href="<?= e($row['website']) ?>"><i class="bi bi-box-arrow-up-right"></i> Official Website</a><?php endif; ?>
<?php if(is_logged_in() && current_user()['role']==='student'): ?>
<a class="btn btn-outline-warning ms-2" href="bookmark.php?id=<?= $row['id'] ?>"><i class="bi bi-bookmark"></i> Save</a>
<?php endif; ?>
</div>
<?php if($r): ?>
<div class="card p-4 mt-3"><h5>Eligibility Rules</h5>
<div class="row g-2">
<?php foreach(['education'=>'Education','gender'=>'Gender','community'=>'Community','religion'=>'Religion','percentage'=>'Percentage','income'=>'Income','sports'=>'Sports','disability'=>'Disability','exservice'=>'Ex-serviceman','country'=>'Country'] as $k=>$lbl): ?>
<div class="col-md-6"><b><?= $lbl ?>:</b> <?= e($r[$k]) ?></div>
<?php endforeach; ?>
</div></div>
<?php endif; ?>
<?php include __DIR__.'/../includes/footer.php'; ?>
