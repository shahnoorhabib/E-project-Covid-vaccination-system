<?php $pageTitle = 'Create Account'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register | CovidVaccination Admin</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap">
</head>
<body class="auth-body">
<div class="auth-page">
  <div style="width:min(100%,500px);">
    <a class="auth-brand d-flex align-items-center gap-3 mb-4 text-decoration-none justify-content-center" href="index.php">
      <span class="brand-icon" style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,var(--pink),var(--blue));display:grid;place-items:center;font-size:1.5rem;color:#fff;box-shadow:0 6px 20px rgba(233,30,140,.35);">💉</span>
      <span><span style="font-size:1.3rem;font-weight:800;color:var(--admin-text);display:block;line-height:1.1;">CovidVax Admin</span>
      <small style="color:var(--pink);font-size:.78rem;font-weight:600;">COVID-19 Vaccination Panel</small></span>
    </a>
    <div class="auth-card">
      <div class="auth-visual mb-4" style="height:80px;">
        <div style="text-align:center;color:#fff;font-size:2rem;">👤 ➕ 💉</div>
      </div>
      <h1 class="h4 fw-800 mb-1">Create Account</h1>
      <p class="text-muted mb-4" style="font-size:.88rem;">Register a new vaccination officer account.</p>
      <form class="needs-validation" novalidate>
        <div class="row g-3 mb-3">
          <div class="col-6"><label class="form-label">First Name *</label><input type="text" class="form-control" placeholder="Aisha" required><div class="invalid-feedback">Required.</div></div>
          <div class="col-6"><label class="form-label">Last Name *</label><input type="text" class="form-control" placeholder="Khan" required><div class="invalid-feedback">Required.</div></div>
        </div>
        <div class="mb-3"><label class="form-label">Email Address *</label>
          <div class="input-group"><span class="input-group-text" style="background:var(--pink-light);border-color:var(--admin-border);"><i class="bi bi-envelope" style="color:var(--pink);"></i></span>
          <input type="email" class="form-control" placeholder="officer@covidvax.pk" required><div class="invalid-feedback">Valid email required.</div></div>
        </div>
        <div class="mb-3"><label class="form-label">Role *</label>
          <select class="form-select" required><option value="">Select Role</option><option>Vaccination Officer</option><option>Senior Medical Officer</option><option>Center Coordinator</option><option>System Administrator</option></select><div class="invalid-feedback">Please select a role.</div>
        </div>
        <div class="mb-3"><label class="form-label">Assigned Center *</label>
          <select class="form-select" required><option value="">Select Center</option><option>Aga Khan Hospital — Karachi</option><option>Shaukat Khanum — Lahore</option><option>Indus Hospital — Karachi</option><option>Services Hospital — Lahore</option><option>Liaquat National — Karachi</option></select><div class="invalid-feedback">Required.</div>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-6"><label class="form-label">Password *</label><input type="password" class="form-control" placeholder="Min 8 chars" minlength="8" required><div class="invalid-feedback">Min 8 characters.</div></div>
          <div class="col-6"><label class="form-label">Confirm *</label><input type="password" class="form-control" placeholder="Repeat password" required><div class="invalid-feedback">Required.</div></div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2" style="font-size:1rem;"><i class="bi bi-person-plus me-2"></i>Create Account</button>
      </form>
      <div class="auth-footer"><p class="mt-3 mb-0">Already have an account? <a href="login.php" style="color:var(--pink);font-weight:600;">Sign In →</a></p></div>
    </div>
  </div>
</div>
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script>document.querySelectorAll('.needs-validation').forEach(f=>{f.addEventListener('submit',function(e){if(!f.checkValidity()){e.preventDefault();e.stopPropagation();}f.classList.add('was-validated');});});</script>
</body></html>
