<?php define('BASE','../'); require_once __DIR__.'/../includes/functions.php'; require_role('student');
$u=current_user(); $id=(int)($_GET['id']??0);
if($id){
  if(!empty($_GET['remove'])){
    $s=db()->prepare("DELETE FROM bookmarks WHERE user_id=? AND scholarship_id=?");
    $s->execute([$u['id'],$id]); flash('success','Bookmark removed');
  } else {
    try{ $s=db()->prepare("INSERT INTO bookmarks(user_id,scholarship_id) VALUES(?,?)"); $s->execute([$u['id'],$id]); flash('success','Scholarship saved'); }
    catch(PDOException $e){ flash('info','Already bookmarked'); }
  }
}
redirect($_SERVER['HTTP_REFERER'] ?? '../views/student/bookmarks.php');
