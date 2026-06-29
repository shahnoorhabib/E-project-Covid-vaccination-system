<?php $pageTitle = 'Profile'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-person-circle"></i></span>
      <div><p class="eyebrow mb-1">Account</p><h1 class="h3 mb-1">My Profile</h1><p class="text-muted mb-0">Vaccination officer account information.</p></div>
    </div>
    <div class="heading-actions"><button class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Edit Profile</button></div>
  </div>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="panel profile-card text-center">
        <div class="profile-cover"></div>
        <img class="avatar-img profile-photo profile-avatar-lg" src="../assets/images/avatar/avatar.jpg" alt="Dr. Aisha Khan">
        <div class="mt-3">
          <h4 style="font-weight:800;">Dr. Aisha Khan</h4>
          <div style="color:var(--pink);font-weight:600;font-size:.88rem;">Vaccination Officer</div>
          <div style="color:var(--admin-muted);font-size:.82rem;margin-top:4px;"><i class="bi bi-hospital me-1"></i>Aga Khan Hospital, Karachi</div>
          <span class="pill-status pill-available d-inline-block mt-2">● Active</span>
        </div>
        <div class="row g-3 mt-3 pt-2" style="border-top:1px solid var(--admin-border);">
          <?php foreach([[1240,'Patients Vaccinated'],['18 yrs','Experience'],['2,400','Certs Issued']] as $s): ?>
          <div class="col-4"><div style="font-weight:800;font-size:1rem;color:var(--pink);"><?=$s[0]?></div><div style="font-size:.7rem;color:var(--admin-muted);"><?=$s[1]?></div></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="panel mb-4">
        <div class="panel-header-pink"><h2 class="h5 mb-0"><i class="bi bi-info-circle me-2"></i>Personal Information</h2></div>
        <div class="info-list">
          <?php $info=[['Full Name','Dr. Aisha Khan'],['CNIC','42201-1234567-8'],['Email','aisha.khan@akuh.edu.pk'],['Phone','+92-300-1234567'],['Date of Birth','15 March 1988'],['Gender','Female'],['Address','DHA Phase 5, Karachi'],['City','Karachi']];
          foreach($info as $i): ?>
          <div><span><?=$i[0]?></span><strong style="font-size:.87rem;"><?=$i[1]?></strong></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="panel mb-4">
        <div class="panel-header-blue"><h2 class="h5 mb-0"><i class="bi bi-briefcase me-2"></i>Professional Details</h2></div>
        <div class="row g-3">
          <?php $pd=[['Vaccination Officer','Role'],['Aga Khan Hospital','Primary Center'],['MBBS, FCPS (Medicine)','Qualification'],['18 Years','Experience'],['PKV-OFF-00124','Officer ID'],['Active — Phase 4','Current Assignment']];
          foreach($pd as $p): ?>
          <div class="col-md-6"><div style="background:var(--admin-surface-soft);border-radius:10px;padding:12px;border:1px solid var(--admin-border);">
            <div style="font-size:.72rem;color:var(--admin-muted);font-weight:700;text-transform:uppercase;"><?=$p[1]?></div>
            <div style="font-weight:700;font-size:.88rem;margin-top:2px;"><?=$p[0]?></div>
          </div></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="panel">
        <h5 class="h6 mb-3" style="font-weight:800;color:var(--pink);">Change Password</h5>
        <form class="needs-validation" novalidate>
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Current Password</label><input type="password" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">New Password</label><input type="password" class="form-control" minlength="8" required></div>
            <div class="col-md-4"><label class="form-label">Confirm Password</label><input type="password" class="form-control" required></div>
          </div>
          <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-shield-lock me-1"></i>Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
