<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php'; // provides $conn (mysqli)

$pageTitle = 'Doctors';
include 'header.php';

// --- Fetch doctors from the database, joined with their hospital name ---
$doctors = [];
$sql = "SELECT d.id, d.hospital_id, d.name, d.email, d.phone, d.specialization, d.qualification,
               d.experience_years, d.gender, d.status, d.joining_date, d.photo, d.bio,
               h.name AS hospital_name
        FROM doctors d
        LEFT JOIN hospitals h ON d.hospital_id = h.id
        ORDER BY d.id DESC";

$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $doctors[] = $row;
    }
}

// --- Fetch hospitals for the "Add Doctor" dropdown ---
$hospitals = [];
$hospitalResult = mysqli_query($conn, "SELECT id, name FROM hospitals WHERE status = 'Active' ORDER BY name");
if ($hospitalResult) {
    while ($row = mysqli_fetch_assoc($hospitalResult)) {
        $hospitals[] = $row;
    }
}

// Color palette to cycle through for card accents (purely visual)
$colors = ['var(--pink)', 'var(--blue)', '#6a1b9a', '#e65100', '#00695c'];

// Status -> pill class mapping (same as before)
$statusClasses = [
    'Active'   => 'pill-available',
    'On Leave' => 'pill-leave',
    'Inactive' => 'pill-inactive',
];

// Pull one-time form feedback from session (set by add_doctor.php), then clear it
$formErrors  = $_SESSION['doctor_form_errors']  ?? [];
$formSuccess = $_SESSION['doctor_form_success'] ?? null;
unset($_SESSION['doctor_form_errors'], $_SESSION['doctor_form_success']);
?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon">👨‍⚕️</span>
      <div><p class="eyebrow mb-1">Medical Staff</p><h1 class="h3 mb-1">Doctors</h1><p class="text-muted mb-0">Vaccination officers and medical staff on duty.</p></div>
    </div>
    <div class="heading-actions">
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDoctorModal"><i class="bi bi-person-plus"></i> Add Doctor</button>
    </div>
  </div>

  <?php if ($formSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($formSuccess) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  <?php if (!empty($formErrors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <ul class="mb-0">
        <?php foreach ($formErrors as $err): ?>
          <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-3">
    <?php if (empty($doctors)): ?>
      <div class="col-12">
        <div class="panel text-center text-muted py-5">No doctors found. Click "Add Doctor" to add one.</div>
      </div>
    <?php endif; ?>

    <?php foreach ($doctors as $i => $d):
        $accent = $colors[$i % count($colors)];
        $statusLabel = $d['status'] ?? 'Active';
        $pillClass = $statusClasses[$statusLabel] ?? 'pill-out';

        $initials = strtoupper(implode('', array_map(fn($w) => $w[0] ?? '', explode(' ', $d['name']))));
        $initials = substr($initials, 0, 2);

        $hasPhoto = !empty($d['photo']);
        $photoUrl = $hasPhoto ? '../uploads/doctors/' . $d['photo'] : null;

        $experienceLabel = ((int)$d['experience_years']) . ' yrs';
    ?>
    <div class="col-12 col-md-6 col-xl-4">
      <div class="panel text-center" style="border-top:4px solid <?= $accent ?>;">
        <div style="width:70px;height:70px;border-radius:50%;overflow:hidden;margin:0 auto 12px;border:3px solid <?= $accent ?>;box-shadow:0 0 0 3px <?= $accent ?>22;display:flex;align-items:center;justify-content:center;background:<?= $accent ?>15;">
          <?php if ($hasPhoto): ?>
            <img src="<?= htmlspecialchars($photoUrl) ?>" alt="<?= htmlspecialchars($d['name']) ?>" style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
            <span style="font-weight:700;color:<?= $accent ?>;font-size:1.1rem;"><?= htmlspecialchars($initials) ?></span>
          <?php endif; ?>
        </div>
        <h5 style="font-size:.95rem;font-weight:800;margin-bottom:2px;"><?= htmlspecialchars($d['name']) ?></h5>
        <div style="color:<?= $accent ?>;font-size:.78rem;font-weight:600;margin-bottom:4px;"><?= htmlspecialchars($d['specialization']) ?></div>
        <div style="font-size:.78rem;color:var(--admin-muted);margin-bottom:8px;"><i class="bi bi-hospital me-1"></i><?= htmlspecialchars($d['hospital_name'] ?? 'Unassigned') ?></div>
        <span class="pill-status <?= $pillClass ?> mb-3 d-inline-block"><?= htmlspecialchars($statusLabel) ?></span>
        <div class="row g-0 mt-2 pt-2" style="border-top:1px solid var(--admin-border);">
          <div class="col-6" style="border-right:1px solid var(--admin-border);">
            <div style="font-weight:800;color:<?= $accent ?>;font-size:1rem;"><?= htmlspecialchars($experienceLabel) ?></div>
            <div style="font-size:.72rem;color:var(--admin-muted);">Experience</div>
          </div>
          <div class="col-6">
            <div style="font-weight:700;font-size:.78rem;color:var(--admin-text);"><?= htmlspecialchars($d['qualification']) ?></div>
            <div style="font-size:.72rem;color:var(--admin-muted);">Qualification</div>
          </div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button type="button"
                  class="btn btn-outline-secondary btn-sm flex-grow-1 js-edit-doctor"
                  data-id="<?= (int)$d['id'] ?>"
                  data-hospital-id="<?= (int)$d['hospital_id'] ?>"
                  data-name="<?= htmlspecialchars($d['name'], ENT_QUOTES) ?>"
                  data-email="<?= htmlspecialchars($d['email'], ENT_QUOTES) ?>"
                  data-phone="<?= htmlspecialchars($d['phone'], ENT_QUOTES) ?>"
                  data-specialization="<?= htmlspecialchars($d['specialization'], ENT_QUOTES) ?>"
                  data-qualification="<?= htmlspecialchars($d['qualification'], ENT_QUOTES) ?>"
                  data-experience-years="<?= (int)$d['experience_years'] ?>"
                  data-gender="<?= htmlspecialchars($d['gender'], ENT_QUOTES) ?>"
                  data-status="<?= htmlspecialchars($statusLabel, ENT_QUOTES) ?>"
                  data-joining-date="<?= htmlspecialchars($d['joining_date'] ?? '', ENT_QUOTES) ?>"
                  data-bio="<?= htmlspecialchars($d['bio'] ?? '', ENT_QUOTES) ?>"
                  data-photo-url="<?= htmlspecialchars($photoUrl ?? '', ENT_QUOTES) ?>"
                  data-bs-toggle="modal" data-bs-target="#editDoctorModal">
            <i class="bi bi-pencil me-1"></i>Edit
          </button>
         <a href="doctor_profile.php?id=<?= (int)$d['id'] ?>"
   class="btn btn-primary btn-sm flex-grow-1">
    <i class="bi bi-eye me-1"></i>Profile
</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></main>

<div class="modal fade" id="addDoctorModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content" style="border-radius:16px;">
  <div class="modal-header" style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;border-radius:16px 16px 0 0;border:none;">
    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Add Doctor</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
  </div>
  <form action="add_doctor.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="modal-body p-4">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" placeholder="Dr. Firstname Lastname" required></div>
        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Phone *</label><input type="text" name="phone" class="form-control" placeholder="+92-300-1234567" required></div>
        <div class="col-md-6"><label class="form-label">Hospital *</label>
          <select class="form-select" name="hospital_id" required>
            <option value="">Select</option>
            <?php foreach ($hospitals as $h): ?>
              <option value="<?= (int)$h['id'] ?>"><?= htmlspecialchars($h['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Specialization *</label><input type="text" name="specialization" class="form-control" placeholder="e.g. Vaccination Officer" required></div>
        <div class="col-md-6"><label class="form-label">Qualification</label><input type="text" name="qualification" class="form-control" placeholder="MBBS, FCPS..."></div>
        <div class="col-md-6"><label class="form-label">Experience (Years)</label><input type="number" name="experience_years" class="form-control" min="0" placeholder="e.g. 10"></div>
        <div class="col-md-6"><label class="form-label">Gender *</label>
          <select class="form-select" name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Status</label>
          <select class="form-select" name="status">
            <option value="Active">Active</option>
            <option value="On Leave">On Leave</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Joining Date</label><input type="date" name="joining_date" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
        <div class="col-12"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="2" placeholder="Short bio (optional)"></textarea></div>
      </div>
    </div>
    <div class="modal-footer" style="border-top:1px solid var(--admin-border);">
      <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Add Doctor</button>
    </div>
  </form>
</div></div></div>

<div class="modal fade" id="editDoctorModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content" style="border-radius:16px;">
  <div class="modal-header" style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;border-radius:16px 16px 0 0;border:none;">
    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Doctor</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
  </div>
  <form id="editDoctorForm" action="edit_doctor.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
    <input type="hidden" name="id" id="edit_id">
    <div class="modal-body p-4">
      <div class="row g-3">
        <div class="col-12 d-flex align-items-center gap-3 mb-2">
          <img id="edit_current_photo" src="" alt="Current photo" style="width:56px;height:56px;border-radius:50%;object-fit:cover;display:none;border:2px solid var(--admin-border);">
          <div id="edit_no_photo_label" class="text-muted small" style="display:none;">No photo currently on file.</div>
        </div>
        <div class="col-md-6"><label class="form-label">Full Name *</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" id="edit_email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Phone *</label><input type="text" name="phone" id="edit_phone" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Hospital *</label>
          <select class="form-select" name="hospital_id" id="edit_hospital_id" required>
            <option value="">Select</option>
            <?php foreach ($hospitals as $h): ?>
              <option value="<?= (int)$h['id'] ?>"><?= htmlspecialchars($h['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Specialization *</label><input type="text" name="specialization" id="edit_specialization" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Qualification</label><input type="text" name="qualification" id="edit_qualification" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Experience (Years)</label><input type="number" name="experience_years" id="edit_experience_years" class="form-control" min="0"></div>
        <div class="col-md-6"><label class="form-label">Gender *</label>
          <select class="form-select" name="gender" id="edit_gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Status</label>
          <select class="form-select" name="status" id="edit_status">
            <option value="Active">Active</option>
            <option value="On Leave">On Leave</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Joining Date</label><input type="date" name="joining_date" id="edit_joining_date" class="form-control"></div>
        <div class="col-md-6">
          <label class="form-label">Photo *</label>
          <input type="file" name="photo" id="edit_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
          <div class="form-text">A new photo upload is required every time you save changes.</div>
        </div>
        <div class="col-12"><label class="form-label">Bio</label><textarea name="bio" id="edit_bio" class="form-control" rows="2"></textarea></div>
      </div>
    </div>
    <div class="modal-footer" style="border-top:1px solid var(--admin-border);">
      <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Save Changes</button>
    </div>
  </form>
</div></div></div>

<script>
document.addEventListener('click', function (e) {
  var btn = e.target.closest('.js-edit-doctor');
  if (!btn) return;

  document.getElementById('edit_id').value = btn.dataset.id || '';
  document.getElementById('edit_name').value = btn.dataset.name || '';
  document.getElementById('edit_email').value = btn.dataset.email || '';
  document.getElementById('edit_phone').value = btn.dataset.phone || '';
  document.getElementById('edit_hospital_id').value = btn.dataset.hospitalId || '';
  document.getElementById('edit_specialization').value = btn.dataset.specialization || '';
  document.getElementById('edit_qualification').value = btn.dataset.qualification || '';
  document.getElementById('edit_experience_years').value = btn.dataset.experienceYears || '0';
  document.getElementById('edit_gender').value = btn.dataset.gender || 'Male';
  document.getElementById('edit_status').value = btn.dataset.status || 'Active';
  document.getElementById('edit_joining_date').value = btn.dataset.joiningDate || '';
  document.getElementById('edit_bio').value = btn.dataset.bio || '';

  // Photo input is always cleared — a new upload is required on every edit
  var photoInput = document.getElementById('edit_photo');
  photoInput.value = '';

  var currentPhotoImg = document.getElementById('edit_current_photo');
  var noPhotoLabel = document.getElementById('edit_no_photo_label');
  if (btn.dataset.photoUrl) {
    currentPhotoImg.src = btn.dataset.photoUrl;
    currentPhotoImg.style.display = 'inline-block';
    noPhotoLabel.style.display = 'none';
  } else {
    currentPhotoImg.style.display = 'none';
    noPhotoLabel.style.display = 'block';
  }
});
</script>
<?php include 'footer.php'; ?>