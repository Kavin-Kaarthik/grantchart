<?php define('BASE','../../'); require_once __DIR__.'/../../includes/functions.php'; require_role('student');
$u=current_user(); $pdo=db(); $p=get_profile($u['id']);
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $f=['education'=>'','gender'=>'','community'=>'','religion'=>'','percentage'=>0,'income'=>0,'sports'=>'No','disability'=>'No','exservice'=>'No','country'=>'India'];
  foreach($f as $k=>$_) $f[$k]=trim($_POST[$k]??'');
  if($f['percentage']<0||$f['percentage']>100){flash('error','Percentage must be 0-100');}
  elseif((float)$f['income']<0){flash('error','Income cannot be negative');}
  else {
    if($p){
      $s=$pdo->prepare("UPDATE student_profiles SET education=?,gender=?,community=?,religion=?,percentage=?,income=?,sports=?,disability=?,exservice=?,country=? WHERE user_id=?");
      $s->execute([$f['education'],$f['gender'],$f['community'],$f['religion'],$f['percentage'],$f['income'],$f['sports'],$f['disability'],$f['exservice'],$f['country'],$u['id']]);
    } else {
      $s=$pdo->prepare("INSERT INTO student_profiles(user_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
      $s->execute([$u['id'],$f['education'],$f['gender'],$f['community'],$f['religion'],$f['percentage'],$f['income'],$f['sports'],$f['disability'],$f['exservice'],$f['country']]);
    }
    flash('success','Profile saved'); redirect('profile.php');
  }
  $p=array_merge((array)$p,$f);
}
$pageTitle='My Profile';
include __DIR__.'/../../includes/header.php'; ?>
<div class="row g-3">
<div class="col-lg-3"><?php include __DIR__.'/../../includes/sidebar.php'; ?></div>
<div class="col-lg-9">
<div class="card p-4">
<h4 class="mb-3">My Profile</h4>
<form method="post" class="row g-3" data-validate>
<?= csrf_field() ?>
<div class="col-md-6"><label class="form-label">Education</label>
<select name="education" class="form-select" required>
<?php foreach(['Undergraduate','Postgraduate','Doctrate'] as $v): ?><option <?= ($p['education']??'')===$v?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-6"><label class="form-label">Gender</label>
<select name="gender" class="form-select" required>
<?php foreach(['Male','Female'] as $v): ?><option <?= ($p['gender']??'')===$v?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-6"><label class="form-label">Community</label>
<select name="community" class="form-select" required>
<?php foreach(['General','OBC','SC/ST','Minority'] as $v): ?><option <?= ($p['community']??'')===$v?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-6"><label class="form-label">Religion</label>
<select name="religion" class="form-select" required>
<?php foreach(['Hindu','Muslim','Chirstian','Others'] as $v): ?><option <?= ($p['religion']??'')===$v?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-6"><label class="form-label">Annual Percentage</label><input class="form-control" name="percentage" type="number" step="0.01" min="0" max="100" value="<?= e($p['percentage']??'') ?>" required></div>
<div class="col-md-6"><label class="form-label">Annual Family Income (₹)</label><input class="form-control" name="income" type="number" min="0" value="<?= e($p['income']??'') ?>" required></div>
<div class="col-md-4"><label class="form-label">Sports Quota</label><select class="form-select" name="sports"><option <?= ($p['sports']??'')==='No'?'selected':'' ?>>No</option><option <?= ($p['sports']??'')==='Yes'?'selected':'' ?>>Yes</option></select></div>
<div class="col-md-4"><label class="form-label">Disability</label><select class="form-select" name="disability"><option <?= ($p['disability']??'')==='No'?'selected':'' ?>>No</option><option <?= ($p['disability']??'')==='Yes'?'selected':'' ?>>Yes</option></select></div>
<div class="col-md-4"><label class="form-label">Ex-serviceman</label><select class="form-select" name="exservice"><option <?= ($p['exservice']??'')==='No'?'selected':'' ?>>No</option><option <?= ($p['exservice']??'')==='Yes'?'selected':'' ?>>Yes</option></select></div>
<div class="col-md-6"><label class="form-label">Country</label><input class="form-control" name="country" value="<?= e($p['country']??'India') ?>"></div>
<div class="col-12"><button class="btn btn-primary">Save Profile</button>
<a href="eligibility.php" class="btn btn-success ms-2">Find My Scholarships</a></div>
</form>
</div>
</div>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
