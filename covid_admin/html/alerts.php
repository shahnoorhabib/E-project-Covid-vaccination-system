<?php $pageTitle = 'Notifications'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-bell"></i></span>
      <div><p class="eyebrow mb-1">Alerts</p><h1 class="h3 mb-1">Notifications</h1><p class="text-muted mb-0">System alerts and vaccination program notifications.</p></div>
    </div>
    <div class="heading-actions">
      <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-check2-all"></i> Mark All Read</button>
    </div>
  </div>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="panel">
        <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-bell-fill" style="color:var(--pink);"></i><span>All Notifications</span></h2></div>
          <span class="badge text-bg-pink">5 New</span>
        </div>
        <?php $notifs=[
          ['💉','stock','124 vaccinations administered today across all centers','Vaccination Update','2 minutes ago',true,'var(--pink)'],
          ['📅','info','48 appointments scheduled for tomorrow — June 15, 2026','Appointments','15 minutes ago',true,'var(--blue)'],
          ['⚠️','warning','AstraZeneca stock critically low — 320 doses remaining at Indus Hospital','Stock Alert','1 hour ago',true,'#e65100'],
          ['✅','success','9,814 vaccination certificates successfully auto-issued and delivered','Certificates','2 hours ago',true,'#0f766e'],
          ['👤','info','32 new patients registered across all vaccination centers','New Patients','3 hours ago',true,'var(--blue)'],
          ['🔁','info','Booster dose registration is now open for eligible patients','Booster Drive','5 hours ago',false,'#6a1b9a'],
          ['🏥','success','Services Hospital Lahore joined the vaccination network','New Center','1 day ago',false,'#00695c'],
          ['📊','info','Monthly vaccination report for May 2026 is ready for download','Report Ready','2 days ago',false,'var(--pink)'],
          ['💊','warning','Sinopharm batch SIN-2026-B12 expires in 30 days','Expiry Alert','2 days ago',false,'#e65100'],
          ['🔒','info','System maintenance scheduled for 2:00 AM on June 20, 2026','Maintenance','3 days ago',false,'var(--admin-muted)'],
        ];
        foreach($notifs as $n): ?>
        <div class="d-flex align-items-start gap-3 py-3" style="border-bottom:1px solid var(--admin-border);<?=$n[6]?'background:'.($n[2]?'linear-gradient(135deg,'.($n[6]=='var(--pink)'?'#fff8fd':'#f8faff').',transparent)':'transparent'):'background:transparent'?>">
          <div style="width:42px;height:42px;background:<?=$n[6]?>18;border-radius:12px;display:grid;place-items:center;font-size:1.2rem;flex-shrink:0;"><?=$n[0]?></div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div>
                <span style="font-size:.72rem;font-weight:800;text-transform:uppercase;color:<?=$n[6]?>;letter-spacing:.5px;"><?=$n[1]?></span>
                <?php if($n[6]): ?><?php if($n[2]): ?><span class="badge text-bg-pink ms-1" style="font-size:.62rem;">NEW</span><?php endif; ?><?php endif; ?>
                <p class="mb-0 mt-1" style="font-size:.87rem;font-weight:<?=$n[6]?'600':'400'?>;color:var(--admin-text);"><?=$n[2]?></p>
                <span style="font-size:.78rem;color:var(--admin-muted);"><?=$n[3]?> · <?=$n[4]?></span>
              </div>
              <button class="btn btn-light btn-sm" style="flex-shrink:0;font-size:.75rem;"><i class="bi bi-x"></i></button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="panel mb-3">
        <div class="panel-header-pink"><h2 class="h5 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Critical Alerts</h2></div>
        <?php $crits=[
          ['⚠️','AstraZeneca — 320 doses left','Indus Hospital, Karachi','#e65100'],
          ['❌','Sputnik V — Out of Stock','All Centers','#c62828'],
          ['⏰','2 Batches Expiring Soon','Next 30 days','#d97706'],
        ]; foreach($crits as $c): ?>
        <div class="d-flex align-items-center gap-3 py-2" style="border-bottom:1px solid var(--admin-border);">
          <span style="width:36px;height:36px;background:<?=$c[3]?>18;border-radius:10px;display:grid;place-items:center;font-size:1rem;flex-shrink:0;"><?=$c[0]?></span>
          <div><div style="font-weight:700;font-size:.85rem;color:<?=$c[3]?>;"><?=$c[1]?></div><div style="font-size:.78rem;color:var(--admin-muted);"><?=$c[2]?></div></div>
        </div>
        <?php endforeach; ?>
        <a href="vaccines.php" class="btn btn-primary btn-sm w-100 mt-3"><i class="bi bi-capsule me-1"></i>Manage Stock</a>
      </div>
      <div class="panel">
        <div class="panel-header-blue"><h2 class="h5 mb-0"><i class="bi bi-calendar-check me-2"></i>Today's Summary</h2></div>
        <?php $s=[['💉','1,240','Doses Today'],['👤','32','New Patients'],['📅','48','Appointments'],['📋','124','Certs Issued']]; foreach($s as $ss): ?>
        <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--admin-border);">
          <span style="font-size:.85rem;"><?=$ss[0]?> <?=$ss[2]?></span>
          <strong style="color:var(--pink);"><?=$ss[1]?></strong>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
