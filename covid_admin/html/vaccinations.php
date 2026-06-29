<?php $pageTitle = 'Vaccinations'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon">💉</span>
      <div><p class="eyebrow mb-1">Records</p><h1 class="h3 mb-1">Vaccination Records</h1><p class="text-muted mb-0">All administered COVID-19 doses across centers.</p></div>
    </div>
    <div class="heading-actions">
      <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-download"></i> Export CSV</a>
      <a class="btn btn-primary btn-sm" href="add-patient.php"><i class="bi bi-plus-lg"></i> New Record</a>
    </div>
  </div>
  <div class="row g-3 mb-3">
    <?php $m=[['💉','84,260','Total Doses','metric-primary'],['1️⃣','18,420','1st Doses Today','metric-blue'],['2️⃣','51,084','2nd Doses','metric-success'],['🔁','14,756','Boosters','metric-warning']]; foreach($m as $s): ?>
    <div class="col-6 col-xl-3"><article class="metric-card <?=$s[3]?>"><div class="metric-top"><span class="metric-label"><?=$s[2]?></span><span class="metric-icon"><?=$s[0]?></span></div><div class="metric-value"><?=$s[1]?></div></article></div>
    <?php endforeach; ?>
  </div>
  <div class="panel">
    <div class="panel-header">
      <div><h2 class="h5 mb-1 section-title"><i class="bi bi-shield-plus"></i><span>Dose Records</span></h2></div>
      <div class="d-flex gap-2 flex-wrap">
        <input type="search" class="form-control form-control-sm table-search" placeholder="Search records...">
        <select class="form-select form-select-sm" style="width:140px;">
          <option>All Vaccines</option><option>Pfizer</option><option>Moderna</option><option>Sinopharm</option><option>AstraZeneca</option>
        </select>
        <select class="form-select form-select-sm" style="width:120px;">
          <option>All Doses</option><option>1st Dose</option><option>2nd Dose</option><option>Booster</option>
        </select>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Patient</th><th>Vaccine</th><th>Dose</th><th>Batch No.</th><th>Center</th><th>Doctor</th><th>Date & Time</th><th>Certificate</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php $records=[
            ['avatar-1.jpg','Fatima Zahra','Pfizer-BioNTech','2nd Dose','PFZ-2026-A41','Aga Khan, Karachi','Dr. Aisha Malik','12 Jun 2026 09:15 AM','Issued'],
            ['avatar-2.jpg','Kamran Sheikh','Moderna','1st Dose','MOD-2026-B22','Shaukat Khanum, Lahore','Dr. Tariq Hussain','11 Jun 2026 10:30 AM','Pending'],
            ['avatar-3.jpg','Nadia Hussain','Sinopharm','Booster','SIN-2026-C07','Indus Hospital, Karachi','Dr. Kamran Shah','11 Jun 2026 11:45 AM','Issued'],
            ['avatar-4.jpg','Bilal Ahmed','AstraZeneca','1st Dose','AST-2026-D18','Services Hospital, Lahore','Dr. Muhammad Asif','10 Jun 2026 08:00 AM','Pending'],
            ['avatar-5.jpg','Sana Rehman','J&J (Janssen)','Single Dose','JNJ-2026-E33','Liaquat National, Karachi','Dr. Faisal Qureshi','10 Jun 2026 02:00 PM','Issued'],
            ['avatar-6.jpg','Tariq Mahmood','Pfizer-BioNTech','1st Dose','PFZ-2026-A42','Aga Khan, Karachi','Dr. Aisha Malik','09 Jun 2026 03:30 PM','Pending'],
          ];
          foreach($records as $i=>$r): $issued=$r[8]==='Issued'; ?>
          <tr>
            <td style="color:var(--admin-muted);font-size:.82rem;"><?=$i+1?></td>
            <td><div class="d-flex align-items-center gap-2">
              <img class="avatar-img avatar-sm" src="../assets/images/avatar/<?=$r[0]?>" alt="" style="border-radius:50%;border:2px solid var(--pink-light);">
              <span class="fw-semibold" style="font-size:.88rem;"><?=$r[1]?></span>
            </div></td>
            <td style="font-size:.83rem;font-weight:600;color:var(--pink);"><?=$r[2]?></td>
            <td><span class="badge badge-blue"><?=$r[3]?></span></td>
            <td style="font-size:.78rem;color:var(--admin-muted);"><?=$r[4]?></td>
            <td style="font-size:.8rem;"><?=$r[5]?></td>
            <td style="font-size:.8rem;"><?=$r[6]?></td>
            <td style="font-size:.8rem;"><?=$r[7]?></td>
            <td><span class="pill-status <?=$issued?'pill-available':'pill-pending'?>"><?=$issued?'✅ Issued':'⏳ Pending'?></span></td>
            <td class="text-end">
              <a class="btn btn-light btn-sm me-1" href="#" title="View"><i class="bi bi-eye"></i></a>
              <a class="btn btn-primary btn-sm" href="certificates.php" title="Certificate"><i class="bi bi-patch-check"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
      <span class="text-muted" style="font-size:.84rem;">Showing 1–6 of 84,260 records</span>
      <nav><ul class="pagination pagination-sm mb-0">
        <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
        <li class="page-item active"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#">»</a></li>
      </ul></nav>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
