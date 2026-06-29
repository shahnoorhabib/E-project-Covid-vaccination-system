<?php // navbar.php — top navigation bar ?>
<nav class="navbar admin-navbar navbar-expand bg-white" aria-label="Top navigation">
  <div class="container-fluid px-3 px-lg-4">

    <button class="sidebar-toggle" type="button" data-sidebar-toggle
            aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
      <span></span><span></span><span></span>
    </button>

    <form class="d-none d-md-flex ms-3 flex-grow-1" role="search">
      <input class="form-control search-input" type="search"
             placeholder="Search patients, vaccines, appointments..." aria-label="Search">
    </form>

    <div class="navbar-actions ms-auto">

      <!-- COVID Alert -->
      <span class="badge text-bg-pink d-none d-lg-inline-flex align-items-center gap-1 me-2" style="font-size:.72rem;padding:.45rem .85rem;border-radius:20px;">
        💉 <?= date('d M Y') ?> — Vaccination Drive Active
      </span>

      <!-- Notifications -->
      <div class="dropdown">
        <button class="icon-button" type="button" data-bs-toggle="dropdown"
                aria-expanded="false" aria-label="Notifications">
          <span class="notification-dot"></span>
          <i class="bi bi-bell" aria-hidden="true"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end notification-menu p-0" style="border-radius:14px;overflow:hidden;">
          <div class="px-3 py-2" style="background:linear-gradient(135deg,var(--pink),var(--blue));color:#fff;">
            <span class="fw-bold" style="font-size:.9rem;">🔔 Notifications</span>
            <span class="badge bg-light text-dark ms-2" style="font-size:.7rem;">5 new</span>
          </div>
          <div style="max-height:260px;overflow-y:auto;">
            <a class="dropdown-item py-2" href="vaccinations.php">
              <div class="d-flex align-items-center gap-2">
                <span style="width:32px;height:32px;background:var(--pink-light);border-radius:8px;display:grid;place-items:center;color:var(--pink);flex-shrink:0;font-size:.9rem;">💉</span>
                <div><span class="notification-title d-block">124 vaccinations today</span><span class="notification-time">2 minutes ago</span></div>
              </div>
            </a>
            <a class="dropdown-item py-2" href="appointments.php">
              <div class="d-flex align-items-center gap-2">
                <span style="width:32px;height:32px;background:var(--blue-light);border-radius:8px;display:grid;place-items:center;color:var(--blue);flex-shrink:0;font-size:.9rem;">📅</span>
                <div><span class="notification-title d-block">48 appointments tomorrow</span><span class="notification-time">15 minutes ago</span></div>
              </div>
            </a>
            <a class="dropdown-item py-2" href="vaccines.php">
              <div class="d-flex align-items-center gap-2">
                <span style="width:32px;height:32px;background:#fff3e0;border-radius:8px;display:grid;place-items:center;color:#e65100;flex-shrink:0;font-size:.9rem;">⚠️</span>
                <div><span class="notification-title d-block">AstraZeneca stock low</span><span class="notification-time">1 hour ago</span></div>
              </div>
            </a>
            <a class="dropdown-item py-2" href="certificates.php">
              <div class="d-flex align-items-center gap-2">
                <span style="width:32px;height:32px;background:#e6f9f0;border-radius:8px;display:grid;place-items:center;color:#1a7a4a;flex-shrink:0;font-size:.9rem;">✅</span>
                <div><span class="notification-title d-block">Certificates auto-issued</span><span class="notification-time">2 hours ago</span></div>
              </div>
            </a>
            <a class="dropdown-item py-2" href="patients.php">
              <div class="d-flex align-items-center gap-2">
                <span style="width:32px;height:32px;background:var(--pink-light);border-radius:8px;display:grid;place-items:center;color:var(--pink);flex-shrink:0;font-size:.9rem;">👤</span>
                <div><span class="notification-title d-block">32 new patients registered</span><span class="notification-time">3 hours ago</span></div>
              </div>
            </a>
          </div>
          <div class="text-center p-2" style="border-top:1px solid var(--admin-border);">
            <a href="alerts.php" style="color:var(--pink);font-size:.82rem;font-weight:600;">View all notifications →</a>
          </div>
        </div>
      </div>

      <!-- Profile -->
      <div class="dropdown">
        <button class="profile-button dropdown-toggle" type="button"
                data-bs-toggle="dropdown" aria-expanded="false">
          <img class="avatar-img avatar-sm" src="../assets/images/avatar/avatar.jpg" alt="Dr. Aisha Khan">
          <span class="profile-name d-none d-sm-inline">Dr. Aisha Khan</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" style="border-radius:12px;min-width:200px;">
          <li>
            <div class="px-3 py-2 text-center border-bottom">
              <img class="avatar-img rounded-circle mb-1" src="../assets/images/avatar/avatar.jpg" style="width:48px;height:48px;" alt="">
              <div class="fw-bold" style="font-size:.88rem;">Dr. Aisha Khan</div>
              <div style="color:var(--pink);font-size:.75rem;font-weight:600;">Vaccination Officer</div>
            </div>
          </li>
          <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-circle me-2 text-pink"></i>My Profile</a></li>
          <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2 text-pink"></i>Settings</a></li>
          <li><a class="dropdown-item" href="certificates.php"><i class="bi bi-patch-check me-2 text-pink"></i>Certificates</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="login.php"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<style>.text-pink{color:var(--pink)!important;}</style>
