<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('admin');
$pdo=db();
$stats=['Scholarships'=>$pdo->query("SELECT COUNT(*) FROM scholarships")->fetchColumn(),
        'Students'=>$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
        'Bookmarks'=>$pdo->query("SELECT COUNT(*) FROM bookmarks")->fetchColumn(),
        'Rules'=>$pdo->query("SELECT COUNT(*) FROM eligibility_rules")->fetchColumn()];
$catData=$pdo->query("SELECT category,COUNT(*) c FROM scholarships GROUP BY category")->fetchAll();
$pageTitle='Admin Dashboard';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<h4 class="mb-3">Admin Dashboard</h4>
<div class="row g-3 mb-3">
<?php $icons=['bi-award','bi-people','bi-bookmark-heart','bi-list-check']; $colors=['#0a66c2','#22c55e','#f5a623','#8b5cf6']; $i=0;
foreach($stats as $k=>$v): ?>
<div class="col-md-3"><div class="card stat-card p-3"><div class="d-flex align-items-center gap-3"><div class="icon" style="background:<?= $colors[$i] ?>"><i class="bi <?= $icons[$i] ?>"></i></div><div><div class="text-muted small"><?= $k ?></div><h4 class="mb-0"><?= (int)$v ?></h4></div></div></div></div>
<?php $i++; endforeach; ?>
</div>
<div class="card p-3"><h5>Scholarships by Category</h5>
<canvas id="catChart" height="120"></canvas>
<script>
const ctx=document.getElementById('catChart');
new Chart(ctx,{type:'bar',data:{labels:<?= json_encode(array_column($catData,'category')) ?>,datasets:[{label:'Count',data:<?= json_encode(array_map('intval',array_column($catData,'c'))) ?>,backgroundColor:'#0a66c2'}]},options:{plugins:{legend:{display:false}}}});
</script></div>
<div class="mt-3 d-flex gap-2">
<a href="scholarships.php" class="btn btn-primary"><i class="bi bi-award"></i> Manage Scholarships</a>
<a href="rules.php" class="btn btn-outline-primary"><i class="bi bi-list-check"></i> Manage Rules</a>
<a href="students.php" class="btn btn-outline-primary"><i class="bi bi-people"></i> View Students</a>
<a href="../../controllers/export.php" class="btn btn-outline-success"><i class="bi bi-download"></i> Export CSV</a>
</div>
</div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
