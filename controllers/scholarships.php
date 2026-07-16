<?php define('BASE','../'); require_once __DIR__.'/../includes/functions.php';
$pdo=db();
$q=trim($_GET['q']??''); $country=$_GET['country']??''; $cat=$_GET['category']??'';
$where="WHERE s.status='active'"; $args=[];
if($q){ $where.=" AND (s.title LIKE ? OR s.provider LIKE ? OR s.category LIKE ? OR s.country LIKE ?)"; $like="%$q%"; $args=array_merge($args,[$like,$like,$like,$like]); }
if($country){ $where.=" AND s.country=?"; $args[]=$country; }
if($cat){ $where.=" AND s.category=?"; $args[]=$cat; }
$page=max(1,(int)($_GET['page']??1)); $per=9; $off=($page-1)*$per;
$cnt=$pdo->prepare("SELECT COUNT(*) FROM scholarships s $where"); $cnt->execute($args); $total=$cnt->fetchColumn();
$st=$pdo->prepare("SELECT s.* FROM scholarships s $where ORDER BY s.deadline ASC LIMIT $per OFFSET $off"); $st->execute($args); $rows=$st->fetchAll();
$countries=$pdo->query("SELECT DISTINCT country FROM scholarships")->fetchAll(PDO::FETCH_COLUMN);
$cats=$pdo->query("SELECT DISTINCT category FROM scholarships")->fetchAll(PDO::FETCH_COLUMN);
$pageTitle='Browse Scholarships';
include __DIR__.'/../includes/header.php'; ?>
<h3 class="mb-3">Browse Scholarships</h3>
<form class="row g-2 mb-3">
<div class="col-md-5"><input class="form-control" name="q" placeholder="Search by name, provider, country, category" value="<?= e($q) ?>"></div>
<div class="col-md-3"><select class="form-select" name="country"><option value="">All Countries</option><?php foreach($countries as $c): ?><option <?= $country===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><select class="form-select" name="category"><option value="">All Categories</option><?php foreach($cats as $c): ?><option <?= $cat===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
<div class="col-md-1"><button class="btn btn-primary w-100"><i class="bi bi-search"></i></button></div>
</form>
<div class="row g-3">
<?php foreach($rows as $s): ?>
<div class="col-md-6 col-lg-4"><div class="card card-schol h-100">
<div class="card-img-top d-flex align-items-center justify-content-center"><i class="bi bi-award-fill text-primary" style="font-size:3rem"></i></div>
<div class="card-body">
<span class="badge badge-cat mb-2"><?= e($s['category']) ?></span>
<h6><?= e($s['title']) ?></h6>
<div class="text-muted small"><?= e($s['provider']) ?></div>
<div class="small mt-1"><i class="bi bi-geo"></i> <?= e($s['country']) ?> · <i class="bi bi-calendar"></i> <span data-countdown="<?= e($s['deadline']) ?>"><?= e($s['deadline']) ?></span></div>
</div>
<div class="card-footer bg-white border-0 d-flex gap-2">
<a class="btn btn-sm btn-primary" href="scholarship_view.php?id=<?= $s['id'] ?>">Details</a>
<?php if(is_logged_in() && current_user()['role']==='student'): ?>
<a class="btn btn-sm btn-outline-warning" href="bookmark.php?id=<?= $s['id'] ?>"><i class="bi bi-bookmark"></i></a>
<?php endif; ?>
</div>
</div></div>
<?php endforeach; if(!$rows): ?><div class="col-12"><div class="alert alert-info">No scholarships found.</div></div><?php endif; ?>
</div>
<?php $pages=max(1,ceil($total/$per)); if($pages>1): ?>
<nav class="mt-4"><ul class="pagination">
<?php for($i=1;$i<=$pages;$i++): $qs=http_build_query(array_merge($_GET,['page'=>$i])); ?>
<li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="?<?= $qs ?>"><?= $i ?></a></li>
<?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php include __DIR__.'/../includes/footer.php'; ?>
