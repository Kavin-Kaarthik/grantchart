<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('admin');
$pdo=db(); $sid=(int)($_GET['scholarship_id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $sid=(int)$_POST['scholarship_id']; $rid=(int)($_POST['rule_id']??0);
  $f=['education','gender','community','religion','percentage','income','sports','disability','exservice','country'];
  $v=[]; foreach($f as $k) $v[$k]=trim($_POST[$k]??'');
  if($rid){ $st=$pdo->prepare("UPDATE eligibility_rules SET education=?,gender=?,community=?,religion=?,percentage=?,income=?,sports=?,disability=?,exservice=?,country=? WHERE id=?"); $st->execute([...array_values($v),$rid]); }
  else { $st=$pdo->prepare("INSERT INTO eligibility_rules(scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country) VALUES(?,?,?,?,?,?,?,?,?,?,?)"); $st->execute([$sid,...array_values($v)]); }
  flash('success','Rule saved'); redirect('rules.php?scholarship_id='.$sid);
}
if(($_GET['action']??'')==='delete' && !empty($_GET['id'])){ csrf_check_get(); $pdo->prepare("DELETE FROM eligibility_rules WHERE id=?")->execute([(int)$_GET['id']]); flash('success','Deleted'); redirect('rules.php?scholarship_id='.$sid); }
$scholars=$pdo->query("SELECT id,title FROM scholarships ORDER BY title")->fetchAll();
$rules=[]; if($sid){ $st=$pdo->prepare("SELECT * FROM eligibility_rules WHERE scholarship_id=?"); $st->execute([$sid]); $rules=$st->fetchAll(); }
$pageTitle='Manage Rules';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<div class="card p-3 mb-3">
<form class="row g-2"><div class="col-md-9"><select name="scholarship_id" class="form-select" onchange="this.form.submit()"><option value="">Select scholarship</option><?php foreach($scholars as $s): ?><option value="<?= $s['id'] ?>" <?= $sid===(int)$s['id']?'selected':'' ?>><?= e($s['title']) ?></option><?php endforeach; ?></select></div></form>
</div>
<?php if($sid): ?>
<div class="card p-3 mb-3"><h6>Add / Edit Rule</h6>
<form method="post" class="row g-2"><?= csrf_field() ?>
<input type="hidden" name="scholarship_id" value="<?= $sid ?>">
<input type="hidden" name="rule_id" id="rule_id" value="">
<?php foreach(['education','gender','community','religion','percentage','income','sports','disability','exservice','country'] as $k): ?>
<div class="col-md-3"><label class="small"><?= ucfirst($k) ?></label><input class="form-control form-control-sm" name="<?= $k ?>" placeholder="comma-separated"></div>
<?php endforeach; ?>
<div class="col-12"><small class="text-muted">Enter allowed values comma-separated (e.g. "Undergraduate,Postgraduate"). Use buckets: Percentage: 90-100, 80-90, 70-80; Income: Upto 1.5L, 1.5-3L, 3-8L, Above 8L; Sports/Disability/Ex-service: Yes,No.</small></div>
<div class="col-12"><button class="btn btn-primary">Save Rule</button></div>
</form></div>
<div class="card p-3"><h6>Existing Rules</h6>
<div class="table-responsive"><table class="table table-sm">
<thead><tr><th>ID</th><th>Edu</th><th>Gender</th><th>Community</th><th>Religion</th><th>%</th><th>Income</th><th>Sports</th><th>Disability</th><th>Ex-serv</th><th>Country</th><th></th></tr></thead>
<tbody><?php foreach($rules as $r): ?>
<tr><td><?= $r['id'] ?></td><td><?= e($r['education']) ?></td><td><?= e($r['gender']) ?></td><td><?= e($r['community']) ?></td><td><?= e($r['religion']) ?></td><td><?= e($r['percentage']) ?></td><td><?= e($r['income']) ?></td><td><?= e($r['sports']) ?></td><td><?= e($r['disability']) ?></td><td><?= e($r['exservice']) ?></td><td><?= e($r['country']) ?></td>
<td><a class="btn btn-sm btn-outline-danger" data-confirm="Delete rule?" href="?scholarship_id=<?= $sid ?>&action=delete&id=<?= $r['id'] ?>&<?= csrf_qs() ?>"><i class="bi bi-trash"></i></a></td></tr>
<?php endforeach; if(!$rules): ?><tr><td colspan="12" class="text-muted">No rules yet.</td></tr><?php endif; ?>
</tbody></table></div>
</div>
<?php endif; ?>
</div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
