<?php $pageTitle = 'Forms'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-ui-checks-grid"></i></span>
      <div><p class="eyebrow mb-1">Forms</p><h1 class="h3 mb-1">Form Components</h1><p class="text-muted mb-0">COVID-19 vaccination data entry forms and UI components.</p></div>
    </div>
  </div>
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="panel">
        <div class="panel-header-pink"><h2 class="h5 mb-0"><i class="bi bi-person-plus me-2"></i>Quick Patient Registration</h2></div>
        <form class="needs-validation" novalidate>
          <div class="mb-3"><label class="form-label">Full Name *</label><input type="text" class="form-control" placeholder="Patient full name" required><div class="invalid-feedback">Required.</div></div>
          <div class="mb-3"><label class="form-label">CNIC *</label><input type="text" class="form-control" placeholder="XXXXX-XXXXXXX-X" required><div class="invalid-feedback">Valid CNIC required.</div></div>
          <div class="row g-3 mb-3">
            <div class="col-6"><label class="form-label">Date of Birth *</label><input type="date" class="form-control" required></div>
            <div class="col-6"><label class="form-label">Gender *</label><select class="form-select" required><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select></div>
          </div>
          <div class="mb-3"><label class="form-label">Phone *</label><input type="tel" class="form-control" placeholder="+92-3XX-XXXXXXX" required></div>
          <div class="mb-3"><label class="form-label">Vaccine *</label><select class="form-select" required><option value="">Select Vaccine</option><option>Pfizer-BioNTech</option><option>Moderna</option><option>Sinopharm</option><option>AstraZeneca</option><option>J&J</option></select></div>
          <div class="row g-3 mb-3">
            <div class="col-6"><label class="form-label">Dose Number *</label><select class="form-select" required><option value="">Select</option><option>1st Dose</option><option>2nd Dose</option><option>Booster</option></select></div>
            <div class="col-6"><label class="form-label">Dose Date *</label><input type="date" class="form-control" max="<?=date('Y-m-d')?>" required></div>
          </div>
          <div class="d-flex gap-2">
            <button type="reset" class="btn btn-outline-secondary flex-grow-1"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-check-circle me-1"></i>Register</button>
          </div>
        </form>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="panel mb-4">
        <div class="panel-header-blue"><h2 class="h5 mb-0"><i class="bi bi-search me-2"></i>Patient Lookup</h2></div>
        <form>
          <div class="mb-3"><label class="form-label">Search by CNIC or Name</label>
            <div class="input-group"><input type="text" class="form-control" placeholder="Enter CNIC or full name..."><button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button></div>
          </div>
          <div style="background:var(--admin-surface-soft);border-radius:10px;padding:16px;border:1px solid var(--admin-border);">
            <div style="font-size:.82rem;color:var(--admin-muted);text-align:center;padding:8px 0;">Enter a CNIC or name to search patient records.</div>
          </div>
        </form>
      </div>
      <div class="panel mb-4">
        <div class="panel-header" style="background:linear-gradient(135deg,#6a1b9a,#9c27b0);color:#fff;border-radius:14px 14px 0 0;margin:-1.4rem -1.4rem 1.2rem;padding:1rem 1.4rem;">
          <h2 class="h5 mb-0"><i class="bi bi-capsule me-2"></i>Quick Stock Update</h2>
        </div>
        <form class="needs-validation" novalidate>
          <div class="row g-3">
            <div class="col-6"><label class="form-label">Vaccine *</label><select class="form-select" required><option value="">Select</option><option>Pfizer</option><option>Moderna</option><option>Sinopharm</option><option>AstraZeneca</option><option>J&J</option></select></div>
            <div class="col-6"><label class="form-label">Center *</label><select class="form-select" required><option value="">Select</option><option>Aga Khan</option><option>Shaukat Khanum</option><option>Indus Hospital</option></select></div>
            <div class="col-6"><label class="form-label">Add Doses</label><input type="number" class="form-control" min="1" placeholder="e.g. 200"></div>
            <div class="col-6"><label class="form-label">New Status</label><select class="form-select"><option>Available</option><option>Low Stock</option><option>Out of Stock</option></select></div>
          </div>
          <button type="submit" class="btn btn-primary w-100 mt-3"><i class="bi bi-arrow-up-circle me-1"></i>Update Stock</button>
        </form>
      </div>
      <div class="panel">
        <h6 style="color:var(--pink);font-weight:800;margin-bottom:1rem;">Form Controls Showcase</h6>
        <div class="row g-3">
          <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="s1" checked><label class="form-check-label" for="s1">Vaccination Drive Active</label></div></div>
          <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="s2"><label class="form-check-label" for="s2">Auto-issue Certificates</label></div></div>
          <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="s3" checked><label class="form-check-label" for="s3">SMS Notifications</label></div></div>
          <div class="col-12"><label class="form-label">Vaccination Target</label><input type="range" class="form-range" min="0" max="100" value="61" style="accent-color:var(--pink);"></div>
        </div>
      </div>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
