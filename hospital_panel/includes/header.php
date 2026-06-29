<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — HospitalPanel' : 'HospitalPanel — Healthcare Management System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink:#e91e8c; --pink-light:#fce4f3; --pink-dark:#b5156c;
            --blue:#1565c0; --blue-light:#e3f0ff; --blue-dark:#0d47a1;
            --white:#ffffff; --gray-bg:#f8f9fc; --gray-text:#6c757d;
            --dark:#1a1a2e; --shadow:0 4px 24px rgba(233,30,140,.10);
        }
        *{box-sizing:border-box;}
        body{font-family:'Poppins',sans-serif;background:var(--gray-bg);color:var(--dark);min-height:100vh;}
        /* TOPBAR */
        .topbar{background:var(--dark);color:rgba(255,255,255,.7);font-size:.78rem;padding:6px 0;}
        .topbar a{color:var(--pink-light);text-decoration:none;} .topbar a:hover{color:#fff;}
        /* NAVBAR */
        .navbar-main{background:linear-gradient(135deg,var(--pink-dark) 0%,var(--pink) 45%,var(--blue) 100%);box-shadow:0 4px 20px rgba(0,0,0,.18);padding:0;}
        .navbar-main .navbar-brand{font-family:'Playfair Display',serif;font-size:1.5rem;color:#fff!important;padding:14px 20px;letter-spacing:1px;}
        .navbar-main .navbar-brand span{color:#ffe0f5;font-size:.82rem;display:block;font-family:'Poppins',sans-serif;font-weight:300;letter-spacing:3px;}
        .navbar-main .nav-link{color:rgba(255,255,255,.88)!important;font-weight:500;font-size:.82rem;padding:20px 13px!important;letter-spacing:.4px;text-transform:uppercase;transition:all .3s;position:relative;}
        .navbar-main .nav-link::after{content:'';position:absolute;bottom:0;left:50%;right:50%;height:3px;background:#fff;border-radius:3px 3px 0 0;transition:all .3s;}
        .navbar-main .nav-link:hover,.navbar-main .nav-link.active{color:#fff!important;background:rgba(255,255,255,.12);}
        .navbar-main .nav-link:hover::after,.navbar-main .nav-link.active::after{left:10%;right:10%;}
        .navbar-main .dropdown-menu{background:var(--dark);border:none;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,.25);margin-top:0;}
        .navbar-main .dropdown-item{color:rgba(255,255,255,.8);font-size:.83rem;padding:10px 18px;transition:all .2s;}
        .navbar-main .dropdown-item:hover{background:var(--pink);color:#fff;}
        .navbar-toggler{border-color:rgba(255,255,255,.5)!important;}
        .navbar-toggler-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255%2c255%2c255%2c1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")!important;}
        /* PAGE HEADER */
        .page-header{background:linear-gradient(135deg,var(--pink-dark),var(--pink) 50%,var(--blue));color:#fff;padding:48px 0 36px;margin-bottom:36px;position:relative;overflow:hidden;}
        .page-header::before{content:'';position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.06);border-radius:50%;}
        .page-header h1{font-family:'Playfair Display',serif;font-size:2.2rem;margin:0;}
        .page-header p{opacity:.85;margin:6px 0 0;font-size:.95rem;}
        .page-header .breadcrumb{background:transparent;margin:0;padding:8px 0 0;}
        .page-header .breadcrumb-item+.breadcrumb-item::before{color:rgba(255,255,255,.5);}
        .page-header .breadcrumb-item,.page-header .breadcrumb-item a{color:rgba(255,255,255,.8);font-size:.83rem;text-decoration:none;}
        .page-header .breadcrumb-item.active{color:#fff;}
        /* CARDS */
        .card{border:none;border-radius:16px;box-shadow:0 2px 16px rgba(0,0,0,.07);transition:transform .3s,box-shadow .3s;}
        .card:hover{transform:translateY(-4px);box-shadow:0 8px 32px rgba(233,30,140,.12);}
        .card-header{border-radius:16px 16px 0 0!important;border-bottom:none;padding:18px 24px;}
        .card-header.pink{background:linear-gradient(135deg,var(--pink),var(--pink-dark));color:#fff;}
        .card-header.blue{background:linear-gradient(135deg,var(--blue),var(--blue-dark));color:#fff;}
        /* BUTTONS */
        .btn-pink{background:linear-gradient(135deg,var(--pink),var(--pink-dark));color:#fff;border:none;border-radius:8px;font-weight:600;transition:all .3s;}
        .btn-pink:hover{background:linear-gradient(135deg,var(--pink-dark),var(--pink));color:#fff;transform:translateY(-2px);box-shadow:0 4px 16px rgba(233,30,140,.35);}
        .btn-blue{background:linear-gradient(135deg,var(--blue),var(--blue-dark));color:#fff;border:none;border-radius:8px;font-weight:600;transition:all .3s;}
        .btn-blue:hover{background:linear-gradient(135deg,var(--blue-dark),var(--blue));color:#fff;transform:translateY(-2px);box-shadow:0 4px 16px rgba(21,101,192,.35);}
        .btn-outline-pink{border:2px solid var(--pink);color:var(--pink);border-radius:8px;font-weight:600;transition:all .3s;}
        .btn-outline-pink:hover{background:var(--pink);color:#fff;}
        /* FORMS */
        .form-control,.form-select{border:2px solid #e8e8e8;border-radius:10px;padding:10px 16px;font-size:.9rem;transition:border-color .3s,box-shadow .3s;}
        .form-control:focus,.form-select:focus{border-color:var(--pink);box-shadow:0 0 0 3px rgba(233,30,140,.12);outline:none;}
        .form-label{font-weight:600;color:var(--dark);font-size:.87rem;margin-bottom:6px;}
        .required-star{color:var(--pink);}
        /* TABLE */
        .table-custom thead{background:linear-gradient(135deg,var(--pink-dark),var(--pink));color:#fff;}
        .table-custom thead th{font-weight:600;padding:14px 16px;border:none;font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;}
        .table-custom tbody tr{transition:background .2s;}
        .table-custom tbody tr:hover{background:var(--pink-light);}
        .table-custom td{padding:13px 16px;vertical-align:middle;font-size:.86rem;border-bottom:1px solid #f0f0f0;}
        /* STATUS PILLS */
        .pill{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:.72rem;font-weight:600;}
        .pill-active{background:#e6f9f0;color:#1a7a4a;} .pill-inactive{background:#ffeaea;color:#c62828;}
        .pill-available{background:#e6f9f0;color:#1a7a4a;} .pill-out{background:#fff3e0;color:#e65100;}
        .pill-leave{background:#fff8e1;color:#f57f17;} .pill-govt{background:var(--blue-light);color:var(--blue-dark);}
        .pill-private{background:var(--pink-light);color:var(--pink-dark);}
        /* STAT CARD */
        .stat-card{border-radius:16px;padding:24px;position:relative;overflow:hidden;}
        .stat-card::after{content:'';position:absolute;bottom:-20px;right:-20px;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.12);}
        .stat-card .stat-icon{font-size:2.2rem;margin-bottom:8px;display:block;}
        .stat-card .stat-num{font-size:1.9rem;font-weight:800;color:#fff;}
        .stat-card .stat-label{color:rgba(255,255,255,.8);font-size:.83rem;font-weight:500;}
        /* MISC */
        .alert{border-radius:12px;border:none;font-size:.9rem;}
        .alert-success{background:#e6f9f0;color:#1a7a4a;} .alert-danger{background:#ffeaea;color:#c62828;} .alert-info{background:var(--blue-light);color:var(--blue-dark);}
        .section-divider{border:none;height:3px;background:linear-gradient(to right,var(--pink),var(--blue));border-radius:3px;margin:8px 0 24px;}
        .avatar-circle{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem;color:#fff;flex-shrink:0;}
        .text-pink{color:var(--pink)!important;} .text-blue{color:var(--blue)!important;}
        .bg-pink-light{background:var(--pink-light);} .bg-blue-light{background:var(--blue-light);}
        .search-box{position:relative;} .search-box input{padding-left:44px;}
        .search-box .bi-search{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray-text);}
        .hosp-card{border-radius:20px;overflow:hidden;transition:all .3s;}
        .hosp-card:hover{transform:translateY(-6px);box-shadow:0 12px 40px rgba(233,30,140,.15)!important;}
        ::-webkit-scrollbar{width:8px;} ::-webkit-scrollbar-track{background:#f1f1f1;}
        ::-webkit-scrollbar-thumb{background:linear-gradient(var(--pink),var(--blue));border-radius:4px;}
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
            <div>
                <i class="bi bi-telephone-fill me-1"></i> Emergency: <a href="tel:1122">1122</a>
                &nbsp;|&nbsp;
            </div>
            <div><i class="bi bi-clock-fill me-1"></i> Mon–Sat: 8 AM – 8 PM</div>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-main navbar-expand-lg">
    <div class="container-fluid">
       <div class="logo">
  <img  class="rounded-circle" src="assets/images/logo.png" alt="" width="82px" onerror="this.style.display='none'">
</div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <?php
                $cur = basename($_SERVER['PHP_SELF']);
                $loggedIn = is_hospital_logged_in();
                ?>

                <?php if ($loggedIn): ?>
                    <li class="nav-item">
                        <a class="nav-link <?=in_array($cur,['dashboard.php'])?'active':''?>" href="dashboard.php">
                            <i class="bi bi-bar-chart me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?=in_array($cur,['my_profile.php','edit_hospital.php'])?'active':''?>" href="my_profile.php">
                            <i class="bi bi-hospital me-1"></i>My Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?=in_array($cur,['patients.php','add_patient.php','edit_patient.php','delete_patient.php'])?'active':''?>" href="patients.php">
                            <i class="bi bi-people me-1"></i>Patients
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?=in_array($cur,['appointments.php'])?'active':''?>" href="appointments.php">
                            <i class="bi bi-calendar-check me-1"></i>Appointments
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?=in_array($cur,['add_doctor.php','edit_doctor.php','delete_doctor.php','view_doctor.php','add_vaccine.php','edit_vaccine.php','delete_vaccine.php'])?'active':''?>" href="#" id="hospDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-gear me-1"></i><?=htmlspecialchars($_SESSION['hospital_name'] ?? 'Manage')?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="add_doctor.php"><i class="bi bi-person-plus me-2"></i>Add Doctor</a></li>
                            <li><a class="dropdown-item" href="add_vaccine.php"><i class="bi bi-shield-plus me-2"></i>Add Vaccine</a></li>
                            <li><a class="dropdown-item" href="add_patient.php"><i class="bi bi-person-plus me-2"></i>Add Patient</a></li>
                            <li><hr class="dropdown-divider" style="border-color:rgba(255,255,255,.15);"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?=$cur=='register.php'?'active':''?>" href="register.php">
                            <i class="bi bi-plus-circle me-1"></i>Register
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?=$cur=='login.php'?'active':''?>" href="login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
