<?php $pageTitle = 'Settings'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-gear"></i></span>
      <div><p class="eyebrow mb-1">Configuration</p><h1 class="h3 mb-1">Settings</h1><p class="text-muted mb-0">System and vaccination program configuration.</p></div>
    </div>
    <div class="heading-actions"><button class="btn btn-primary btn-sm"><i class="bi bi-check-circle"></i> Save All</button></div>
  </div>
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="panel mb-4">
        <div class="panel-header-pink"><h2 class="h5 mb-0"><i class="bi bi-shield-plus me-2"></i>Vaccination Settings</h2></div>
        <div class="settings-list">
          <?php $sets=[['Enable Auto-Certificate Issue','Automatically issue certificate after 2nd dose'],['SMS Notifications to Patients','Send appointment reminders via SMS'],['Booster Dose Registration Open','Allow patients to register for booster'],['Walk-in Vaccination Allowed','Centers accept walk-in patients without appointment'],['Low Stock Alert (Below 500 doses)','Send alert when vaccine stock falls below threshold']];
          foreach($sets as $i=>$s): ?>
          <div class="settings-row">
            <span><strong style="font-size:.88rem;"><?=$s[0]?></strong><small><?=$s[1]?></small></span>
            <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" <?=in_array($i,[0,1,2,3])?'checked':''?>></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header-blue"><h2 class="h5 mb-0"><i class="bi bi-bell me-2"></i>Notification Settings</h2></div>
        <div class="settings-list">
          <?php $ns=[['Email Alerts for New Registrations',true],['Daily Report Email',true],['Stock Low Email Alert',true],['Browser Notifications',false],['WhatsApp Notifications',false]];
          foreach($ns as $n): ?>
          <div class="settings-row">
            <span><strong style="font-size:.88rem;"><?=$n[0]?></strong></span>
            <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" <?=$n[1]?'checked':''?>></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="panel mb-4">
        <div class="panel-header" style="background:linear-gradient(135deg,#6a1b9a,#9c27b0);color:#fff;border-radius:14px 14px 0 0;margin:-1.4rem -1.4rem 1.2rem;padding:1rem 1.4rem;">
          <h2 class="h5 mb-0"><i class="bi bi-hospital me-2"></i>System Information</h2>
        </div>
        <?php $info=[['System Name','CovidVax Admin Panel'],['Version','v2.4.1'],['Database','MySQL 8.0'],['Environment','Production'],['PHP Version','8.2.0'],['Last Backup','13 Jun 2026, 02:00 AM'],['Total Records','84,260 patients'],['Uptime','99.97%']];
        foreach($info as $inf): ?>
        <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--admin-border);font-size:.87rem;">
          <span style="color:var(--admin-muted);font-weight:600;"><?=$inf[0]?></span>
          <strong style="color:var(--admin-text);"><?=$inf[1]?></strong>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="panel">
        <h5 class="h6 mb-3" style="font-weight:800;color:var(--pink);">Program Settings</h5>
        <form>
          <div class="mb-3"><label class="form-label">Program Name</label><input type="text" class="form-control" value="Pakistan COVID-19 Vaccination Program"></div>
          <div class="mb-3"><label class="form-label">Target Population</label><input type="number" class="form-control" value="220000000"></div>
          <div class="mb-3"><label class="form-label">Current Phase</label><select class="form-select"><option>Phase 1</option><option>Phase 2</option><option>Phase 3</option><option selected>Phase 4</option></select></div>
          <div class="mb-3"><label class="form-label">Admin Contact Email</label><input type="email" class="form-control" value="admin@covidvax.pk"></div>
          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-circle me-1"></i>Save Settings</button>
        </form>
      </div>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
