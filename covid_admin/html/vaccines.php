<?php
session_start();

if (!isset($_SESSION['vaccine_stock'])) {
    $_SESSION['vaccine_stock'] = [
        'Pfizer-BioNTech' => 12500,
        'Moderna' => 8400,
        'Sinopharm' => 6200,
        'AstraZeneca' => 320,
        'Johnson & Johnson' => 4080,
        'Sputnik V' => 0
    ];
}

if (isset($_POST['update_stock'])) {
    $vaccine = $_POST['vaccine_name'];
    $qty     = (int)$_POST['stock_add'];

    if (isset($_SESSION['vaccine_stock'][$vaccine])) {
        $_SESSION['vaccine_stock'][$vaccine] += $qty;
    }
}
?>

<?php $pageTitle = 'Vaccines & Stock'; include 'header.php'; ?>

<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon">💊</span>
      <div><p class="eyebrow mb-1">Inventory</p><h1 class="h3 mb-1">Vaccines & Stock</h1><p class="text-muted mb-0">Monitor COVID-19 vaccine inventory across all centers.</p></div>
    </div>
    <div class="heading-actions">
      <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-download"></i> Export</a>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addVaccineModal"><i class="bi bi-plus-lg"></i> Add Vaccine</button>
    </div>
  </div>

  <!-- Stock Stats -->
  <div class="row g-3 mb-3">
    <?php $s=[['📦','32,500','Total Stock','metric-primary'],['✅','5','Available Brands','metric-success'],['⚠️','2','Low Stock Items','metric-warning'],['❌','1','Out of Stock','metric-danger']]; foreach($s as $m): ?>
    <div class="col-6 col-xl-3"><article class="metric-card <?=$m[3]?>"><div class="metric-top"><span class="metric-label"><?=$m[2]?></span><span class="metric-icon"><?=$m[0]?></span></div><div class="metric-value"><?=$m[1]?></div></article></div>
    <?php endforeach; ?>
  </div>

  <!-- Vaccine Cards -->
  <div class="row g-3 mb-4">
    <?php $vax = [
[
'Pfizer-BioNTech',
'Comirnaty',
'Pfizer Inc.',
'COVID-19',
'2',
$_SESSION['vaccine_stock']['Pfizer-BioNTech'],
'2°C to -70°C',
'Available',
'var(--pink)',
'💊',
'Dec 2026'
],

[
'Moderna',
'Spikevax',
'Moderna Inc.',
'COVID-19',
'2',
$_SESSION['vaccine_stock']['Moderna'],
'-20°C',
'Available',
'var(--blue)',
'💊',
'Sep 2026'
],

[
'Sinopharm',
'BBIBP-CorV',
'Sinopharm',
'COVID-19',
'2',
$_SESSION['vaccine_stock']['Sinopharm'],
'2°C to 8°C',
'Available',
'#6a1b9a',
'💊',
'Oct 2026'
],

[
'AstraZeneca',
'Vaxzevria',
'AstraZeneca',
'COVID-19',
'2',
$_SESSION['vaccine_stock']['AstraZeneca'],
'2°C to 8°C',
'Low Stock',
'#e65100',
'⚠️',
'Jul 2026'
],

[
'Johnson & Johnson',
'Janssen',
'Janssen',
'COVID-19',
'1',
$_SESSION['vaccine_stock']['Johnson & Johnson'],
'2°C to 8°C',
'Available',
'#00695c',
'💊',
'Nov 2026'
],

[
'Sputnik V',
'Gam-COVID-Vac',
'Gamaleya',
'COVID-19',
'2',
$_SESSION['vaccine_stock']['Sputnik V'],
'2°C to 8°C',
'Out of Stock',
'#c62828',
'❌',
'—'
]
];
    $sc=['Available'=>'pill-available','Low Stock'=>'pill-out','Out of Stock'=>'pill-inactive'];
    foreach($vax as $v): $s=$sc[$v[7]]??'pill-out'; ?>
    <div class="col-12 col-md-6 col-xl-4">
      <div class="panel" style="border-left:4px solid <?=$v[8]?>;">
        <div class="d-flex align-items-start justify-content-between mb-3">
          <div class="d-flex align-items-center gap-2">
            <span style="width:44px;height:44px;background:<?=$v[8]?>18;border-radius:12px;display:grid;place-items:center;font-size:1.3rem;flex-shrink:0;"><?=$v[9]?></span>
            <div><div style="font-weight:800;font-size:.92rem;"><?=$v[0]?></div><div style="color:var(--admin-muted);font-size:.78rem;"><?=$v[1]?> · <?=$v[2]?></div></div>
          </div>
          <span class="pill-status <?=$s?>"><?=$v[7]?></span>
        </div>
        <div style="font-size:.83rem;color:var(--admin-muted);margin-bottom:.75rem;">
          <div class="d-flex justify-content-between mb-1"><span>Disease Target:</span><strong style="color:var(--admin-text);"><?=$v[3]?></strong></div>
          <div class="d-flex justify-content-between mb-1"><span>Doses Required:</span><strong style="color:var(--admin-text);"><?=$v[4]?></strong></div>
          <div class="d-flex justify-content-between mb-1"><span>Storage:</span><strong style="color:var(--admin-text);"><?=$v[5]==='0'?'N/A':$v[6]?></strong></div>
          <div class="d-flex justify-content-between"><span>Expiry:</span><strong style="color:var(--admin-text);"><?=$v[10]?></strong></div>
        </div>
        <div class="mb-2">
          <div class="d-flex justify-content-between mb-1"><span style="font-size:.8rem;font-weight:600;">Stock Remaining</span><span style="font-size:.8rem;font-weight:800;color:<?=$v[8]?>;"><?=number_format($v[5])?> doses</span></div>
          <?php $pct=$v[5]>0?min(100,round($v[5]/12500*100)):0; ?>
          <div class="progress"><div class="progress-bar" style="width:<?=$pct?>%;background:<?=$v[8]?>;" role="progressbar"></div></div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-outline-secondary btn-sm flex-grow-1" data-bs-toggle="modal" data-bs-target="#editVaccineModal"><i class="bi bi-pencil me-1"></i>Update Stock</button>
<a href="administer_vaccine.php?vaccine=<?= urlencode($v[0]) ?>"
   class="btn btn-primary btn-sm flex-grow-1">
    <i class="bi bi-shield-plus me-1"></i>Administer
</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Stock Table -->
  <div class="panel">
    <div class="panel-header-blue"><h2 class="h5 mb-0"><i class="bi bi-table me-2"></i>Stock Summary by Center</h2></div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Center</th><th>Pfizer</th><th>Moderna</th><th>Sinopharm</th><th>AstraZeneca</th><th>J&J</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
          <?php $centers=[
            ['Aga Khan Hospital — Karachi',3200,2100,1800,120,900,8120,'Available'],
            ['Shaukat Khanum — Lahore',2800,1900,1500,100,820,7120,'Available'],
            ['Indus Hospital — Karachi',2100,1600,1200,50,640,5590,'Low Stock'],
            ['Services Hospital — Lahore',2400,1800,1100,30,900,6230,'Available'],
            ['Liaquat National — Karachi',2000,1000,600,20,820,4440,'Low Stock'],
          ]; foreach($centers as $c):
            $s=$c[7]==='Available'?'pill-available':'pill-out'; ?>
          <tr>
            <td style="font-weight:600;font-size:.87rem;"><?=$c[0]?></td>
            <?php for($i=1;$i<=5;$i++): ?><td style="font-size:.85rem;"><?=number_format($c[$i])?></td><?php endfor; ?>
            <td style="font-weight:800;color:var(--pink);"><?=number_format($c[6])?></td>
            <td><span class="pill-status <?=$s?>"><?=$c[7]?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div></main>

<!-- Add Vaccine Modal -->
<div class="modal fade" id="addVaccineModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;">
      <div class="modal-header" style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;border-radius:16px 16px 0 0;border:none;">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add Vaccine Stock</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form class="needs-validation" novalidate>
          <div class="mb-3"><label class="form-label">Vaccine Type *</label>
            <select class="form-select" required><option value="">Select</option><option>Pfizer-BioNTech</option><option>Moderna</option><option>Sinopharm</option><option>AstraZeneca</option><option>Johnson & Johnson</option><option>Sputnik V</option></select>
          </div>
          <div class="mb-3"><label class="form-label">Center *</label>
            <select class="form-select" required><option value="">Select Center</option><option>Aga Khan, Karachi</option><option>Shaukat Khanum, Lahore</option><option>Indus Hospital, Karachi</option></select>
          </div>
          <div class="row g-3">
            <div class="col-6"><label class="form-label">Stock Quantity *</label><input type="number" class="form-control" placeholder="e.g. 500" min="1" required></div>
            <div class="col-6"><label class="form-label">Expiry Date *</label><input type="date" class="form-control" required></div>
            <div class="col-6"><label class="form-label">Batch Number</label><input type="text" class="form-control" placeholder="e.g. PFZ-2026-A50"></div>
            <div class="col-6"><label class="form-label">Price / Dose (PKR)</label><input type="number" class="form-control" placeholder="0 = Free" min="0"></div>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--admin-border);">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Add Stock</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editVaccineModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;">

            <form method="POST">

                <div class="modal-header" style="background:linear-gradient(135deg,var(--blue),var(--blue-dark));color:#fff;">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil me-2"></i>Update Stock
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">

                    <div class="mb-3">
                        <label class="form-label">Vaccine</label>
                        <select name="vaccine_name" class="form-select" required>
                            <option value="Pfizer-BioNTech">Pfizer-BioNTech</option>
                            <option value="Moderna">Moderna</option>
                            <option value="Sinopharm">Sinopharm</option>
                            <option value="AstraZeneca">AstraZeneca</option>
                            <option value="Johnson & Johnson">Johnson & Johnson</option>
                            <option value="Sputnik V">Sputnik V</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Additional Doses</label>
                        <input type="number"
                               name="stock_add"
                               class="form-control"
                               min="1"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option>Available</option>
                            <option>Low Stock</option>
                            <option>Out of Stock</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            name="update_stock"
                            class="btn btn-info">
                        <i class="bi bi-check-circle me-1"></i>
                        Update Stock
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
