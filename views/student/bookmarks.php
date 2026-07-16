<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('student');
$u=current_user();
$s=db()->prepare("SELECT s.* FROM bookmarks b JOIN scholarships s ON s.id=b.scholarship_id WHERE b.user_id=? ORDER BY b.id DESC");
$s->execute([$u['id']]); $rows=$s->fetchAll();
$pageTitle='Saved Scholarships';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<h4>Saved Scholarships</h4>
<div class="row g-3">
<?php foreach($rows as $s): ?>
<div class="col-md-6 col-lg-4"><div class="card card-schol h-100 p-3">
<h6><?= e($s['title']) ?></h6>
<div class="small text-muted mb-2"><?= e($s['provider']) ?></div>
<div class="mt-2 d-flex gap-2">
<a href="../../controllers/scholarship_view.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-primary">View</a>
<a href="../../controllers/bookmark.php?id=<?= $s['id'] ?>&remove=1" data-confirm="Remove bookmark?" class="btn btn-sm btn-outline-danger">Remove</a>
</div></div></div>
<?php endforeach; if(!$rows): ?><div class="col-12"><div class="alert alert-info">No saved scholarships yet.</div></div><?php endif; ?>
</div></div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
