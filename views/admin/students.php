<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('admin');
$rows=db()->query("SELECT u.id,u.fullname AS name,u.email,u.created_at,p.education,p.gender,p.community,p.percentage,p.income FROM users u LEFT JOIN student_profiles p ON p.user_id=u.id WHERE u.role='student' ORDER BY u.id DESC")->fetchAll();
$pageTitle='Students';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<div class="card p-3"><h5>Registered Students (<?= count($rows) ?>)</h5>
<div class="table-responsive"><table class="table table-hover">
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Education</th><th>Gender</th><th>Community</th><th>%</th><th>Income</th><th>Joined</th></tr></thead>
<tbody><?php foreach($rows as $r): ?>
<tr><td><?= $r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['education']) ?></td><td><?= e($r['gender']) ?></td><td><?= e($r['community']) ?></td><td><?= e($r['percentage']) ?></td><td><?= e($r['income']) ?></td><td><?= e($r['created_at']) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
</div></div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
