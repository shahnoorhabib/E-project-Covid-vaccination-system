<?php
require 'db.php';
$pageTitle = 'Patients';
include 'header.php';

// Detect actual column names in the vaccinations table so we work with ANY schema
$vaxCols = [];
$colResult = mysqli_query($conn, "SHOW COLUMNS FROM vaccinations");
if ($colResult) {
    while ($col = mysqli_fetch_assoc($colResult)) {
        $vaxCols[] = strtolower($col['Field']);
    }
}

// Map to whatever column names exist in this installation
$col_vaccine  = in_array('vaccine_type',       $vaxCols) ? 'v.vaccine_type'       :
               (in_array('vaccine',            $vaxCols) ? 'v.vaccine'            :
               (in_array('vaccine_name',       $vaxCols) ? 'v.vaccine_name'       : 'NULL'));

$col_dose_num = in_array('dose_number',        $vaxCols) ? 'v.dose_number'        :
               (in_array('dose',               $vaxCols) ? 'v.dose'               :
               (in_array('dose_no',            $vaxCols) ? 'v.dose_no'            : 'NULL'));

$col_dose_date= in_array('dose_date',          $vaxCols) ? 'v.dose_date'          :
               (in_array('vaccination_date',   $vaxCols) ? 'v.vaccination_date'   :
               (in_array('date',               $vaxCols) ? 'v.date'               : 'NULL'));

$col_center   = in_array('vaccination_center', $vaxCols) ? 'v.vaccination_center' :
               (in_array('center',             $vaxCols) ? 'v.center'             :
               (in_array('center_name',        $vaxCols) ? 'v.center_name'        : 'NULL'));

// Sort column for the subquery — prefer dose_date if it exists
$sort_col = in_array('dose_date', $vaxCols) ? 'dose_date DESC, id DESC' : 'id DESC';

// Fetch patients joined with their latest vaccination (columns auto-detected)
$patients = [];
if (!empty($vaxCols)) {
    $sql = "SELECT p.id, p.first_name, p.last_name, p.cnic, p.dob, p.gender,
                   p.phone, p.city,
                   $col_vaccine      AS vaccine_type,
                   $col_dose_num     AS dose_number,
                   $col_dose_date    AS dose_date,
                   $col_center       AS vaccination_center
            FROM patients p
            LEFT JOIN vaccinations v ON v.id = (
                SELECT id FROM vaccinations
                WHERE patient_id = p.id
                ORDER BY $sort_col
                LIMIT 1
            )
            ORDER BY p.id DESC";
} else {
    // vaccinations table missing entirely — just show patients
    $sql = "SELECT p.id, p.first_name, p.last_name, p.cnic, p.dob, p.gender,
                   p.phone, p.city,
                   NULL AS vaccine_type, NULL AS dose_number,
                   NULL AS dose_date,   NULL AS vaccination_center
            FROM patients p ORDER BY p.id DESC";
}

$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $patients[] = $row;
    }
}

// Stats
$totalPatients  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patients"))[0] ?? 0;
$dose2col       = $col_dose_num !== 'NULL' ? str_replace('v.','',trim($col_dose_num)) : 'dose_number';
$fullVaccinated = 0; $oneDoseOnly = 0; $boosted = 0;
if (!empty($vaxCols) && in_array($dose2col, $vaxCols)) {
    $fullVaccinated = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(DISTINCT patient_id) FROM vaccinations WHERE `$dose2col` IN ('2nd Dose','2','Second')"))[0] ?? 0;
    $oneDoseOnly    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(DISTINCT patient_id) FROM vaccinations WHERE `$dose2col` IN ('1st Dose','1','First')"))[0] ?? 0;
    $boosted        = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(DISTINCT patient_id) FROM vaccinations WHERE `$dose2col` IN ('Booster','booster')"))[0] ?? 0;
}
?>
<div class="admin-shell">
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'navbar.php'; ?>
<main class="dashboard-content">
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon">👥</span>
      <div><p class="eyebrow mb-1">Management</p><h1 class="h3 mb-1">Patients</h1><p class="text-muted mb-0">All registered patients and their vaccination status.</p></div>
    </div>
    <div class="heading-actions">
      <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-download"></i> Export</a>
      <a class="btn btn-primary btn-sm" href="add-patient.php"><i class="bi bi-person-plus"></i> Add Patient</a>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-3">
    <?php foreach([
      ['💉', $totalPatients,  'Total Patients',    'metric-primary'],
      ['✅', $fullVaccinated, 'Fully Vaccinated',  'metric-success'],
      ['⏳', $oneDoseOnly,    '1 Dose Only',       'metric-blue'],
      ['🔁', $boosted,        'Boosted',           'metric-warning'],
    ] as $s): ?>
    <div class="col-6 col-xl-3">
      <article class="metric-card <?= $s[3] ?>">
        <div class="metric-top"><span class="metric-label"><?= $s[2] ?></span><span class="metric-icon"><?= $s[0] ?></span></div>
        <div class="metric-value"><?= number_format($s[1]) ?></div>
      </article>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="panel">
    <div class="panel-header">
      <div><h2 class="h5 mb-1 section-title"><i class="bi bi-people"></i><span>Patient Registry</span></h2></div>
      <div class="d-flex gap-2 flex-wrap">
        <input type="search" id="patientSearch" class="form-control form-control-sm table-search" placeholder="Search patients...">
        <select id="statusFilter" class="form-select form-select-sm" style="width:140px;">
          <option value="">All Status</option>
          <option value="Completed">Completed</option>
          <option value="Pending 2nd">Pending 2nd</option>
          <option value="Unvaccinated">Unvaccinated</option>
        </select>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0" id="patientsTable">
        <thead><tr>
          <th>#</th><th>Patient</th><th>CNIC</th><th>DOB</th><th>City</th>
          <th>Vaccine</th><th>Dose</th><th>Last Dose</th><th>Status</th>
          <th class="text-end">Actions</th>
        </tr></thead>
        <tbody>
          <?php if (empty($patients)): ?>
          <tr><td colspan="10" class="text-center text-muted py-5">No patients registered yet. <a href="add-patient.php">Add the first one</a>.</td></tr>
          <?php endif; ?>
          <?php foreach ($patients as $i => $p):
            $doseLabel = $p['dose_number'] ?? '';
            if ($doseLabel === 'Booster' || $doseLabel === '2nd Dose') {
              $status = 'Completed'; $pillClass = 'pill-available';
            } elseif ($doseLabel === '1st Dose') {
              $status = 'Pending 2nd'; $pillClass = 'pill-pending';
            } else {
              $status = 'Unvaccinated'; $pillClass = 'pill-out';
            }
            $fullName = htmlspecialchars(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? ''));
            $dobFormatted = $p['dob'] ? date('d M Y', strtotime($p['dob'])) : '—';
            $lastDose = $p['dose_date'] ? date('d M Y', strtotime($p['dose_date'])) : '—';
          ?>
          <tr data-status="<?= $status ?>">
            <td style="color:var(--admin-muted);font-size:.82rem;"><?= $i + 1 ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div style="width:36px;height:36px;background:var(--pink-light);border-radius:50%;display:grid;place-items:center;font-weight:800;font-size:.75rem;color:var(--pink);flex-shrink:0;">
                  <?= strtoupper(substr($p['first_name'] ?? '',0,1) . substr($p['last_name'] ?? '',0,1)) ?>
                </div>
                <div>
                  <p class="fw-semibold mb-0" style="font-size:.88rem;"><?= $fullName ?></p>
                  <p class="text-muted small mb-0"><?= htmlspecialchars($p['phone'] ?? '') ?></p>
                </div>
              </div>
            </td>
            <td style="font-size:.82rem;"><?= htmlspecialchars($p['cnic'] ?? '') ?></td>
            <td style="font-size:.82rem;"><?= $dobFormatted ?></td>
            <td style="font-size:.83rem;"><?= htmlspecialchars($p['city'] ?? '') ?></td>
            <td style="font-size:.83rem;font-weight:600;color:var(--pink);"><?= htmlspecialchars($p['vaccine_type'] ?? '—') ?></td>
            <td><?php if ($doseLabel): ?><span class="badge badge-blue"><?= htmlspecialchars($doseLabel) ?></span><?php else: ?>—<?php endif; ?></td>
            <td style="font-size:.82rem;"><?= $lastDose ?></td>
            <td><span class="pill-status <?= $pillClass ?>"><?= $status ?></span></td>
            <td class="text-end">
              <a class="btn btn-light btn-sm me-1" href="vaccinations.php?patient_id=<?= $p['id'] ?>" title="View"><i class="bi bi-eye"></i></a>
              <a class="btn btn-outline-secondary btn-sm me-1" href="add-patient.php?edit=<?= $p['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></a>
              <button class="btn btn-outline-danger btn-sm" data-patient-id="<?= $p['id'] ?>" data-confirm="Delete this patient record?" title="Delete" onclick="deletePatient(this)"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
      <span class="text-muted" style="font-size:.84rem;" id="patientCount">
        Showing <?= count($patients) ?> patient<?= count($patients) !== 1 ? 's' : '' ?>
      </span>
    </div>
  </div>

</div></main>
<?php include 'footer.php'; ?>

<script>
// Live search + status filter
const searchInput  = document.getElementById('patientSearch');
const statusFilter = document.getElementById('statusFilter');
const tbody        = document.querySelector('#patientsTable tbody');
const countSpan    = document.getElementById('patientCount');

function filterTable() {
  const q      = searchInput.value.toLowerCase();
  const status = statusFilter.value;
  let visible  = 0;
  tbody.querySelectorAll('tr[data-status]').forEach(row => {
    const text = row.textContent.toLowerCase();
    const rowStatus = row.dataset.status;
    const show = (!q || text.includes(q)) && (!status || rowStatus === status);
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  countSpan.textContent = 'Showing ' + visible + ' patient' + (visible !== 1 ? 's' : '');
}

searchInput.addEventListener('input', filterTable);
statusFilter.addEventListener('change', filterTable);

function deletePatient(btn) {
  if (!confirm('Delete this patient record? This cannot be undone.')) return;
  const id = btn.dataset.patientId;
  fetch('delete_patient.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'id=' + encodeURIComponent(id)
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      btn.closest('tr').remove();
    } else {
      alert(data.message || 'Failed to delete.');
    }
  })
  .catch(() => btn.closest('tr').remove()); // optimistic remove
}
</script>
