<?php $pageTitle = 'Staff Users'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-people-fill"></i></span>
      <div><p class="eyebrow mb-1">Administration</p><h1 class="h3 mb-1">Staff Users</h1><p class="text-muted mb-0">Manage vaccination officer accounts and permissions.</p></div>
    </div>
    <div class="heading-actions">
      <a href="register.php" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Add User</a>
    </div>
  </div>
  <div class="row g-3 mb-3">
    <?php foreach([['👥','28','Total Staff','metric-primary'],['✅','24','Active','metric-success'],['⏸️','4','Inactive','metric-warning'],['🔑','3','Admins','metric-blue']] as $m): ?>
    <div class="col-6 col-xl-3"><article class="metric-card <?=$m[3]?>"><div class="metric-top"><span class="metric-label"><?=$m[2]?></span><span class="metric-icon"><?=$m[0]?></span></div><div class="metric-value"><?=$m[1]?></div></article></div>
    <?php endforeach; ?>
  </div>
  <div class="panel">
    <div class="panel-header"><div><h2 class="h5 mb-0 section-title"><i class="bi bi-people"></i><span>All Staff Accounts</span></h2></div>
      <input type="search" class="form-control form-control-sm table-search" placeholder="Search users..." style="width:200px;">
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>User</th><th>Role</th><th>Center</th><th>Patients Handled</th><th>Last Login</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php $users=[
            ['avatar-1.jpg','Dr. Aisha Khan','Vaccination Officer','Aga Khan, Karachi',1240,'Today, 08:32 AM','Active'],
            ['avatar-2.jpg','Dr. Tariq Hussain','Senior Med. Officer','Shaukat Khanum, Lahore',1020,'Today, 09:14 AM','Active'],
            ['avatar-3.jpg','Sana Rehman','Center Coordinator','Indus Hospital, Karachi',890,'Yesterday','Active'],
            ['avatar-4.jpg','Bilal Ahmed','Vaccination Officer','Services Hospital, Lahore',760,'2 days ago','Active'],
            ['avatar-5.jpg','Kamran Shah','Vaccination Officer','Liaquat National, Karachi',640,'Today, 11:00 AM','Active'],
            ['avatar-6.jpg','Nadia Islam','System Administrator','All Centers',0,'Today, 07:55 AM','Active'],
            ['avatar-7.jpg','Usman Khalid','Vaccination Officer','Aga Khan, Karachi',340,'1 week ago','Inactive'],
          ];
          $sc=['Active'=>'pill-available','Inactive'=>'pill-inactive'];
          foreach($users as $i=>$u): $s=$sc[$u[6]]??'pill-out'; ?>
          <tr>
            <td style="color:var(--admin-muted);font-size:.82rem;"><?=$i+1?></td>
            <td><div class="d-flex align-items-center gap-2"><img class="avatar-img avatar-sm" src="../assets/images/avatar/<?=$u[0]?>" alt="" style="border-radius:50%;border:2px solid var(--pink-light);"><div><p class="fw-semibold mb-0" style="font-size:.88rem;"><?=$u[1]?></p></div></div></td>
            <td style="font-size:.83rem;"><span class="badge badge-pink"><?=$u[2]?></span></td>
            <td style="font-size:.82rem;"><?=$u[3]?></td>
            <td style="font-weight:700;color:var(--pink);font-size:.88rem;"><?=number_format($u[4])?></td>
            <td style="font-size:.8rem;color:var(--admin-muted);"><?=$u[5]?></td>
            <td><span class="pill-status <?=$s?>"><?=$u[6]?></span></td>
            <td class="text-end">
              <a class="btn btn-light btn-sm me-1" href="user-details.php"><i class="bi bi-eye"></i></a>
              <a class="btn btn-outline-secondary btn-sm me-1" href="settings.php"><i class="bi bi-pencil"></i></a>
              <button class="btn btn-outline-danger btn-sm" data-confirm="Remove this user?"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
