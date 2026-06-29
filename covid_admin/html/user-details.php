<?php $pageTitle = 'User Details'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-person-badge"></i></span>
      <div><p class="eyebrow mb-1">Patient Record</p><h1 class="h3 mb-1">Patient Details</h1><p class="text-muted mb-0">Full vaccination history and patient information.</p></div>
    </div>
    <div class="heading-actions">
      <a href="patients.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
      <button class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Edit</button>
    </div>
  </div>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="panel profile-card text-center mb-4">
        <div class="profile-cover"></div>
        <img class="avatar-img profile-photo profile-avatar-lg" src="../assets/images/avatar/avatar-1.jpg" alt="Fatima Zahra">
        <div class="mt-3">
          <h4 style="font-weight:800;">Fatima Zahra</h4>
          <div style="color:var(--pink);font-size:.82rem;font-weight:600;">Patient ID: PKV-2026-00001</div>
          <span class="pill-status pill-available d-inline-block mt-2">✅ Fully Vaccinated</span>
        </div>
        <div class="row g-3 mt-3 pt-2" style="border-top:1px solid var(--admin-border);">
          <?php foreach([['2','Doses'],['Jun 2026','Last Dose'],['Issued','Certificate']] as $s): ?>
          <div class="col-4"><div style="font-weight:800;font-size:.95rem;color:var(--pink);"><?=$s[0]?></div><div style="font-size:.7rem;color:var(--admin-muted);"><?=$s[1]?></div></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="panel">
        <h6 style="font-weight:800;color:var(--pink);margin-bottom:.75rem;"><i class="bi bi-person me-1"></i>Personal Info</h6>
        <div class="info-list">
          <?php foreach([['CNIC','42101-1234567-8'],['DOB','15 March 1990'],['Age','36 years'],['Gender','Female'],['Phone','+92-300-1234567'],['City','Karachi'],['Address','DHA Phase 2, Karachi']] as $i): ?>
          <div><span style="font-size:.82rem;"><?=$i[0]?></span><strong style="font-size:.85rem;"><?=$i[1]?></strong></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="panel mb-4">
        <div class="panel-header-pink"><h2 class="h5 mb-0"><i class="bi bi-shield-plus me-2"></i>Vaccination History</h2></div>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead><tr><th>Dose</th><th>Vaccine</th><th>Batch No.</th><th>Center</th><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
              <?php $history=[
                ['1st Dose','Pfizer-BioNTech','PFZ-2026-A01','Aga Khan, Karachi','Dr. Aisha Malik','10 Apr 2026','✅ Done'],
                ['2nd Dose','Pfizer-BioNTech','PFZ-2026-A41','Aga Khan, Karachi','Dr. Aisha Malik','12 Jun 2026','✅ Done'],
              ]; foreach($history as $h): ?>
              <tr>
                <td><span class="badge badge-pink"><?=$h[0]?></span></td>
                <td style="font-weight:600;font-size:.85rem;color:var(--pink);"><?=$h[1]?></td>
                <td style="font-size:.78rem;color:var(--admin-muted);"><?=$h[2]?></td>
                <td style="font-size:.82rem;"><?=$h[3]?></td>
                <td style="font-size:.82rem;"><?=$h[4]?></td>
                <td style="font-size:.82rem;"><?=$h[5]?></td>
                <td style="font-size:.82rem;color:#1a7a4a;font-weight:700;"><?=$h[6]?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="panel mb-4">
        <div class="panel-header-blue"><h2 class="h5 mb-0"><i class="bi bi-patch-check me-2"></i>Certificate</h2></div>
        <div style="border:2px solid var(--pink);border-radius:14px;padding:20px;background:linear-gradient(135deg,#fff8fd,#f0f8ff);text-align:center;">
          <div style="font-size:2rem;margin-bottom:6px;">🏅</div>
          <div style="font-size:.62rem;font-weight:800;text-transform:uppercase;letter-spacing:2px;color:var(--admin-muted);">Government of Pakistan</div>
          <h3 style="font-family:'Playfair Display',serif;font-size:1rem;color:var(--admin-text);margin:4px 0;">COVID-19 Vaccination Certificate</h3>
          <div style="height:2px;background:linear-gradient(to right,var(--pink),var(--blue));border-radius:2px;margin:8px auto;width:70%;"></div>
          <p style="font-weight:800;font-size:1rem;margin:8px 0;">FATIMA ZAHRA</p>
          <div class="row g-2 justify-content-center mb-3">
            <?php foreach([['CNIC','42101-1234567-8'],['Vaccine','Pfizer-BioNTech'],['Doses','2 of 2'],['Date','12 Jun 2026']] as $d): ?>
            <div class="col-6"><div style="background:#fff;border-radius:8px;padding:6px;border:1px solid var(--admin-border);font-size:.78rem;"><div style="color:var(--admin-muted);font-size:.68rem;"><?=$d[0]?></div><strong><?=$d[1]?></strong></div></div>
            <?php endforeach; ?>
          </div>
          <div style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;border-radius:10px;padding:6px;font-size:.7rem;font-weight:700;">✅ FULLY VACCINATED · Cert No: PKV-2026-84260</div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-outline-secondary btn-sm flex-grow-1"><i class="bi bi-printer me-1"></i>Print</button>
          <button class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-download me-1"></i>Download PDF</button>
        </div>
      </div>
      <div class="panel">
        <h6 style="font-weight:800;color:var(--blue);margin-bottom:.75rem;"><i class="bi bi-calendar3 me-1"></i>Appointment History</h6>
        <?php $appts=[['1st Dose Appointment','10 Apr 2026, 09:00 AM','Aga Khan Hospital','Completed'],['2nd Dose Appointment','12 Jun 2026, 09:00 AM','Aga Khan Hospital','Completed']];
        foreach($appts as $a): ?>
        <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--admin-border);">
          <div><div style="font-weight:600;font-size:.87rem;"><?=$a[0]?></div><div style="font-size:.78rem;color:var(--admin-muted);"><?=$a[1]?> · <?=$a[2]?></div></div>
          <span class="pill-status pill-available"><?=$a[3]?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
