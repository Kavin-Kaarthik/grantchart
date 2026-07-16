<?php require_once __DIR__.'/includes/functions.php'; $pageTitle='Login';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $email=trim($_POST['email']??''); $pw=$_POST['password']??'';
  $s=db()->prepare("SELECT * FROM users WHERE email=?"); $s->execute([$email]);
  $u=$s->fetch();
  if($u && password_verify($pw,$u['password'])){
    unset($u['password']); $_SESSION['user']=$u;
    flash('success','Welcome back, '.$u['fullname']);
    redirect($u['role']==='admin'?'views/admin/dashboard.php':'views/student/dashboard.php');
  } else { flash('error','Invalid credentials'); }
}
include __DIR__.'/includes/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-5">
<div class="card p-4 shadow-sm mt-4">
<h3 class="mb-3">Login</h3>
<form method="post" data-validate>
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-primary w-100">Login</button>
<div class="text-center mt-3 small">No account? <a href="register.php">Register</a></div>
<div class="alert alert-info small mt-3 mb-0">
  <b>Demo:</b> admin@grantmatch.local / student@grantmatch.local · password: <code>admin123</code>
</div>
</form></div></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
