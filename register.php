<?php require_once __DIR__.'/includes/functions.php'; $pageTitle='Register';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $name=trim($_POST['fullname']??''); $email=trim($_POST['email']??'');
  $pw=$_POST['password']??''; $cf=$_POST['confirm']??'';
  $err=[];
  if(!$name) $err[]='Full name required';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $err[]='Valid email required';
  if(strlen($pw)<8) $err[]='Password must be at least 8 characters';
  if($pw!==$cf) $err[]='Passwords do not match';
  if(!$err){
    $s=db()->prepare("SELECT 1 FROM users WHERE email=?"); $s->execute([$email]);
    if($s->fetchColumn()) $err[]='Email already registered';
  }
  if($err){ flash('error', implode('. ',$err)); }
  else {
    $s=db()->prepare("INSERT INTO users(fullname,email,password,role) VALUES(?,?,?,'student')");
    $s->execute([$name,$email,password_hash($pw,PASSWORD_DEFAULT)]);
    flash('success','Account created. Please login.');
    redirect('login.php');
  }
}
include __DIR__.'/includes/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<div class="card p-4 shadow-sm mt-4">
<h3 class="mb-3">Create your account</h3>
<form method="post" data-validate>
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Full Name</label><input class="form-control" name="fullname" required></div>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required minlength="8"></div>
<div class="mb-3"><label class="form-label">Confirm Password</label><input class="form-control" type="password" name="confirm" required></div>
<button class="btn btn-primary w-100">Register</button>
<div class="text-center mt-3 small">Already have an account? <a href="login.php">Login</a></div>
</form></div></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
