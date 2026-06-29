<?php $pageTitle = '404 — Page Not Found'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>404 | CovidVax Admin</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700;800&family=Playfair+Display:wght@700&display=swap">
</head>
<body class="auth-body">
<div class="error-page">
  <div class="error-card">
    <div style="font-size:4rem;margin-bottom:8px;">💉</div>
    <div class="error-code">404</div>
    <h1 class="h3 fw-800 mt-2 mb-2">Page Not Found</h1>
    <p class="text-muted mb-4" style="max-width:360px;margin-inline:auto;">The page you're looking for doesn't exist or has been moved. Please navigate back to the dashboard.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="index.php" class="btn btn-primary px-4 py-2"><i class="bi bi-house me-2"></i>Dashboard</a>
      <a href="patients.php" class="btn btn-info px-4 py-2"><i class="bi bi-people me-2"></i>Patients</a>
      <a onclick="history.back();return false;" href="#" class="btn btn-outline-secondary px-4 py-2"><i class="bi bi-arrow-left me-2"></i>Go Back</a>
    </div>
    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
      <?php foreach([['vaccinations.php','💉','Vaccinations'],['vaccines.php','💊','Vaccines'],['appointments.php','📅','Appointments'],['certificates.php','🏅','Certificates'],['reports.php','📊','Reports']] as $l): ?>
      <a href="<?=$l[0]?>" style="color:var(--admin-muted);font-size:.83rem;text-decoration:none;" onmouseover="this.style.color='var(--pink)'" onmouseout="this.style.color='var(--admin-muted)'"><?=$l[1]?> <?=$l[2]?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body></html>
