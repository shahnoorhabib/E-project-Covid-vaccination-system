<?php $pageTitle = 'Certificates'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon">🏅</span>
      <div><p class="eyebrow mb-1">Certificates</p><h1 class="h3 mb-1">Vaccination Certificates</h1><p class="text-muted mb-0">Issue and manage digital COVID-19 vaccination certificates.</p></div>
    </div>
    <div class="heading-actions">
      <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-download"></i> Bulk Export</a>
      <button class="btn btn-primary btn-sm"><i class="bi bi-patch-check"></i> Issue Certificate</button>
    </div>
  </div>
  <div class="row g-3 mb-3">
    <?php foreach([['📋','9,814','Issued','metric-primary'],['⏳','820','Pending','metric-blue'],['❌','146','Revoked','metric-danger'],['📤','9,668','Delivered via SMS','metric-success']] as $m): ?>
    <div class="col-6 col-xl-3"><article class="metric-card <?=$m[3]?>"><div class="metric-top"><span class="metric-label"><?=$m[2]?></span><span class="metric-icon"><?=$m[0]?></span></div><div class="metric-value"><?=$m[1]?></div></article></div>
    <?php endforeach; ?>
  </div>

  <!-- Certificate Preview -->
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="panel">
        <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-table"></i><span>Certificate Registry</span></h2></div>
          <input type="search" class="form-control form-control-sm" placeholder="Search by CNIC or name..." style="width:220px;">
        </div>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead><tr><th>Patient</th><th>CNIC</th><th>Vaccine</th><th>Doses</th><th>Issued</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
              <?php $certs=[
                ['avatar-1.jpg','Fatima Zahra','42101-1234567-8','Pfizer','2/2','12 Jun 2026','Issued'],
                ['avatar-2.jpg','Nadia Hussain','61101-5554433-2','Sinopharm','3/3','11 Jun 2026','Issued'],
                ['avatar-3.jpg','Sana Rehman','54400-1112233-4','J&J','1/1','10 Jun 2026','Issued'],
                ['avatar-4.jpg','Aisha Malik','42201-4445566-6','Moderna','2/2','08 Jun 2026','Issued'],
                ['avatar-5.jpg','Kamran Sheikh','35202-9876543-1','Moderna','1/2','11 Jun 2026','Pending'],
                ['avatar-6.jpg','Bilal Ahmed','42301-7778899-3','AstraZeneca','1/2','10 Jun 2026','Pending'],
              ]; foreach($certs as $c): $issued=$c[6]==='Issued'; ?>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><img class="avatar-img avatar-sm" src="../assets/images/avatar/<?=$c[0]?>" alt="" style="border-radius:50%;border:2px solid var(--pink-light);"><span class="fw-semibold" style="font-size:.87rem;"><?=$c[1]?></span></div></td>
                <td style="font-size:.78rem;color:var(--admin-muted);"><?=$c[2]?></td>
                <td style="font-size:.83rem;color:var(--pink);font-weight:600;"><?=$c[3]?></td>
                <td><span class="badge badge-blue"><?=$c[4]?></span></td>
                <td style="font-size:.8rem;"><?=$c[5]?></td>
                <td><span class="pill-status <?=$issued?'pill-available':'pill-pending'?>"><?=$issued?'✅ Issued':'⏳ Pending'?></span></td>
                <td class="text-end">
                  <?php if($issued): ?><a class="btn btn-primary btn-sm me-1" href="#" onclick="return false;" title="Download"><i class="bi bi-download"></i></a><?php endif; ?>
                  <a class="btn btn-light btn-sm" href="#" onclick="return false;" title="View"><i class="bi bi-eye"></i></a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Certificate Preview Card -->
    <div class="col-lg-5">
      <div class="panel">
        <div class="panel-header-pink"><h2 class="h5 mb-0"><i class="bi bi-patch-check me-2"></i>Certificate Preview</h2></div>
        <div style="border:2px solid var(--pink);border-radius:14px;padding:24px;background:linear-gradient(135deg,#fff8fd,#f0f8ff);text-align:center;">
          <div style="font-size:2.5rem;margin-bottom:8px;">🏅</div>
          <div style="font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:2px;color:var(--admin-muted);margin-bottom:4px;">Government of Pakistan</div>
          <h3 style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--admin-text);margin-bottom:2px;">COVID-19 Vaccination Certificate</h3>
          <div style="height:2px;background:linear-gradient(to right,var(--pink),var(--blue));border-radius:2px;margin:10px auto;width:80%;"></div>
          <div style="margin:12px 0;font-size:.85rem;">
            <div style="font-size:.72rem;color:var(--admin-muted);">Full Name</div>
            <div style="font-weight:800;color:var(--admin-text);">FATIMA ZAHRA</div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6"><div style="background:#fff;border-radius:8px;padding:8px;border:1px solid var(--admin-border);"><div style="font-size:.7rem;color:var(--admin-muted);">CNIC</div><div style="font-weight:700;font-size:.8rem;">42101-1234567-8</div></div></div>
            <div class="col-6"><div style="background:#fff;border-radius:8px;padding:8px;border:1px solid var(--admin-border);"><div style="font-size:.7rem;color:var(--admin-muted);">Vaccine</div><div style="font-weight:700;font-size:.8rem;color:var(--pink);">Pfizer-BioNTech</div></div></div>
            <div class="col-6"><div style="background:#fff;border-radius:8px;padding:8px;border:1px solid var(--admin-border);"><div style="font-size:.7rem;color:var(--admin-muted);">Doses</div><div style="font-weight:700;font-size:.8rem;">2 of 2 ✅</div></div></div>
            <div class="col-6"><div style="background:#fff;border-radius:8px;padding:8px;border:1px solid var(--admin-border);"><div style="font-size:.7rem;color:var(--admin-muted);">Date</div><div style="font-weight:700;font-size:.8rem;">12 Jun 2026</div></div></div>
          </div>
          <div style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;border-radius:10px;padding:8px;font-size:.72rem;font-weight:700;">✅ FULLY VACCINATED — Certificate No: PKV-2026-84260</div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-outline-secondary btn-sm flex-grow-1"><i class="bi bi-printer me-1"></i>Print</button>
          <button class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-download me-1"></i>Download PDF</button>
        </div>
      </div>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
