<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('admin');
$pdo=db(); $action=$_GET['action']??'list'; $id=(int)($_GET['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $d=['title','provider','category','country','deadline','website','description','image','status'];
  $v=[]; foreach($d as $k) $v[$k]=trim($_POST[$k]??'');
  if($id){
    $st=$pdo->prepare("UPDATE scholarships SET title=?,provider=?,category=?,country=?,deadline=?,website=?,description=?,image=?,status=? WHERE id=?");
    $st->execute([...array_values($v),$id]); flash('success','Updated');
  } else {
    $st=$pdo->prepare("INSERT INTO scholarships(title,provider,category,country,deadline,website,description,image,status) VALUES(?,?,?,?,?,?,?,?,?)");
    $st->execute(array_values($v)); flash('success','Created');
  }
  redirect('scholarships.php');
}
if($action==='delete' && $id){ csrf_check_get(); $pdo->prepare("DELETE FROM scholarships WHERE id=?")->execute([$id]); flash('success','Deleted'); redirect('scholarships.php'); }
$editing = null;
if($action==='edit' && $id){ $st=$pdo->prepare("SELECT * FROM scholarships WHERE id=?"); $st->execute([$id]); $editing=$st->fetch(); }
if($action==='new'){ $editing=['title'=>'','provider'=>'','category'=>'','country'=>'India','deadline'=>date('Y-m-d'),'website'=>'','description'=>'','image'=>'','status'=>'active']; }
$rows=$pdo->query("SELECT * FROM scholarships ORDER BY id DESC")->fetchAll();
$pageTitle='Manage Scholarships';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<?php if($editing): ?>
<div class="card p-4 mb-3"><h5><?= $id?'Edit':'New' ?> Scholarship</h5>
<form method="post" class="row g-2" data-validate><?= csrf_field() ?>
<div class="col-md-6"><label>Title</label><input required class="form-control" name="title" value="<?= e($editing['title']) ?>"></div>
<div class="col-md-6"><label>Provider</label><input required class="form-control" name="provider" value="<?= e($editing['provider']) ?>"></div>
<div class="col-md-4"><label>Category</label><input class="form-control" name="category" value="<?= e($editing['category']) ?>"></div>
<div class="col-md-4"><label>Country</label><input class="form-control" name="country" value="<?= e($editing['country']) ?>"></div>
<div class="col-md-4"><label>Deadline</label><input type="date" class="form-control" name="deadline" value="<?= e($editing['deadline']) ?>"></div>
<div class="col-md-8"><label>Website</label><input type="url" class="form-control" name="website" value="<?= e($editing['website']) ?>"></div>
<div class="col-md-4"><label>Status</label><select class="form-select" name="status"><option value="active" <?= $editing['status']==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= $editing['status']==='inactive'?'selected':'' ?>>Inactive</option></select></div>
<div class="col-12"><label>Description</label><textarea class="form-control" name="description" rows="4"><?= e($editing['description']) ?></textarea></div>
<div class="col-12"><label>Image URL</label><input class="form-control" name="image" value="<?= e($editing['image']) ?>"></div>
<div class="col-12"><button class="btn btn-primary">Save</button> <a href="scholarships.php" class="btn btn-outline-secondary">Cancel</a></div>
</form></div>
<?php endif; ?>
<div class="card p-3">
<div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">All Scholarships</h5><a class="btn btn-primary" href="?action=new"><i class="bi bi-plus"></i> New</a></div>
<div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>ID</th><th>Title</th><th>Provider</th><th>Category</th><th>Deadline</th><th>Status</th><th></th></tr></thead>
<tbody><?php foreach($rows as $r): ?>
<tr><td><?= $r['id'] ?></td><td><?= e($r['title']) ?></td><td><?= e($r['provider']) ?></td><td><?= e($r['category']) ?></td><td><?= e($r['deadline']) ?></td>
<td><span class="badge bg-<?= $r['status']==='active'?'success':'secondary' ?>"><?= $r['status'] ?></span></td>
<td>
<a class="btn btn-sm btn-outline-primary" href="?action=edit&id=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a>
<a class="btn btn-sm btn-outline-danger" data-confirm="Delete this scholarship?" href="?action=delete&id=<?= $r['id'] ?>&<?= csrf_qs() ?>"><i class="bi bi-trash"></i></a>
<a class="btn btn-sm btn-outline-secondary" href="rules.php?scholarship_id=<?= $r['id'] ?>"><i class="bi bi-list-check"></i> Rules</a>
</td></tr>
<?php endforeach; ?></tbody></table></div>
</div>
</div></div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
