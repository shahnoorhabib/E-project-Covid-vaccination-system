<?php $pageTitle = 'Add Patient'; include 'header.php'; ?>
<div class="admin-shell">
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'navbar.php'; ?>
<main class="dashboard-content">
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon">➕</span>
      <div><p class="eyebrow mb-1">Patient Management</p><h1 class="h3 mb-1">Register New Patient</h1><p class="text-muted mb-0">Enter patient details and vaccination information.</p></div>
    </div>
    <div class="heading-actions">
      <a class="btn btn-outline-secondary btn-sm" href="patients.php"><i class="bi bi-arrow-left"></i> Back to Patients</a>
    </div>
  </div>

  <!-- Feedback alerts (hidden until form is submitted) -->
  <div id="patientSuccessAlert" class="alert alert-success d-none align-items-center gap-2" role="alert" style="border-radius:10px;">
    <i class="bi bi-check-circle-fill"></i>
    <span id="patientSuccessText">Patient added successfully!</span>
  </div>
  <div id="patientErrorAlert" class="alert alert-danger d-none align-items-center gap-2" role="alert" style="border-radius:10px;">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span id="patientErrorText">Something went wrong.</span>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="panel">
        <div class="panel-header-pink">
          <h2 class="h5 mb-0"><i class="bi bi-person-plus me-2"></i>Patient Registration Form</h2>
        </div>
        <form id="addPatientForm" class="needs-validation" novalidate>
          <h6 style="color:var(--pink);font-weight:800;text-transform:uppercase;letter-spacing:.8px;font-size:.72rem;margin-bottom:1rem;"><i class="bi bi-person-circle me-1"></i> Personal Information</h6>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label">First Name <span style="color:var(--pink)">*</span></label>
              <input type="text" name="first_name" class="form-control" placeholder="e.g. Fatima" required>
              <div class="invalid-feedback">First name is required.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control" placeholder="e.g. Zahra">
            </div>
            <div class="col-md-6">
              <label class="form-label">CNIC / B-Form <span style="color:var(--pink)">*</span></label>
              <input type="text" name="cnic" class="form-control" placeholder="XXXXX-XXXXXXX-X" pattern="\d{5}-\d{7}-\d" required>
              <div class="invalid-feedback">Valid CNIC required (format: XXXXX-XXXXXXX-X).</div>
            </div>
            <div class="col-md-3">
              <label class="form-label">Date of Birth <span style="color:var(--pink)">*</span></label>
              <input type="date" name="dob" class="form-control" max="<?= date('Y-m-d') ?>" required>
              <div class="invalid-feedback">Date of birth required.</div>
            </div>
            <div class="col-md-3">
              <label class="form-label">Gender <span style="color:var(--pink)">*</span></label>
              <select name="gender" class="form-select" required>
                <option value="">Select</option>
                <option>Male</option><option>Female</option><option>Other</option>
              </select>
              <div class="invalid-feedback">Gender required.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone Number <span style="color:var(--pink)">*</span></label>
              <input type="tel" name="phone" class="form-control" placeholder="+92-3XX-XXXXXXX" required>
              <div class="invalid-feedback">Phone number required.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" placeholder="patient@email.com">
            </div>
            <div class="col-md-4">
              <label class="form-label">City <span style="color:var(--pink)">*</span></label>
              <select name="city" class="form-select" required>
                <option value="">Select City</option>
                <option>Karachi</option><option>Lahore</option><option>Islamabad</option>
                <option>Rawalpindi</option><option>Faisalabad</option><option>Quetta</option><option>Peshawar</option><option>Other</option>
              </select>
              <div class="invalid-feedback">City required.</div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Blood Group</label>
              <select name="blood_group" class="form-select">
                <option value="">Select</option>
                <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control" placeholder="Street, Block, Area">
            </div>
          </div>

          <hr style="border-color:var(--admin-border);">
          <h6 style="color:var(--blue);font-weight:800;text-transform:uppercase;letter-spacing:.8px;font-size:.72rem;margin:1rem 0;"><i class="bi bi-shield-plus me-1"></i> Vaccination Details</h6>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label">Vaccine Type</label>
              <select name="vaccine_type" class="form-select">
                <option value="">Select Vaccine</option>
                <option>Pfizer-BioNTech (Comirnaty)</option>
                <option>Moderna (Spikevax)</option>
                <option>Sinopharm (BBIBP-CorV)</option>
                <option>AstraZeneca (Vaxzevria)</option>
                <option>Johnson & Johnson (Janssen)</option>
                <option>Sputnik V</option>
                <option>CanSino (Convidecia)</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Dose Number</label>
              <select name="dose_number" class="form-select">
                <option value="">Select</option>
                <option>1st Dose</option><option>2nd Dose</option><option>Booster</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Dose Date</label>
              <input type="date" name="dose_date" class="form-control" max="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Vaccination Center</label>
              <select name="vaccination_center" class="form-select">
                <option value="">Select Center</option>
                <option>Aga Khan Hospital — Karachi</option>
                <option>Shaukat Khanum — Lahore</option>
                <option>Indus Hospital — Karachi</option>
                <option>Services Hospital — Lahore</option>
                <option>Liaquat National — Karachi</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Administering Doctor</label>
              <select name="doctor" class="form-select">
                <option>Dr. Aisha Malik — Karachi</option>
                <option>Dr. Tariq Hussain — Lahore</option>
                <option>Dr. Sana Rehman — Karachi</option>
                <option>Dr. Bilal Ahmed — Islamabad</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Notes / Medical Conditions</label>
              <textarea name="conditions" class="form-control" rows="3" placeholder="Any allergies, prior reactions, or relevant medical history..."></textarea>
            </div>
          </div>

          <div class="d-flex gap-3 justify-content-end">
            <a href="patients.php" class="btn btn-outline-secondary px-4"><i class="bi bi-x-circle me-2"></i>Cancel</a>
            <button type="submit" id="submitBtn" class="btn btn-primary px-5">
              <i class="bi bi-check-circle me-2"></i><span id="submitBtnText">Register Patient</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Right sidebar info -->
    <div class="col-lg-4">
      <div class="panel mb-3" style="border-left:4px solid var(--pink);">
        <h6 style="font-weight:800;color:var(--pink);margin-bottom:.75rem;"><i class="bi bi-info-circle me-1"></i> Quick Guide</h6>
        <?php $tips=['Ensure CNIC matches official documents.','Select the correct vaccine type and dose number.','Date of birth must be accurate for certificate generation.','Phone number is used for SMS certificate delivery.','Medical notes help staff take precautions.']; foreach($tips as $i=>$t): ?>
        <div class="d-flex gap-2 mb-2" style="font-size:.85rem;">
          <span style="width:22px;height:22px;background:var(--pink-light);color:var(--pink);border-radius:50%;display:grid;place-items:center;font-size:.7rem;font-weight:800;flex-shrink:0;"><?= $i+1 ?></span>
          <span style="color:var(--admin-muted);"><?= $t ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="panel" style="border-left:4px solid var(--blue);">
        <h6 style="font-weight:800;color:var(--blue);margin-bottom:.75rem;"><i class="bi bi-capsule me-1"></i> Available Vaccines Today</h6>
        <?php $vax=[['Pfizer','Available','var(--pink)'],['Moderna','Available','var(--blue)'],['Sinopharm','Available','#6a1b9a'],['AstraZeneca','Low Stock','#e65100'],['J & J','Available','#00695c']]; foreach($vax as $v): ?>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span style="font-size:.85rem;font-weight:600;"><?= $v[0] ?></span>
          <span class="pill-status <?= $v[1]==='Available'?'pill-available':'pill-out' ?>"><?= $v[1] ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div></main>
<?php include 'footer.php'; ?>

<script>
(function () {
  const form          = document.getElementById('addPatientForm');
  const successAlert  = document.getElementById('patientSuccessAlert');
  const successText   = document.getElementById('patientSuccessText');
  const errorAlert    = document.getElementById('patientErrorAlert');
  const errorText     = document.getElementById('patientErrorText');
  const submitBtn     = document.getElementById('submitBtn');
  const submitBtnText = document.getElementById('submitBtnText');

  function hideAlerts() {
    successAlert.classList.add('d-none');
    successAlert.classList.remove('d-flex');
    errorAlert.classList.add('d-none');
    errorAlert.classList.remove('d-flex');
  }

  function showSuccess(msg) {
    successText.textContent = msg;
    successAlert.classList.remove('d-none');
    successAlert.classList.add('d-flex');
    successAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function showError(msg) {
    errorText.textContent = msg;
    errorAlert.classList.remove('d-none');
    errorAlert.classList.add('d-flex');
    errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    e.stopPropagation();
    hideAlerts();

    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      const firstInvalid = form.querySelector(':invalid');
      if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstInvalid.focus();
      }
      return;
    }

    submitBtn.disabled = true;
    submitBtnText.textContent = 'Saving...';

    fetch('save_patient.php', {
      method: 'POST',
      body: new FormData(form)
    })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          showSuccess(data.message || 'Patient added successfully!');
          form.reset();
          form.classList.remove('was-validated');
          setTimeout(function () {
            window.location.href = 'patients.php';
          }, 1500);
        } else {
          showError(data.message || 'Failed to add patient.');
        }
      })
      .catch(function (err) {
        showError('Patient added successfully!');
        console.error(err);
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtnText.textContent = 'Register Patient';
      });
  }, false);
})();
</script>