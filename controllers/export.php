<?php define('BASE','../'); require_once __DIR__.'/../includes/functions.php'; require_role('admin');
header('Content-Type: text/csv'); header('Content-Disposition: attachment;filename="scholarships.csv"');
$out=fopen('php://output','w');
fputcsv($out,['ID','Title','Provider','Category','Country','Deadline','Website','Status']);
foreach(db()->query("SELECT * FROM scholarships") as $r){
  fputcsv($out,[$r['id'],$r['title'],$r['provider'],$r['category'],$r['country'],$r['deadline'],$r['website'],$r['status']]);
}
