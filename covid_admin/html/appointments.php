<?php $pageTitle = 'Appointments'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon">📅</span>
      <div><p class="eyebrow mb-1">Scheduling</p><h1 class="h3 mb-1">Appointments</h1><p class="text-muted mb-0">Manage COVID-19 vaccination appointments.</p></div>
    </div>
    <div class="heading-actions">
      <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-download"></i> Export</a>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#bookModal"><i class="bi bi-plus-lg"></i> Book Appointment</button>
    </div>
  </div>
  <div class="row g-3 mb-3">
    <?php foreach([['📅','1,842','Total Booked','metric-primary'],['✅','824','Confirmed','metric-success'],['⏳','648','Pending','metric-blue'],['❌','370','Cancelled','metric-danger']] as $m): ?>
    <div class="col-6 col-xl-3"><article class="metric-card <?=$m[3]?>"><div class="metric-top"><span class="metric-label"><?=$m[2]?></span><span class="metric-icon"><?=$m[0]?></span></div><div class="metric-value"><?=$m[1]?></div></article></div>
    <?php endforeach; ?>
  </div>
  <div class="panel">
    <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-calendar-check"></i><span>Upcoming Appointments</span></h2></div>
      <input type="search" class="form-control form-control-sm table-search" placeholder="Search..." style="width:220px;">
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Patient</th><th>Vaccine</th><th>Dose</th><th>Center</th><th>Date & Time</th><th>Doctor</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php $appts=[
            ['avatar-1.jpg','Fatima Zahra','Pfizer','2nd Dose','Aga Khan, Karachi','14 Jun 2026 09:00 AM','Dr. Aisha Malik','Confirmed'],
            ['avatar-2.jpg','Kamran Sheikh','Moderna','2nd Dose','Shaukat Khanum, Lahore','14 Jun 2026 10:30 AM','Dr. Tariq Hussain','Confirmed'],
            ['avatar-3.jpg','Nadia Hussain','Sinopharm','Booster','Indus Hospital, Karachi','15 Jun 2026 11:00 AM','Dr. Kamran Shah','Pending'],
            ['avatar-4.jpg','Bilal Ahmed','AstraZeneca','2nd Dose','Services Hospital, Lahore','15 Jun 2026 02:00 PM','Dr. Muhammad Asif','Pending'],
            ['avatar-5.jpg','Sana Rehman','Pfizer','Booster','Liaquat National, Karachi','16 Jun 2026 08:30 AM','Dr. Faisal Qureshi','Confirmed'],
            ['avatar-6.jpg','Tariq Mahmood','Moderna','2nd Dose','Aga Khan, Karachi','16 Jun 2026 04:00 PM','Dr. Aisha Malik','Cancelled'],
          ];
          $sc=['Confirmed'=>'pill-available','Pending'=>'pill-pending','Cancelled'=>'pill-inactive'];
          foreach($appts as $i=>$a): $s=$sc[$a[7]]??'pill-out'; ?>
          <tr>
            <td style="color:var(--admin-muted);font-size:.82rem;"><?=$i+1?></td>
            <td><div class="d-flex align-items-center gap-2"><img class="avatar-img avatar-sm" src="../assets/images/avatar/<?=$a[0]?>" alt="" style="border-radius:50%;border:2px solid var(--pink-light);"><span class="fw-semibold" style="font-size:.88rem;"><?=$a[1]?></span></div></td>
            <td style="font-size:.83rem;font-weight:600;color:var(--pink);"><?=$a[2]?></td>
            <td><span class="badge badge-blue"><?=$a[3]?></span></td>
            <td style="font-size:.8rem;"><?=$a[4]?></td>
            <td style="font-size:.82rem;"><?=$a[5]?></td>
            <td style="font-size:.8rem;"><?=$a[6]?></td>
            <td><span class="pill-status <?=$s?>"><?=$a[7]?></span></td>
            <td class="text-end">
              <a class="btn btn-light btn-sm me-1"><i class="bi bi-pencil"></i></a>
              <button class="btn btn-outline-danger btn-sm" data-confirm="Cancel this appointment?"><i class="bi bi-x-circle"></i></button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div></main>
<div class="modal fade" id="bookModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
  <div class="modal-header" style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;border-radius:16px 16px 0 0;border:none;">
    <h5 class="modal-title"><i class="bi bi-calendar-plus me-2"></i>Book Appointment</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
  </div>
  <div class="modal-body p-4">
    <form class="needs-validation" novalidate>
      <div class="mb-3"><label class="form-label">Patient CNIC *</label><input type="text" class="form-control" placeholder="XXXXX-XXXXXXX-X" required></div>
      <div class="mb-3"><label class="form-label">Vaccine *</label><select class="form-select" required><option value="">Select</option><option>Pfizer</option><option>Moderna</option><option>Sinopharm</option><option>AstraZeneca</option><option>J&J</option></select></div>
      <div class="mb-3"><label class="form-label">Dose *</label><select class="form-select" required><option value="">Select</option><option>1st Dose</option><option>2nd Dose</option><option>Booster</option></select></div>
      <div class="mb-3"><label class="form-label">Center *</label><select class="form-select" required><option value="">Select Center</option><option>Aga Khan, Karachi</option><option>Shaukat Khanum, Lahore</option><option>Indus Hospital, Karachi</option><option>Services Hospital, Lahore</option><option>Liaquat National, Karachi</option></select></div>
      <div class="row g-3"><div class="col-6"><label class="form-label">Date *</label><input type="date" class="form-control" min="<?=date('Y-m-d')?>" required></div>
      <div class="col-6"><label class="form-label">Time *</label><input type="time" class="form-control" required></div></div>
    </form>
  </div>
  <div class="modal-footer" style="border-top:1px solid var(--admin-border);">
    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Book</button>
  </div>
</div></div></div>
<?php include 'footer.php'; ?>
