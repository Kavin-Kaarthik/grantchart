<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($u){ header("Location: $u"); exit; }
function flash($k,$v=null){ if($v!==null){ $_SESSION['flash'][$k]=$v; } else { $m=$_SESSION['flash'][$k]??null; unset($_SESSION['flash'][$k]); return $m; } }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.csrf_token().'">'; }
function csrf_check(){ if(($_POST['csrf']??'')!==($_SESSION['csrf']??'')) { http_response_code(419); die('Invalid CSRF token'); } }
function is_logged_in(){ return !empty($_SESSION['user']); }
function current_user(){ return $_SESSION['user'] ?? null; }
function require_login(){ if(!is_logged_in()) redirect('login.php'); }
function require_role($r){ require_login(); if(current_user()['role']!==$r){ http_response_code(403); die('Unauthorized'); } }

function income_bucket($income){
    $i=(float)$income;
    if($i<=150000) return 'Upto 1.5L';
    if($i<=300000) return '1.5L to 3L';
    if($i<=600000) return '3L to 6L';
    return 'Above 6L';
}
function percentage_bucket($p){
    $p=(float)$p;
    if($p>=90) return '90-100';
    if($p>=80) return '80-90';
    if($p>=70) return '70-80';
    if($p>=60) return '60-70';
    return 'Below 60';
}
function country_flag($c){ return (strtolower($c)==='india' || $c==='In') ? 'In' : 'Out'; }

/**
 * Compute eligibility for a profile against all scholarships.
 * Returns array of ['scholarship'=>..., 'score'=>0..100, 'reasons'=>[...], 'matched'=>bool]
 */
function compute_eligibility(array $profile){
    $pdo = db();
    $rows = $pdo->query("SELECT s.*, r.education re, r.gender rg, r.community rc, r.religion rr, r.percentage rp, r.income ri, r.sports rs, r.disability rd, r.exservice rx, r.country rC FROM scholarships s JOIN eligibility_rules r ON r.scholarship_id=s.id WHERE s.status='active'")->fetchAll();
    $stud = [
        'education'  => $profile['education']  ?? '',
        'gender'     => $profile['gender']     ?? '',
        'community'  => $profile['community']  ?? '',
        'religion'   => $profile['religion']   ?? '',
        'percentage' => percentage_bucket($profile['percentage'] ?? 0),
        'income'     => income_bucket($profile['income'] ?? 0),
        'sports'     => $profile['sports']     ?? 'No',
        'disability' => $profile['disability'] ?? 'No',
        'exservice'  => $profile['exservice']  ?? 'No',
        'country'    => country_flag($profile['country'] ?? 'India'),
    ];
    $out = [];
    foreach($rows as $r){
        $checks = [
            ['Education', $stud['education'],  $r['re'], 'Education qualification'],
            ['Gender',    $stud['gender'],     $r['rg'], 'Gender'],
            ['Community', $stud['community'],  $r['rc'], 'Community'],
            ['Religion',  $stud['religion'],   $r['rr'], 'Religion'],
            ['Percentage',$stud['percentage'], $r['rp'], 'Academic percentage'],
            ['Income',    $stud['income'],     $r['ri'], 'Family income bracket'],
            ['Sports',    $stud['sports'],     $r['rs'], 'Sports quota'],
            ['Disability',$stud['disability'], $r['rd'], 'Disability status'],
            ['Ex-service',$stud['exservice'],  $r['rx'], 'Ex-serviceman status'],
            ['Country',   $stud['country'],    $r['rC'], 'Country'],
        ];
        $pass = 0; $reasons = []; $fails=[];
        foreach($checks as $c){
            $allowed = array_map('trim', explode(',', (string)$c[2]));
            if (in_array($c[1], $allowed, true)) { $pass++; $reasons[]="✔ {$c[3]} matched ({$c[1]})"; }
            else { $fails[]="✘ {$c[3]} not matched (yours: {$c[1]}, needs: {$c[2]})"; }
        }
        $score = round(($pass/count($checks))*100);
        $out[] = [
            'scholarship'=>[
                'id'=>$r['id'],'title'=>$r['title'],'provider'=>$r['provider'],
                'description'=>$r['description'],'website'=>$r['website'],
                'category'=>$r['category'],'country'=>$r['country'],
                'deadline'=>$r['deadline'],'image'=>$r['image']
            ],
            'score'=>$score,
            'reasons'=>$reasons,
            'fails'=>$fails,
            'matched'=>$pass===count($checks)
        ];
    }
    usort($out, fn($a,$b)=>$b['score']<=>$a['score']);
    return $out;
}

function get_profile($user_id){
    $s = db()->prepare("SELECT * FROM student_profiles WHERE user_id=?");
    $s->execute([$user_id]);
    return $s->fetch();
}
function is_bookmarked($user_id, $sid){
    $s = db()->prepare("SELECT 1 FROM bookmarks WHERE user_id=? AND scholarship_id=?");
    $s->execute([$user_id,$sid]);
    return (bool)$s->fetchColumn();
}

function csrf_qs(){ return 'csrf='.urlencode(csrf_token()); }
function csrf_check_get(){ if(($_GET['csrf']??'')!==($_SESSION['csrf']??'')) { http_response_code(419); die('Invalid CSRF token'); } }
