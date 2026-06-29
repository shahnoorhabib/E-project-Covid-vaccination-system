<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

$message   = "";
$msg_type  = "danger";
$form_data = [];

if (isset($_POST['register'])) {

    // Sanitize inputs
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $password = $_POST['password']           ?? '';
    $confirm  = $_POST['confirm_password']   ?? '';

    // Keep form values for repopulation
    $form_data = compact('fullname','email','phone');

    // ── Validation ──────────────────────────────────────────────
    if (empty($fullname) || empty($email) || empty($phone) || empty($password) || empty($confirm)) {
        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";

    } elseif (!preg_match('/^[0-9]{10,15}$/', preg_replace('/\s+/', '', $phone))) {
        $message = "Phone number must be 10–15 digits (numbers only).";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long.";

    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";

    } else {
        // ── Check duplicate email ────────────────────────────────
        // BUG FIX: use mysqli_prepare (procedural) to match db.php's
        // mysqli_connect() — mixing OOP ($conn->prepare()) on a
        // procedural connection object fails silently.
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $message = "An account with that email already exists.";
        } else {
            // ── Create patient record ────────────────────────────
            $hashPassword = password_hash($password, PASSWORD_DEFAULT);

            $nameParts = explode(' ', $fullname, 2);
            $firstName = $nameParts[0];
            $lastName  = $nameParts[1] ?? '';

            // BUG FIX: old code generated '00000-0000000-XY' (2 digits)
            // which violated the CNIC format and caused duplicate key
            // errors on repeated registrations. Now uses a timestamp +
            // random suffix that stays unique and within the column size.
            $tempCnic = 'TEMP-' . time() . '-' . random_int(1000, 9999);

            $pstmt = mysqli_prepare($conn,
                "INSERT INTO patients (first_name, last_name, cnic, dob, phone, email)
                 VALUES (?, ?, ?, '2000-01-01', ?, ?)");
            mysqli_stmt_bind_param($pstmt, 'sssss',
                $firstName, $lastName, $tempCnic, $phone, $email);
            mysqli_stmt_execute($pstmt);
            $patientId = mysqli_insert_id($conn);

            // ── Create user account ──────────────────────────────
            $ustmt = mysqli_prepare($conn,
                "INSERT INTO users (fullname, email, phone, password, role, patient_id)
                 VALUES (?, ?, ?, ?, 'patient', ?)");
            mysqli_stmt_bind_param($ustmt, 'ssssi',
                $fullname, $email, $phone, $hashPassword, $patientId);

            if (mysqli_stmt_execute($ustmt)) {
                $message   = "Account created! You can now sign in.";
                $msg_type  = "success";
                $form_data = [];          // clear form on success
            } else {
                $message = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Account — VaxSystem</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --pink:        #e91e8c;
      --pink-light:  #fce4f3;
      --pink-mid:    #f48fb1;
      --blue:        #1565c0;
      --blue-light:  #e3f0ff;
      --blue-mid:    #42a5f5;
      --white:       #ffffff;
      --text:        #1a1a2e;
      --muted:       #6c757d;
      --border:      #e8e8f0;
    }

    * { box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 16px;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 80% 10%, rgba(21,101,192,.18) 0%, transparent 60%),
        radial-gradient(ellipse 70% 70% at 10% 90%, rgba(233,30,140,.15) 0%, transparent 60%),
        linear-gradient(135deg, #e3f0ff 0%, #fce4f3 100%);
      z-index: 0;
    }

    .blob {
      position: fixed; border-radius: 50%;
      filter: blur(65px); opacity: .3;
      animation: float 9s ease-in-out infinite; z-index: 0;
    }
    .blob-1 { width:280px;height:280px;background:var(--blue-mid);top:-60px;right:-60px;animation-delay:0s; }
    .blob-2 { width:220px;height:220px;background:var(--pink);bottom:-50px;left:-50px;animation-delay:4s; }
    .blob-3 { width:160px;height:160px;background:var(--pink-mid);top:40%;right:5%;animation-delay:6s; }

    @keyframes float {
      0%,100% { transform: translateY(0) scale(1); }
      50%      { transform: translateY(-25px) scale(1.06); }
    }

    .auth-wrapper {
      position: relative; z-index: 1;
      width: 100%; max-width: 520px;
    }

    /* Brand */
    .brand {
      display: flex; align-items: center; gap: 14px;
      justify-content: center; margin-bottom: 24px; text-decoration: none;
    }
    .brand-icon {
      width:54px;height:54px;border-radius:16px;
      background:linear-gradient(135deg,var(--blue),var(--pink));
      display:grid;place-items:center;font-size:1.6rem;
      box-shadow:0 8px 24px rgba(21,101,192,.4);flex-shrink:0;
    }
    .brand-name { font-size:1.5rem;font-weight:800;color:var(--text);line-height:1.1; }
    .brand-sub  { font-size:.75rem;font-weight:600;color:var(--blue);letter-spacing:.5px; }

    /* Card */
    .auth-card {
      background: rgba(255,255,255,.93);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 24px;
      box-shadow: 0 20px 60px rgba(21,101,192,.13), 0 2px 0 rgba(21,101,192,.06) inset;
      border: 1px solid rgba(21,101,192,.1);
      overflow: hidden;
    }

    /* Card banner */
    .card-banner {
      background: linear-gradient(135deg, var(--blue) 0%, #0d47a1 45%, var(--pink) 100%);
      padding: 26px 32px 22px;
      position: relative; overflow: hidden;
    }
    .card-banner::before {
      content:'';position:absolute;inset:0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .card-banner h2 { color:#fff;font-weight:800;font-size:1.3rem;margin:0 0 4px; }
    .card-banner p  { color:rgba(255,255,255,.82);font-size:.82rem;margin:0; }
    .banner-icons   { position:absolute;right:28px;top:50%;transform:translateY(-50%);font-size:2.4rem;opacity:.22;letter-spacing:4px; }

    .card-body-inner { padding: 28px 32px 32px; }

    /* Steps progress bar */
    .step-bar {
      display: flex; gap: 8px; margin-bottom: 24px;
    }
    .step-bar span {
      flex: 1; height: 4px; border-radius: 99px;
      background: var(--border); transition: background .3s;
    }
    .step-bar span.active { background: linear-gradient(90deg, var(--blue), var(--pink)); }

    /* Alert */
    .auth-alert {
      border-radius: 12px; padding: 12px 16px;
      font-size: .84rem; font-weight: 500;
      display: flex; align-items: flex-start; gap: 10px;
      margin-bottom: 18px; border: none;
    }
    .auth-alert.error   { background: #ffeaea; color: #c62828; }
    .auth-alert.success { background: #e6f9f0; color: #1a7a4a; }
    .auth-alert i { font-size: 1.1rem; flex-shrink: 0; margin-top: 1px; }

    /* Labels */
    .form-label {
      font-size: .81rem; font-weight: 600; color: var(--text); margin-bottom: 5px;
    }

    /* Inputs */
    .input-group-text {
      background: var(--blue-light); border-color: var(--border);
      border-right: none; color: var(--blue); font-size: .95rem;
    }
    .form-control, .form-select {
      border-color: var(--border); border-left: none;
      font-size: .88rem; padding: 10px 14px; transition: all .2s;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(21,101,192,.12);
    }
    .input-group:focus-within .input-group-text { border-color: var(--blue); }

    /* Password strength bar */
    .pwd-strength {
      height: 3px; border-radius: 99px;
      background: var(--border); margin-top: 6px;
      overflow: hidden;
    }
    .pwd-strength-fill {
      height: 100%; width: 0;
      border-radius: 99px; transition: all .3s;
    }
    .pwd-label { font-size: .72rem; color: var(--muted); margin-top: 3px; }

    /* Submit button */
    .btn-register {
      background: linear-gradient(135deg, var(--blue), #1976d2);
      border: none; color: #fff; font-weight: 700; font-size: .95rem;
      padding: 13px; border-radius: 12px; width: 100%; letter-spacing: .3px;
      box-shadow: 0 6px 20px rgba(21,101,192,.35); transition: all .25s;
    }
    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(21,101,192,.45);
      background: linear-gradient(135deg, #1565c0, #0d47a1); color: #fff;
    }
    .btn-register:active { transform: translateY(0); }

    /* Section divider */
    .section-title {
      font-size: .72rem; font-weight: 700; color: var(--muted);
      text-transform: uppercase; letter-spacing: 1px;
      display: flex; align-items: center; gap: 8px;
      margin: 20px 0 14px;
    }
    .section-title::before, .section-title::after {
      content:''; flex:1; height:1px; background: var(--border);
    }

    /* Footer */
    .auth-footer-text {
      text-align: center; margin-top: 20px;
      font-size: .83rem; color: var(--muted);
    }
    .auth-footer-text a { color: var(--pink); font-weight: 600; text-decoration: none; }
    .auth-footer-text a:hover { text-decoration: underline; }

    .copyright { text-align:center;margin-top:14px;font-size:.73rem;color:var(--muted);opacity:.7; }

    /* Helper text */
    .field-hint { font-size: .73rem; color: var(--muted); margin-top: 3px; }

    /* Checkbox */
    .form-check-input:checked { background-color: var(--blue); border-color: var(--blue); }
  </style>
</head>
<body>

  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>

  <div class="auth-wrapper">

   
    <!-- Card -->
    <div class="auth-card">

      <div class="card-banner">
        <h2>Join covid vaccination system </h2>
      </div>

      <div class="card-body-inner">

        <!-- Progress steps -->
        <div class="step-bar">
          <span class="active"></span>
          <span class="active"></span>
          <span class="<?= !empty($message) && $msg_type === 'success' ? 'active' : '' ?>"></span>
        </div>

        <?php if ($message): ?>
        <div class="auth-alert <?= $msg_type === 'danger' ? 'error' : 'success' ?>">
          <i class="bi bi-<?= $msg_type === 'danger' ? 'exclamation-circle-fill' : 'check-circle-fill' ?>"></i>
          <span><?= htmlspecialchars($message) ?></span>
        </div>
        <?php if ($msg_type === 'success'): ?>
          <div class="text-center mt-2 mb-2">
            <a href="login.php" class="btn-register" style="display:inline-block;width:auto;padding:12px 32px;text-decoration:none;">
              <i class="bi bi-box-arrow-in-right me-2"></i>Sign In Now
            </a>
          </div>
        <?php endif; ?>
        <?php endif; ?>

        <?php if ($msg_type !== 'success'): ?>
        <form method="POST" id="regForm" novalidate>

          <!-- Personal info -->
          <div class="section-title">Personal Information</div>

          <div class="mb-3">
            <label class="form-label">Full Name *</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" name="fullname" class="form-control"
                     placeholder="e.g. Fatima Zahra"
                     value="<?= htmlspecialchars($form_data['fullname'] ?? '') ?>"
                     autocomplete="name" required>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Email Address *</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                <input type="email" name="email" class="form-control"
                       placeholder="you@email.com"
                       value="<?= htmlspecialchars($form_data['email'] ?? '') ?>"
                       autocomplete="email" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone Number *</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                <input type="tel" name="phone" class="form-control"
                       placeholder="03001234567"
                       value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>"
                       autocomplete="tel" required>
              </div>
              <div class="field-hint">10–15 digits, numbers only</div>
            </div>
          </div>

          <!-- Security -->
          <div class="section-title">Set Password</div>

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label">Password *</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password" id="pwd" class="form-control"
                       placeholder="Min 8 characters"
                       autocomplete="new-password" required minlength="8"
                       oninput="checkPwd(this.value)">
                <button type="button" class="btn btn-outline-secondary" style="border-color:var(--border);"
                        onclick="togglePwd('pwd', this)"><i class="bi bi-eye"></i></button>
              </div>
              <div class="pwd-strength"><div class="pwd-strength-fill" id="pwdBar"></div></div>
              <div class="pwd-label" id="pwdLabel">Enter a password</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm Password *</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                <input type="password" name="confirm_password" id="cpwd" class="form-control"
                       placeholder="Repeat password"
                       autocomplete="new-password" required>
                <button type="button" class="btn btn-outline-secondary" style="border-color:var(--border);"
                        onclick="togglePwd('cpwd', this)"><i class="bi bi-eye"></i></button>
              </div>
            </div>
          </div>

          <!-- Terms -->
          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="terms" required>
            <label class="form-check-label" for="terms" style="font-size:.82rem;">
              I agree to the <a href="#" style="color:var(--blue);">Terms of Service</a>
              and <a href="#" style="color:var(--pink);">Privacy Policy</a>
            </label>
          </div>

          <button type="submit" name="register" class="btn-register">
            <i class="bi bi-person-plus-fill me-2"></i>Create My Account
          </button>

        </form>
        <?php endif; ?>

      </div>
    </div>

    <div class="auth-footer-text">
      Already have an account? <a href="login.php">← Sign In</a>
    </div>
    <div class="copyright">© <?= date('Y') ?> VaxSystem · Pakistan COVID-19 Vaccination Programme</div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function togglePwd(id, btn) {
      var f = document.getElementById(id);
      f.type = f.type === 'password' ? 'text' : 'password';
      btn.querySelector('i').className = f.type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
    }

    function checkPwd(val) {
      var bar = document.getElementById('pwdBar');
      var lbl = document.getElementById('pwdLabel');
      var score = 0;
      if (val.length >= 8)  score++;
      if (/[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;

      var colors  = ['#e53935','#fb8c00','#fdd835','#43a047'];
      var labels  = ['Too short','Weak','Fair','Strong'];
      var widths  = ['25%','50%','75%','100%'];

      if (val.length === 0) {
        bar.style.width = '0'; lbl.textContent = 'Enter a password';
      } else {
        var i = Math.min(score - 1, 3);
        bar.style.width = widths[i];
        bar.style.background = colors[i];
        lbl.textContent = labels[i];
        lbl.style.color = colors[i];
      }
    }

    // Prevent submit if terms unchecked
    document.getElementById('regForm') && document.getElementById('regForm').addEventListener('submit', function(e) {
      if (!document.getElementById('terms').checked) {
        e.preventDefault();
        alert('Please agree to the Terms of Service to continue.');
      }
    });
  </script>
</body>
</html>
