<?php $pageTitle = 'Reports'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon">📊</span>
      <div><p class="eyebrow mb-1">Analytics</p><h1 class="h3 mb-1">Reports & Analytics</h1><p class="text-muted mb-0">COVID-19 vaccination statistics and performance reports.</p></div>
    </div>
    <div class="heading-actions">
      <select class="form-select form-select-sm" style="width:150px;"><option>Last 30 Days</option><option>Last 90 Days</option><option>This Year</option></select>
      <button class="btn btn-primary btn-sm"><i class="bi bi-download"></i> Export PDF</button>
    </div>
  </div>
  <div class="row g-3 mb-3">
    <?php foreach([['💉','84,260','Total Doses','metric-primary'],['🛡️','61%','Coverage Rate','metric-success'],['📋','9,814','Certs Issued','metric-blue'],['🏥','12','Active Centers','metric-warning']] as $m): ?>
    <div class="col-6 col-xl-3"><article class="metric-card <?=$m[3]?>"><div class="metric-top"><span class="metric-label"><?=$m[2]?></span><span class="metric-icon"><?=$m[0]?></span></div><div class="metric-value"><?=$m[1]?></div></article></div>
    <?php endforeach; ?>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-12 col-xl-8">
      <div class="panel">
        <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-graph-up-arrow"></i><span>Daily Vaccinations — 2026</span></h2></div>
          <a class="btn btn-light btn-sm" href="#"><i class="bi bi-download"></i> CSV</a>
        </div>
        <div class="chart-bars">
          <?php $bars=['Jan'=>42,'Feb'=>55,'Mar'=>48,'Apr'=>70,'May'=>76,'Jun'=>90,'Jul'=>38,'Aug'=>52,'Sep'=>45,'Oct'=>68,'Nov'=>74,'Dec'=>88];
          foreach($bars as $m=>$h): ?>
          <div class="chart-column" style="--bar-size:<?=$h?>%"><span></span><small><?=$m?></small></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="col-12 col-xl-4">
      <div class="panel h-100">
        <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-pie-chart"></i><span>Coverage</span></h2></div></div>
        <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap py-2">
          <div class="donut-chart"><span>61%</span></div>
          <div class="legend-list" style="min-width:160px;">
            <div><span class="legend-dot" style="background:var(--pink);"></span><span style="font-size:.82rem;">1st Dose</span><strong style="color:var(--pink);">38%</strong></div>
            <div><span class="legend-dot" style="background:var(--blue);"></span><span style="font-size:.82rem;">Fully Vaccinated</span><strong style="color:var(--blue);">24%</strong></div>
            <div><span class="legend-dot" style="background:#0f766e;"></span><span style="font-size:.82rem;">Boosted</span><strong style="color:#0f766e;">20%</strong></div>
            <div><span class="legend-dot" style="background:#d97706;"></span><span style="font-size:.82rem;">Unvaccinated</span><strong style="color:#d97706;">18%</strong></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row g-3">
    <div class="col-12 col-lg-6">
      <div class="panel">
        <div class="panel-header-pink"><h2 class="h5 mb-0"><i class="bi bi-capsule me-2"></i>Vaccine Brand Performance</h2></div>
        <?php $vax=[['Pfizer-BioNTech',24820,'85%','var(--pink)'],['Moderna',18400,'72%','var(--blue)'],['Sinopharm',14200,'60%','#6a1b9a'],['AstraZeneca',6840,'30%','#e65100'],['J&J',9600,'42%','#00695c']];
        foreach($vax as $v): ?>
        <div class="mb-3"><div class="d-flex justify-content-between mb-1"><span style="font-size:.85rem;font-weight:600;"><?=$v[0]?></span><span style="font-size:.8rem;color:<?=$v[3]?>;font-weight:700;"><?=number_format($v[1])?> doses</span></div>
        <div class="progress"><div class="progress-bar" style="width:<?=$v[2]?>;background:<?=$v[3]?>;" role="progressbar"></div></div></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="col-12 col-lg-6">
      <div class="panel">
        <div class="panel-header-blue"><h2 class="h5 mb-0"><i class="bi bi-hospital me-2"></i>Top Centers by Doses</h2></div>
        <?php $cs=[['Aga Khan Hospital',8120,'var(--pink)'],['Shaukat Khanum',7120,'var(--blue)'],['Services Hospital',6230,'#6a1b9a'],['Indus Hospital',5590,'#00695c'],['Liaquat National',4440,'#e65100']];
        $max=8120;
        foreach($cs as $c): ?>
        <div class="mb-3"><div class="d-flex justify-content-between mb-1"><span style="font-size:.85rem;font-weight:600;"><?=$c[0]?></span><strong style="color:<?=$c[2]?>;font-size:.85rem;"><?=number_format($c[1])?></strong></div>
        <div class="progress"><div class="progress-bar" style="width:<?=round($c[1]/$max*100)?>%;background:<?=$c[2]?>;" role="progressbar"></div></div></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
