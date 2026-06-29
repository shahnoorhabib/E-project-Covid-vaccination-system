<?php
// sidebar.php — include inside every page
$cur = basename($_SERVER['PHP_SELF']);

$navItems = [
  ['index.php',          'bi-speedometer2',        'Dashboard',           'Overview'],
  ['vaccinations.php',   'bi-shield-plus',          'Vaccinations',        'Vaccination Records'],
  ['vaccines.php',       'bi-capsule',              'Vaccines & Stock',    'Inventory'],
  ['patients.php',       'bi-people',               'Patients',            'Patient Management'],
  ['add-patient.php',    'bi-person-plus',          'Add Patient',         'Register Patient'],
  ['appointments.php',   'bi-calendar-check',       'Appointments',        'Scheduling'],
  ['centers.php',        'bi-hospital',             'Vax Centers',         'Centers'],
  ['doctors.php',        'bi-person-badge',         'Doctors',             'Medical Staff'],
  ['reports.php',        'bi-bar-chart-line',       'Reports',             'Analytics'],
  ['certificates.php',   'bi-patch-check',          'Certificates',        'Vax Certificates'],
  ['tables.php',         'bi-table',                'Data Tables',         'Tables'],
  ['forms.php',          'bi-ui-checks-grid',       'Forms',               'Forms'],
  ['settings.php',       'bi-gear',                 'Settings',            'Settings'],
  ['users.php',          'bi-people-fill',          'Staff Users',         'Users'],
  ['user-details.php',   'bi-person-lines-fill',    'User Details',        'User'],
];
?>

<div class="sidebar-backdrop" data-sidebar-close></div>

<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
  <!-- Top gradient bar via CSS ::before -->

  <div class="sidebar-header">

    <span class="brand-copy">
        <span class="brand-title">Covid Vaccination</span>
        <span class="brand-subtitle">Vaccination Admin</span>
    </span>
</a>
  </div>

  <nav class="sidebar-nav" aria-label="Sidebar navigation">

    <span class="sidebar-section-label">Main</span>

    <?php foreach ($navItems as $i => $item): ?>
      <?php if ($i === 5): ?><span class="sidebar-section-label">Management</span><?php endif; ?>
      <?php if ($i === 9): ?><span class="sidebar-section-label">Tools</span><?php endif; ?>
      <a class="nav-link <?= $cur === $item[0] ? 'active' : '' ?>" href="<?= $item[0] ?>" <?= $cur === $item[0] ? 'aria-current="page"' : '' ?>>
        <span class="nav-icon"><i class="bi <?= $item[1] ?>" aria-hidden="true"></i></span>
        <span class="nav-text"><?= $item[2] ?></span>
      </a>
    <?php endforeach; ?>

    <span class="sidebar-section-label">Account</span>
    <a class="nav-link <?= $cur==='profile.php'?'active':'' ?>" href="profile.php">
      <span class="nav-icon"><i class="bi bi-person-circle" aria-hidden="true"></i></span>
      <span class="nav-text">Profile</span>
    </a>
    <a class="nav-link <?= $cur==='alerts.php'?'active':'' ?>" href="alerts.php">
      <span class="nav-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
      <span class="nav-text">Notifications</span>
    </a>
    <a class="nav-link" href="login.php">
      <span class="nav-icon"><i class="bi bi-box-arrow-right" aria-hidden="true"></i></span>
      <span class="nav-text">Sign Out</span>
    </a>
  </nav>

  <div class="sidebar-user">
    <img class="avatar-img avatar-md sidebar-user-avatar" src="../assets/images/avatar/avatar.jpg" alt="Dr. Aisha Khan">
    <strong>Dr. Aisha Khan</strong>
    <small>Vaccination Officer</small>
  </div>

  <div class="sidebar-footer">
    <span class="status-dot"></span>
    <span class="sidebar-footer-text">System Online • <?= date('d M Y') ?></span>
  </div>
</aside>
<?php /* users / user-details quick links already in nav via 'users.php' */ ?>
