<?php $pageTitle = 'Sign In'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign In | CovidVax Admin</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap">
</head>
<body class="auth-body">
<div class="auth-page">
  <div style="width:min(100%,460px);">
    <!-- Brand -->
    
    <div class="auth-card">
      <!-- Visual banner -->
      <div class="auth-visual mb-4">
       <span>
        <small style="color:var(--pink);font-size:.78rem;font-weight:600;">COVID-19 Vaccination Panel</small>
      </span>
      </div>

      <h1 class="h4 fw-800 mb-1">Welcome Back</h1>
      <p class="text-muted mb-4" style="font-size:.88rem;">Sign in to access the vaccination management panel.</p>

      <form class="needs-validation" novalidate>
        <div class="mb-3">
          <label class="form-label" for="email">Email Address</label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--pink-light);border-color:var(--admin-border);"><i class="bi bi-envelope" style="color:var(--pink);"></i></span>
            <input id="email" type="email" class="form-control" placeholder="your@email.com" value="admin@covidvax.pk" required>
            <div class="invalid-feedback">Please enter a valid email.</div>
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label mb-0" for="password">Password</label>
            <a href="#" style="font-size:.82rem;color:var(--pink);">Forgot password?</a>
          </div>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--pink-light);border-color:var(--admin-border);"><i class="bi bi-lock" style="color:var(--pink);"></i></span>
            <input id="password" type="password" class="form-control" placeholder="Enter your password" value="admin123" required minlength="6">
            <button class="btn btn-outline-secondary" type="button" onclick="var i=document.getElementById('password');i.type=i.type==='password'?'text':'password';" style="border-color:var(--admin-border);"><i class="bi bi-eye"></i></button>
            <div class="invalid-feedback">Password required (min 6 chars).</div>
          </div>
        </div>
        <div class="mb-4 d-flex justify-content-between align-items-center">
          <div class="form-check"><input class="form-check-input" type="checkbox" id="remember" checked><label class="form-check-label" for="remember" style="font-size:.87rem;">Remember me</label></div>
        </div>
        <a href="index.php" class="btn btn-primary w-100 py-2" style="font-size:1rem;">
          <i class="bi bi-box-arrow-in-right me-2"></i>Sign In to Dashboard
        </a>
      </form>

      <div class="auth-footer">
       
      </div>
    </div>

    <p class="text-center mt-4" style="font-size:.82rem;color:var(--admin-muted);">
      © <?=date('Y')?> CovidVax Admin · Pakistan COVID-19 Vaccination Programme
    </p>
  </div>
</div>
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.needs-validation').forEach(f=>{f.addEventListener('submit',function(e){if(!f.checkValidity()){e.preventDefault();e.stopPropagation();}f.classList.add('was-validated');});});
</script>
</body>
</html>
