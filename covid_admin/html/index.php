<?php $pageTitle = 'Dashboard'; include 'header.php'; ?>

<div class="admin-shell">
  <?php include 'sidebar.php'; ?>

  <div class="admin-main">
    <?php include 'navbar.php'; ?>

    <main class="dashboard-content">
      <div class="container-fluid px-3 px-lg-4 py-4">

        <!-- PAGE HEADING -->
        <div class="page-heading">
          <div class="page-heading-copy">
            <span class="page-icon" style="background:linear-gradient(135deg,var(--pink-light),var(--blue-light));">💉</span>
            <div>
              <p class="eyebrow mb-1">Overview</p>
              <h1 class="h3 mb-1">Vaccination Dashboard</h1>
              <p class="text-muted mb-0">Real-time COVID-19 vaccination statistics and activity monitoring.</p>
            </div>
          </div>
          <div class="heading-actions">
            <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-download" aria-hidden="true"></i> Export Report</a>
            <a class="btn btn-primary btn-sm" href="add-patient.php"><i class="bi bi-person-plus" aria-hidden="true"></i> Register Patient</a>
          </div>
        </div>

        <!-- COVID ALERT BANNER -->
        <div class="covid-alert-banner">
          <span style="font-size:1.8rem;">🦠</span>
          <div class="flex-grow-1">
            <strong style="font-size:.95rem;">COVID-19 National Vaccination Drive — Phase 4 Active</strong>
            <p>Pfizer, Moderna & Sinopharm vaccines available at all registered centers. Booster dose registration now open.</p>
          </div>
          <a href="vaccinations.php" class="btn btn-light btn-sm fw-bold" style="color:var(--pink);white-space:nowrap;">View Records →</a>
        </div>

        <!-- METRIC CARDS -->
        <section class="row g-3 mt-1" aria-label="Vaccination metrics">
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-primary">
              <div class="metric-top">
                <span class="metric-label">Total Vaccinated</span>
                <span class="metric-icon">💉</span>
              </div>
              <div class="metric-value">84,260</div>
              <div class="metric-meta">
                <span class="text-success">+1,240</span><span>doses today</span>
              </div>
            </article>
          </div>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-success">
              <div class="metric-top">
                <span class="metric-label">Fully Immunized</span>
                <span class="metric-icon">🛡️</span>
              </div>
              <div class="metric-value">51,084</div>
              <div class="metric-meta">
                <span class="text-success">+8.2%</span><span>this week</span>
              </div>
            </article>
          </div>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-blue">
              <div class="metric-top">
                <span class="metric-label">Appointments</span>
                <span class="metric-icon"><i class="bi bi-calendar-check"></i></span>
              </div>
              <div class="metric-value">1,842</div>
              <div class="metric-meta">
                <span class="text-success">48</span><span>scheduled tomorrow</span>
              </div>
            </article>
          </div>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-warning">
              <div class="metric-top">
                <span class="metric-label">Vaccine Stock</span>
                <span class="metric-icon">📦</span>
              </div>
              <div class="metric-value">32,500</div>
              <div class="metric-meta">
                <span class="text-danger">⚠️ 2 low</span><span>items</span>
              </div>
            </article>
          </div>
        </section>

        <!-- EXTRA METRICS ROW -->
        <section class="row g-3 mt-1">
          <div class="col-6 col-md-3">
            <div class="panel text-center py-3">
              <div style="font-size:1.6rem;">🏥</div>
              <div class="fw-800 mt-1" style="font-size:1.4rem;font-weight:800;color:var(--pink);">12</div>
              <div class="text-muted" style="font-size:.78rem;">Active Centers</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="panel text-center py-3">
              <div style="font-size:1.6rem;">👨‍⚕️</div>
              <div class="fw-800 mt-1" style="font-size:1.4rem;font-weight:800;color:var(--blue);">48</div>
              <div class="text-muted" style="font-size:.78rem;">Doctors On Duty</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="panel text-center py-3">
              <div style="font-size:1.6rem;">📋</div>
              <div class="fw-800 mt-1" style="font-size:1.4rem;font-weight:800;color:var(--pink);">9,814</div>
              <div class="text-muted" style="font-size:.78rem;">Certificates Issued</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="panel text-center py-3">
              <div style="font-size:1.6rem;">🔁</div>
              <div class="fw-800 mt-1" style="font-size:1.4rem;font-weight:800;color:var(--blue);">14,220</div>
              <div class="text-muted" style="font-size:.78rem;">Booster Doses</div>
            </div>
          </div>
        </section>

        <!-- CHART + ACTIVITY -->
        <section class="row g-3 mt-1">
          <div class="col-12 col-xl-8">
            <div class="panel">
              <div class="panel-header">
                <div>
                  <h2 class="h5 mb-1 section-title"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>Monthly Vaccinations</span></h2>
                  <p class="text-muted mb-0">Daily doses administered over the past 12 months.</p>
                </div>
                <a class="btn btn-light btn-sm" href="reports.php">Full Report</a>
              </div>
              <div class="chart-bars" aria-label="Monthly vaccination chart">
                <div class="chart-column bar-38"><span></span><small>Jul</small></div>
                <div class="chart-column bar-52"><span></span><small>Aug</small></div>
                <div class="chart-column bar-45"><span></span><small>Sep</small></div>
                <div class="chart-column bar-68"><span></span><small>Oct</small></div>
                <div class="chart-column bar-74"><span></span><small>Nov</small></div>
                <div class="chart-column bar-88"><span></span><small>Dec</small></div>
                <div class="chart-column bar-42"><span></span><small>Jan</small></div>
                <div class="chart-column bar-58"><span></span><small>Feb</small></div>
                <div class="chart-column bar-72"><span></span><small>Mar</small></div>
                <div class="chart-column bar-66"><span></span><small>Apr</small></div>
                <div class="chart-column bar-83"><span></span><small>May</small></div>
                <div class="chart-column bar-74"><span></span><small>Jun</small></div>
              </div>
            </div>
          </div>
          <div class="col-12 col-xl-4">
            <div class="panel h-100">
              <div class="panel-header">
                <div>
                  <h2 class="h5 mb-1 section-title"><i class="bi bi-activity"></i><span>Today's Activity</span></h2>
                  <p class="text-muted mb-0">Live vaccination center updates.</p>
                </div>
              </div>
              <div class="activity-list">
                <div class="activity-item">
                  <span class="activity-dot" style="background:var(--pink);box-shadow:0 0 0 4px rgba(233,30,140,.12);"></span>
                  <div><p class="mb-1 fw-semibold">Aga Khan Center — 210 doses</p><p class="text-muted small mb-0">Pfizer & Moderna administered this morning.</p></div>
                </div>
                <div class="activity-item">
                  <span class="activity-dot" style="background:var(--blue);box-shadow:0 0 0 4px rgba(21,101,192,.12);"></span>
                  <div><p class="mb-1 fw-semibold">Liaquat Hospital — 180 doses</p><p class="text-muted small mb-0">Sinopharm booster drive underway.</p></div>
                </div>
                <div class="activity-item">
                  <span class="activity-dot bg-warning"></span>
                  <div><p class="mb-1 fw-semibold">Stock Alert — AstraZeneca</p><p class="text-muted small mb-0">Only 320 doses remaining at Indus Center.</p></div>
                </div>
                <div class="activity-item">
                  <span class="activity-dot bg-success"></span>
                  <div><p class="mb-1 fw-semibold">9,814 Certificates Issued</p><p class="text-muted small mb-0">Digital certificates auto-dispatched via SMS.</p></div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- VACCINE BRAND PROGRESS -->
        <section class="row g-3 mt-1">
          <div class="col-12 col-lg-6">
            <div class="panel">
              <div class="panel-header-pink">
                <h2 class="h5 mb-0"><i class="bi bi-capsule me-2"></i>Vaccine Usage by Brand</h2>
              </div>
              <?php
              $vaccines=[
                ['Pfizer-BioNTech','progress-85','85%','24,820 doses','var(--pink)'],
                ['Moderna','progress-72','72%','18,400 doses','var(--blue)'],
                ['Sinopharm','progress-60','60%','14,200 doses','#6a1b9a'],
                ['AstraZeneca','progress-30','30%','6,840 doses','#00695c'],
                ['Johnson & Johnson','progress-42','42%','9,600 doses','#e65100'],
              ];
              foreach($vaccines as $v): ?>
              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <span style="font-size:.85rem;font-weight:600;"><?= $v[0] ?></span>
                  <span style="font-size:.8rem;color:<?= $v[4] ?>;font-weight:700;"><?= $v[3] ?></span>
                </div>
                <div class="progress">
                  <div class="progress-bar <?= $v[1] ?>" style="width:<?= $v[2] ?>;background:linear-gradient(90deg,<?= $v[4] ?>,<?= $v[4] ?>99);" role="progressbar" aria-valuenow="<?= (int)$v[2] ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="col-12 col-lg-6">
            <div class="panel">
              <div class="panel-header-blue">
                <h2 class="h5 mb-0"><i class="bi bi-pie-chart me-2"></i>Vaccination Coverage</h2>
              </div>
              <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap py-2">
                <div class="donut-chart"><span>61%</span></div>
                <div class="legend-list flex-grow-1" style="min-width:170px;">
                  <div><span class="legend-dot" style="background:var(--pink);"></span><span style="font-size:.84rem;">1st Dose Only</span><strong style="color:var(--pink);">38%</strong></div>
                  <div><span class="legend-dot" style="background:var(--blue);"></span><span style="font-size:.84rem;">Fully Vaccinated</span><strong style="color:var(--blue);">24%</strong></div>
                  <div><span class="legend-dot" style="background:#0f766e;"></span><span style="font-size:.84rem;">Boosted</span><strong style="color:#0f766e;">20%</strong></div>
                  <div><span class="legend-dot" style="background:#d97706;"></span><span style="font-size:.84rem;">Unvaccinated</span><strong style="color:#d97706;">18%</strong></div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- RECENT PATIENTS TABLE -->
        <section class="panel mt-3">
          <div class="panel-header">
            <div>
              <h2 class="h5 mb-1 section-title"><i class="bi bi-people"></i><span>Recent Patients</span></h2>
              <p class="text-muted mb-0">Latest vaccination records across all centers.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="patients.php">All Patients</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead>
                <tr>
                  <th>Patient</th><th>CNIC</th><th>Vaccine</th><th>Dose</th><th>Center</th><th>Date</th><th>Status</th><th class="text-end">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $patients=[
                  ['avatar-1.jpg','Fatima Zahra','42101-1234567-8','Pfizer-BioNTech','2nd Dose','Aga Khan, Karachi','12 Jun 2026','Completed'],
                  ['avatar-2.jpg','Kamran Sheikh','35202-9876543-1','Moderna','1st Dose','Shaukat Khanum, Lahore','11 Jun 2026','Completed'],
                  ['avatar-3.jpg','Nadia Hussain','61101-5554433-2','Sinopharm','Booster','Indus Hospital, Karachi','11 Jun 2026','Completed'],
                  ['avatar-4.jpg','Bilal Ahmed','42301-7778899-3','AstraZeneca','1st Dose','Services Hospital, Lahore','10 Jun 2026','Pending 2nd'],
                  ['avatar-5.jpg','Sana Rehman','54400-1112233-4','Johnson & Johnson','Single Dose','Liaquat National, Karachi','10 Jun 2026','Completed'],
                  ['avatar-6.jpg','Tariq Mahmood','35501-3334455-5','Pfizer-BioNTech','1st Dose','Aga Khan, Karachi','09 Jun 2026','Pending 2nd'],
                ];
                $statusStyle=['Completed'=>['pill-available','✅'],'Pending 2nd'=>['pill-pending','⏳']];
                foreach($patients as $p):
                  $s = $statusStyle[$p[7]] ?? ['pill-out','⚠️'];
                ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <img class="avatar-img avatar-sm" src="../assets/images/avatar/<?= $p[0] ?>" alt="<?= $p[1] ?>" style="border-radius:50%;border:2px solid var(--pink-light);">
                      <div><p class="fw-semibold mb-0" style="font-size:.88rem;"><?= $p[1] ?></p><p class="text-muted small mb-0"><?= $p[2] ?></p></div>
                    </div>
                  </td>
                  <td style="font-size:.83rem;"><?= $p[2] ?></td>
                  <td style="font-size:.83rem;font-weight:600;color:var(--pink);"><?= $p[3] ?></td>
                  <td><span class="badge badge-blue"><?= $p[4] ?></span></td>
                  <td style="font-size:.8rem;"><?= $p[5] ?></td>
                  <td style="font-size:.82rem;"><?= $p[6] ?></td>
                  <td><span class="pill-status <?= $s[0] ?>"><?= $s[1] ?> <?= $p[7] ?></span></td>
                  <td class="text-end">
                    <a class="btn btn-light btn-sm me-1" href="vaccinations.php"><i class="bi bi-eye"></i></a>
                    <a class="btn btn-primary btn-sm" href="certificates.php"><i class="bi bi-patch-check"></i></a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

      </div><!-- /.container-fluid -->
    </main>

<?php include 'footer.php'; ?>
