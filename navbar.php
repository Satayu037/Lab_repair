<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
<div class="container">
<a class="navbar-brand fw-bold" href="/lab_repair_system/">
<i class="bi bi-tools"></i> แจ้งซ่อมห้องแล็บ</a>
<ul class="navbar-nav ms-auto">
<?php if(!isset($_SESSION['user_id'])){ ?>
<li class="nav-item"><a class="nav-link" href="/lab_repair_system/auth/login.php">Login</a></li>
<li class="nav-item"><a class="nav-link" href="/lab_repair_system/auth/register.php">Register</a></li>
<?php } else { ?>
<li class="nav-item"><a class="nav-link" href="/lab_repair_system/auth/logout.php">Logout</a></li>
<?php } ?>
</ul>
</div>
</nav>
