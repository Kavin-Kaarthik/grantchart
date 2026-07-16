<?php $u=current_user(); $isAdmin=$u && $u['role']==='admin'; $base=defined('BASE')?BASE:''; ?>
<aside class="gm-sidebar">
  <div class="p-3 border-bottom"><span class="badge bg-primary"><?= $isAdmin?'ADMIN':'STUDENT' ?></span></div>
  <ul class="nav flex-column p-2">
  <?php if($isAdmin): ?>
    <li><a class="nav-link" href="<?= $base ?>views/admin/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a class="nav-link" href="<?= $base ?>views/admin/scholarships.php"><i class="bi bi-award"></i> Scholarships</a></li>
    <li><a class="nav-link" href="<?= $base ?>views/admin/rules.php"><i class="bi bi-list-check"></i> Eligibility Rules</a></li>
    <li><a class="nav-link" href="<?= $base ?>views/admin/students.php"><i class="bi bi-people"></i> Students</a></li>
    <li><a class="nav-link" href="<?= $base ?>views/admin/bookmarks.php"><i class="bi bi-bookmark"></i> Bookmarks</a></li>
    <li><a class="nav-link" href="<?= $base ?>controllers/export.php?type=csv"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a></li>
  <?php else: ?>
    <li><a class="nav-link" href="<?= $base ?>views/student/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a class="nav-link" href="<?= $base ?>views/student/profile.php"><i class="bi bi-person-badge"></i> My Profile</a></li>
    <li><a class="nav-link" href="<?= $base ?>views/student/eligibility.php"><i class="bi bi-check2-circle"></i> Find Scholarships</a></li>
    <li><a class="nav-link" href="<?= $base ?>controllers/scholarships.php"><i class="bi bi-award"></i> Browse All</a></li>
    <li><a class="nav-link" href="<?= $base ?>views/student/bookmarks.php"><i class="bi bi-bookmark-heart"></i> Saved</a></li>
  <?php endif; ?>
  </ul>
</aside>
