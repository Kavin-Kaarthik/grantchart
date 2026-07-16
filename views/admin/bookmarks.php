<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('admin');
$rows=db()->query("SELECT b.id,u.fullname AS name,u.email,s.title,b.created_at FROM bookmarks b JOIN users u ON u.id=b.user_id JOIN scholarships s ON s.id=b.scholarship_id ORDER BY b.id DESC")->fetchAll();
$pageTitle='All Bookmarks'; include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3"><div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9"><div class="card p-3"><h5>All Bookmarks (<?= count($rows) ?>)</h5>
<table class="table"><thead><tr><th>#</th><th>User</th><th>Email</th><th>Scholarship</th><th>Saved</th></tr></thead>
<tbody><?php foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['created_at']) ?></td></tr><?php endforeach; ?></tbody></table>
</div></div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
