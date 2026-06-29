<?php
require 'db.php';

// ============================================================
// AJAX POST handler — must be at the very top before any HTML
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  header('Content-Type: application/json');

  if ($_POST['action'] === 'edit') {
    $id       = (int)($_POST['id']       ?? 0);
    $name     = trim($_POST['name']      ?? '');
    $address  = trim($_POST['address']   ?? '');
    $city     = trim($_POST['city']      ?? '');
    $type     = trim($_POST['type']      ?? 'Government');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $contact  = trim($_POST['contact']   ?? '');
    $status   = in_array($_POST['status'] ?? '', ['Active','Inactive']) ? $_POST['status'] : 'Active';

    if ($id <= 0 || $name === '') {
      echo json_encode(['success'=>false,'message'=>"Invalid data. id=$id name=$name"]); exit;
    }

    // name(s) address(s) city(s) type(s) capacity(i) contact(s) status(s) id(i)
    $stmt = mysqli_prepare($conn,
      "UPDATE vaccination_centers SET name=?,address=?,city=?,type=?,capacity=?,contact=?,status=? WHERE id=?");
    if (!$stmt) {
      echo json_encode(['success'=>false,'message'=>'Prepare failed: '.mysqli_error($conn)]); exit;
    }
    mysqli_stmt_bind_param($stmt, 'ssssissi',
      $name, $address, $city, $type, $capacity, $contact, $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    if ($ok && $affected === 0) {
      echo json_encode(['success'=>false,'message'=>"No row found with id=$id. Run schema.sql first."]);
    } else {
      echo json_encode(['success'=>$ok, 'message'=> $ok ? 'Center updated successfully.' : 'DB error: '.mysqli_stmt_error($stmt)]);
    }
    exit;
  }

  if ($_POST['action'] === 'add') {
    $name     = trim($_POST['name']      ?? '');
    $address  = trim($_POST['address']   ?? '');
    $city     = trim($_POST['city']      ?? '');
    $type     = trim($_POST['type']      ?? 'Government');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $contact  = trim($_POST['contact']   ?? '');

    if ($name === '' || $city === '' || $contact === '') {
      echo json_encode(['success'=>false,'message'=>'Name, city and contact are required.']); exit;
    }
    // name(s) address(s) city(s) type(s) capacity(i) contact(s) status hardcoded
    $stmt = mysqli_prepare($conn,
      "INSERT INTO vaccination_centers (name,address,city,type,capacity,contact,status) VALUES (?,?,?,?,?,?,'Active')");
    if (!$stmt) {
      echo json_encode(['success'=>false,'message'=>'Prepare failed: '.mysqli_error($conn)]); exit;
    }
    mysqli_stmt_bind_param($stmt, 'ssssis', $name, $address, $city, $type, $capacity, $contact);
    $ok = mysqli_stmt_execute($stmt);
    echo json_encode(['success'=>$ok, 'message'=> $ok ? 'Center added successfully.' : 'DB error: '.mysqli_stmt_error($stmt)]);
    exit;
  }

  echo json_encode(['success'=>false,'message'=>'Unknown action.']); exit;
}

// ============================================================
// GET — render the page
// ============================================================
$pageTitle = 'Vaccination Centers';
include 'header.php';

// Seed sample centers if table is empty so Edit works from day one
$countRow = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM vaccination_centers"));
if (($countRow[0] ?? 0) == 0) {
  $seeds = [
    ['Aga Khan University Hospital',   'Stadium Road, Karachi',         'Karachi', 'Private',     700,  '021-111-911-911', 'Active'],
    ['Shaukat Khanum Cancer Hospital', 'Johar Town, Lahore',            'Lahore',  'Semi-Government', 195, '042-111-155-555', 'Active'],
    ['Indus Hospital',                 'Korangi Crossing, Karachi',     'Karachi', 'Private',     150,  '021-35112709',    'Active'],
    ['Services Hospital Lahore',       'Jail Road, Lahore',             'Lahore',  'Government',  1800, '042-99203040',    'Active'],
    ['JPMC Hospital',                  'Rafiqui Shaheed Road, Karachi', 'Karachi', 'Government',  800,  '021-99201300',    'Inactive'],
  ];
  foreach ($seeds as $s) {
    $n  = mysqli_real_escape_string($conn, $s[0]);
    $a  = mysqli_real_escape_string($conn, $s[1]);
    $c  = mysqli_real_escape_string($conn, $s[2]);
    $t  = mysqli_real_escape_string($conn, $s[3]);
    $cap= (int)$s[4];
    $co = mysqli_real_escape_string($conn, $s[5]);
    $st = mysqli_real_escape_string($conn, $s[6]);
    mysqli_query($conn,
      "INSERT INTO vaccination_centers (name,address,city,type,capacity,contact,status)
       VALUES ('$n','$a','$c','$t',$cap,'$co','$st')");
  }
}

// Fetch all centers from DB
$centers = [];
$result = mysqli_query($conn, "SELECT * FROM vaccination_centers ORDER BY id DESC");
if ($result) {
  while ($row = mysqli_fetch_assoc($result)) $centers[] = $row;
}

$colors = ['var(--pink)','var(--blue)','#6a1b9a','#e65100','#00695c','#c62828','#558b2f'];
$icons  = ['💉','🏥','💊','🏗️','🩺'];
$total  = count($centers);
$active = count(array_filter($centers, fn($c)=>($c['status']??'Active')==='Active'));
?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon">🏥</span>
      <div><p class="eyebrow mb-1">Centers</p><h1 class="h3 mb-1">Vaccination Centers</h1><p class="text-muted mb-0">All active COVID-19 vaccination centers across Pakistan.</p></div>
    </div>
    <div class="heading-actions">
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCenterModal"><i class="bi bi-plus-lg"></i> Add Center</button>
    </div>
  </div>

  <div id="centerFeedback" class="d-none mb-3"></div>

  <div class="row g-3 mb-3">
    <?php foreach([
      ['🏥', $total,        'Total Centers', 'metric-primary'],
      ['✅', $active,       'Active',        'metric-success'],
      ['⏸️', $total-$active,'Inactive',      'metric-warning'],
    ] as $m): ?>
    <div class="col-6 col-xl-3"><article class="metric-card <?=$m[3]?>"><div class="metric-top"><span class="metric-label"><?=$m[2]?></span><span class="metric-icon"><?=$m[0]?></span></div><div class="metric-value"><?=$m[1]?></div></article></div>
    <?php endforeach; ?>
  </div>

  <div class="row g-3" id="centerCards">
    <?php foreach ($centers as $i => $c):
      $accent   = $colors[$i % count($colors)];
      $icon     = $icons[$i  % count($icons)];
      $isActive = ($c['status'] ?? 'Active') === 'Active';
      $doses    = (int)($c['doses_given'] ?? 0);
      $allDoses = array_column($centers, 'doses_given');
      $maxDoses = $allDoses ? max($allDoses) : 1;
      $pct      = $maxDoses > 0 ? round($doses / $maxDoses * 100) : 0;

      // Data passed to edit modal
      $editData = json_encode([
        'id'       => (int)$c['id'],
        'name'     => $c['name']     ?? '',
        'address'  => $c['address']  ?? '',
        'city'     => $c['city']     ?? '',
        'type'     => $c['type']     ?? 'Government',
        'capacity' => $c['capacity'] ?? '',
        'contact'  => $c['contact']  ?? '',
        'status'   => $c['status']   ?? 'Active',
      ]);
    ?>
    <div class="col-12 col-md-6 col-xl-4">
      <div class="panel h-100" style="border-left:4px solid <?=$accent?>;">
        <div class="d-flex align-items-start justify-content-between mb-3">
          <div class="d-flex align-items-center gap-2">
            <span style="width:44px;height:44px;background:<?=$accent?>18;border-radius:12px;display:grid;place-items:center;font-size:1.4rem;flex-shrink:0;"><?=$icon?></span>
            <div>
              <div style="font-weight:800;font-size:.9rem;line-height:1.3;"><?=htmlspecialchars($c['name']??'')?></div>
              <div style="color:var(--admin-muted);font-size:.75rem;"><?=htmlspecialchars($c['type']??'Government')?></div>
            </div>
          </div>
          <span class="pill-status <?=$isActive?'pill-available':'pill-inactive'?>"><?=$c['status']??'Active'?></span>
        </div>
        <div style="font-size:.82rem;color:var(--admin-muted);line-height:2.2;">
          <div><i class="bi bi-geo-alt-fill me-2" style="color:<?=$accent?>"></i><?=htmlspecialchars($c['address']??'')?></div>
          <?php if (!empty($c['contact'])): ?>
          <div><i class="bi bi-telephone me-2" style="color:<?=$accent?>"></i><?=htmlspecialchars($c['contact'])?></div>
          <?php endif; ?>
          <?php if (!empty($c['capacity'])): ?>
          <div><i class="bi bi-hospital me-2" style="color:<?=$accent?>"></i><?=number_format($c['capacity'])?> capacity/day</div>
          <?php endif; ?>
        </div>
        <?php if ($doses > 0): ?>
        <div class="mt-3 pt-2" style="border-top:1px solid var(--admin-border);">
          <div class="d-flex justify-content-between mb-1"><span style="font-size:.8rem;font-weight:600;">Doses Administered</span><strong style="color:<?=$accent?>;font-size:.85rem;"><?=number_format($doses)?></strong></div>
          <div class="progress"><div class="progress-bar" style="width:<?=$pct?>%;background:<?=$accent?>;" role="progressbar"></div></div>
        </div>
        <?php endif; ?>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-outline-secondary btn-sm flex-grow-1"
            onclick='openEditModal(<?= $editData ?>)'>
            <i class="bi bi-pencil me-1"></i>Edit
          </button>
          <a class="btn btn-primary btn-sm flex-grow-1" href="patients.php"><i class="bi bi-people me-1"></i>Patients</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div></main>

<!-- ADD CENTER MODAL -->
<div class="modal fade" id="addCenterModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;">
      <div class="modal-header" style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;border-radius:16px 16px 0 0;border:none;">
        <h5 class="modal-title"><i class="bi bi-hospital me-2"></i>Add Vaccination Center</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3"><label class="form-label">Center Name *</label><input type="text" id="add_name" class="form-control" placeholder="Hospital / Clinic name"></div>
        <div class="mb-3"><label class="form-label">Address</label><textarea id="add_address" class="form-control" rows="2" placeholder="Full address"></textarea></div>
        <div class="row g-3">
          <div class="col-6"><label class="form-label">City *</label>
            <select id="add_city" class="form-select"><option value="">Select</option><option>Karachi</option><option>Lahore</option><option>Islamabad</option><option>Rawalpindi</option><option>Quetta</option><option>Peshawar</option></select></div>
          <div class="col-6"><label class="form-label">Type</label>
            <select id="add_type" class="form-select"><option>Government</option><option>Private</option><option>Semi-Government</option></select></div>
          <div class="col-6"><label class="form-label">Capacity (daily doses)</label><input type="number" id="add_capacity" class="form-control" placeholder="e.g. 200"></div>
          <div class="col-6"><label class="form-label">Contact *</label><input type="tel" id="add_contact" class="form-control" placeholder="+92-XXX"></div>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--admin-border);">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" onclick="submitAddCenter()"><i class="bi bi-check-circle me-1"></i>Add Center</button>
      </div>
    </div>
  </div>
</div>

<!-- EDIT CENTER MODAL -->
<div class="modal fade" id="editCenterModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;">
      <div class="modal-header" style="background:linear-gradient(135deg,var(--blue),var(--pink));color:#fff;border-radius:16px 16px 0 0;border:none;">
        <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Vaccination Center</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="edit_id">
        <div class="mb-3"><label class="form-label">Center Name *</label><input type="text" id="edit_name" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Address</label><textarea id="edit_address" class="form-control" rows="2"></textarea></div>
        <div class="row g-3">
          <div class="col-6"><label class="form-label">City</label>
            <select id="edit_city" class="form-select">
              <option value="">Select</option><option>Karachi</option><option>Lahore</option>
              <option>Islamabad</option><option>Rawalpindi</option><option>Quetta</option><option>Peshawar</option>
            </select></div>
          <div class="col-6"><label class="form-label">Type</label>
            <select id="edit_type" class="form-select">
              <option>Government</option><option>Private</option><option>Semi-Government</option>
            </select></div>
          <div class="col-6"><label class="form-label">Capacity</label><input type="number" id="edit_capacity" class="form-control"></div>
          <div class="col-6"><label class="form-label">Contact</label><input type="tel" id="edit_contact" class="form-control"></div>
          <div class="col-12"><label class="form-label">Status</label>
            <select id="edit_status" class="form-select"><option value="Active">Active</option><option value="Inactive">Inactive</option></select></div>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--admin-border);">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" id="editSaveBtn" onclick="submitEditCenter()"><i class="bi bi-check-circle me-1"></i>Save Changes</button>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script>
function showFeedback(msg, type) {
  const el = document.getElementById('centerFeedback');
  el.className = 'alert alert-' + type + ' mb-3';
  el.textContent = msg;
  el.classList.remove('d-none');
  setTimeout(() => el.classList.add('d-none'), 5000);
}

function openEditModal(data) {
  document.getElementById('edit_id').value       = data.id;
  document.getElementById('edit_name').value     = data.name;
  document.getElementById('edit_address').value  = data.address;
  document.getElementById('edit_capacity').value = data.capacity;
  document.getElementById('edit_contact').value  = data.contact;

  // Set <select> values
  const setSelect = (id, val) => {
    const sel = document.getElementById(id);
    for (let o of sel.options) {
      if (o.value === val || o.text === val) { sel.value = o.value; return; }
    }
    sel.value = '';
  };
  setSelect('edit_city',   data.city);
  setSelect('edit_type',   data.type);
  setSelect('edit_status', data.status);

  new bootstrap.Modal(document.getElementById('editCenterModal')).show();
}

function submitEditCenter() {
  const id   = document.getElementById('edit_id').value;
  const name = document.getElementById('edit_name').value.trim();
  if (!name) { alert('Center name is required.'); return; }

  const btn = document.getElementById('editSaveBtn');
  btn.disabled = true;
  btn.textContent = 'Saving...';

  const fd = new FormData();
  fd.append('action',   'edit');
  fd.append('id',       id);
  fd.append('name',     name);
  fd.append('address',  document.getElementById('edit_address').value);
  fd.append('city',     document.getElementById('edit_city').value);
  fd.append('type',     document.getElementById('edit_type').value);
  fd.append('capacity', document.getElementById('edit_capacity').value);
  fd.append('contact',  document.getElementById('edit_contact').value);
  fd.append('status',   document.getElementById('edit_status').value);

  fetch('centers.php', { method: 'POST', body: fd })
    .then(r => r.text())          // text first so we can debug non-JSON
    .then(text => {
      let d;
      try { d = JSON.parse(text); }
      catch(e) {
        console.error('Non-JSON response:', text);
        showFeedback('Server error — check console for details.', 'danger');
        return;
      }
      bootstrap.Modal.getInstance(document.getElementById('editCenterModal')).hide();
      showFeedback(d.message, d.success ? 'success' : 'danger');
      if (d.success) setTimeout(() => location.reload(), 1200);
    })
    .catch(err => {
      console.error(err);
      showFeedback('Request failed: ' + err.message, 'danger');
    })
    .finally(() => {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Save Changes';
    });
}

function submitAddCenter() {
  const name    = document.getElementById('add_name').value.trim();
  const city    = document.getElementById('add_city').value;
  const contact = document.getElementById('add_contact').value.trim();
  if (!name || !city || !contact) { alert('Name, city and contact are required.'); return; }

  const fd = new FormData();
  fd.append('action',   'add');
  fd.append('name',     name);
  fd.append('address',  document.getElementById('add_address').value);
  fd.append('city',     city);
  fd.append('type',     document.getElementById('add_type').value);
  fd.append('capacity', document.getElementById('add_capacity').value);
  fd.append('contact',  contact);

  fetch('centers.php', { method: 'POST', body: fd })
    .then(r => r.text())
    .then(text => {
      let d;
      try { d = JSON.parse(text); }
      catch(e) { showFeedback('Server error — check console.', 'danger'); console.error(text); return; }
      bootstrap.Modal.getInstance(document.getElementById('addCenterModal')).hide();
      showFeedback(d.message, d.success ? 'success' : 'danger');
      if (d.success) setTimeout(() => location.reload(), 1200);
    });
}
</script>
