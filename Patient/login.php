<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: header.php");
    exit();
}

include 'db.php';

$message     = "";
$msg_type    = "danger";
$email_value = "";

if (isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email_value = htmlspecialchars($email);

    if (empty($email) || empty($password)) {
        $message = "Please fill in both email and password.";
    } else {
        // BUG FIX: use mysqli_prepare (procedural) matching db.php's
        // mysqli_connect() — NOT $conn->prepare() (OOP) which fails.
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? AND active = 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email']    = $user['email'];
                $_SESSION['role']     = $user['role'];

                if ($user['role'] === 'patient') {
                    $_SESSION['patient_id'] = $user['patient_id'];
                }
                if (in_array($user['role'], ['hospital','doctor','nurse','receptionist'], true)) {
                    $_SESSION['hospital_id'] = $user['hospital_id'];
                }

                switch ($user['role']) {
                    case 'admin':
                        header("Location: covid_admin/html/index.php");
                        break;
                    case 'hospital':
                    case 'doctor':
                    case 'nurse':
                    case 'receptionist':
                        header("Location: hospital_panel/index.php");
                        break;
                    default:
                        header("Location: Patient/index.php");
                }
                exit();
            } else {
                $message = "Incorrect password. Please try again.";
            }
        } else {
            $message = "No account found with that email address.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In — VaxSystem</title>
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
      --shadow:      0 20px 60px rgba(233,30,140,.12);
    }

    * { box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      margin: 0;
      background: #f7f0fa;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
    }

    /* ── Animated gradient background ── */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% 20%, rgba(233,30,140,.18) 0%, transparent 60%),
        radial-gradient(ellipse 70% 70% at 80% 80%, rgba(21,101,192,.15) 0%, transparent 60%),
        linear-gradient(135deg, #fce4f3 0%, #e3f0ff 100%);
      z-index: 0;
    }

    /* ── Floating blobs ── */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(60px);
      opacity: .35;
      animation: float 8s ease-in-out infinite;
      z-index: 0;
    }
    .blob-1 { width:300px;height:300px;background:var(--pink);top:-80px;left:-80px;animation-delay:0s; }
    .blob-2 { width:250px;height:250px;background:var(--blue-mid);bottom:-60px;right:-60px;animation-delay:3s; }
    .blob-3 { width:180px;height:180px;background:var(--pink-mid);bottom:20%;left:5%;animation-delay:5s; }

    @keyframes float {
      0%,100% { transform: translateY(0) scale(1); }
      50%      { transform: translateY(-30px) scale(1.07); }
    }

    /* ── Wrapper ── */
    .auth-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 480px;
      padding: 20px;
    }

    /* ── Brand / Logo ── */
    .brand {
      display: flex;
      align-items: center;
      gap: 14px;
      justify-content: center;
      margin-bottom: 28px;
      text-decoration: none;
    }
    .brand-icon {
      width: 54px; height: 54px;
      border-radius: 16px;
      background: linear-gradient(135deg, var(--pink), var(--blue));
      display: grid;
      place-items: center;
      font-size: 1.6rem;
      box-shadow: 0 8px 24px rgba(233,30,140,.4);
      flex-shrink: 0;
    }
    .brand-name {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--text);
      line-height: 1.1;
    }
    .brand-sub {
      font-size: .75rem;
      font-weight: 600;
      color: var(--pink);
      letter-spacing: .5px;
    }

    /* ── Card ── */
    .auth-card {
      background: rgba(255,255,255,.92);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 24px;
      box-shadow: var(--shadow), 0 2px 0 rgba(233,30,140,.08) inset;
      border: 1px solid rgba(233,30,140,.1);
      overflow: hidden;
    }

    /* ── Card top gradient banner ── */
    .card-banner {
      background: linear-gradient(135deg, var(--pink) 0%, #c2185b 40%, var(--blue) 100%);
      padding: 28px 32px 24px;
      position: relative;
      overflow: hidden;
    }
    .card-banner::before {
      content: '';
      position: absolute;
      inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.07'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .card-banner h2 {
      color: #fff;
      font-weight: 800;
      font-size: 1.35rem;
      margin: 0 0 4px;
    }
    .card-banner p {
      color: rgba(255,255,255,.82);
      font-size: .83rem;
      margin: 0;
    }
    .banner-icons {
      position: absolute;
      right: 28px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 2.6rem;
      opacity: .25;
      letter-spacing: 6px;
    }

    /* ── Card body ── */
    .card-body-inner {
      padding: 32px;
    }

    /* ── Alert ── */
    .auth-alert {
      border-radius: 12px;
      padding: 12px 16px;
      font-size: .85rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
      border: none;
    }
    .auth-alert.error   { background: #ffeaea; color: #c62828; }
    .auth-alert.success { background: #e6f9f0; color: #1a7a4a; }

    /* ── Form labels ── */
    .form-label {
      font-size: .82rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 6px;
    }

    /* ── Inputs ── */
    .input-group-text {
      background: var(--pink-light);
      border-color: var(--border);
      border-right: none;
      color: var(--pink);
      font-size: 1rem;
    }
    .form-control {
      border-color: var(--border);
      border-left: none;
      font-size: .9rem;
      padding: 10px 14px;
      transition: all .2s;
    }
    .form-control:focus {
      border-color: var(--pink);
      box-shadow: 0 0 0 3px rgba(233,30,140,.12);
    }
    .input-group:focus-within .input-group-text {
      border-color: var(--pink);
    }
    .input-group .btn-outline-secondary {
      border-color: var(--border);
      border-left: none;
      color: var(--muted);
    }
    .input-group .btn-outline-secondary:hover { color: var(--pink); background: var(--pink-light); }

    /* ── Submit button ── */
    .btn-login {
      background: linear-gradient(135deg, var(--pink), #c2185b);
      border: none;
      color: #fff;
      font-weight: 700;
      font-size: .95rem;
      padding: 13px;
      border-radius: 12px;
      width: 100%;
      letter-spacing: .3px;
      box-shadow: 0 6px 20px rgba(233,30,140,.35);
      transition: all .25s;
    }
.btn-outline-primary{
    border:2px solid var(--pink);
    color:var(--pink);
    font-weight:600;
    transition:.3s;
}

.btn-outline-primary:hover{
    background:linear-gradient(135deg,var(--pink),#c2185b);
    border-color:var(--pink);
    color:#fff;
}

.auth-footer-text{
    text-align:center;
    margin-top:22px;
    font-size:.85rem;
    color:var(--muted);
}

    .auth-footer-text {
      text-align: center;
      margin-top: 22px;
      font-size: .83rem;
      color: var(--muted);
    }

    .auth-footer-text a:hover { text-decoration: underline; }

    .copyright {
      text-align: center;
      margin-top: 20px;
      font-size: .75rem;
      color: var(--muted);
      opacity: .7;
    }
.logo{
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin: 0 auto 25px;
}

.logo img{
    width: 140px;      /* Adjust size as needed */
    height:130px;
    display: block;
}
  </style>
</head>
<body>

  <!-- Animated blobs -->
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>

  <div class="auth-wrapper">



    <!-- Card -->
    <div class="auth-card">

     

      <!-- Body -->
      <div class="card-body-inner">

        <?php if ($message): ?>
        <div class="auth-alert <?= $msg_type === 'danger' ? 'error' : 'success' ?>">
          <i class="bi bi-<?= $msg_type === 'danger' ? 'exclamation-circle' : 'check-circle' ?>" style="font-size:1.1rem;flex-shrink:0;"></i>
          <?= htmlspecialchars($message) ?>
        </div>
        <?php endif; ?>
          <div>
    <a href="index.php" class="logo">
    <img src="../Assets/Images/logo.png" alt="Logo">
</a>
        <form method="POST" novalidate>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" name="email" class="form-control"
                     placeholder="your@email.com"
                     value="<?= $email_value ?>"
                     autocomplete="email" required>
            </div>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label mb-0">Password</label>
              <a href="#" style="font-size:.78rem;color:var(--pink);text-decoration:none;">Forgot password?</a>
            </div>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password" id="pwdField" class="form-control"
                     placeholder="Enter your password"
                     autocomplete="current-password" required>
              <button type="button" class="btn btn-outline-secondary"
                      onclick="var f=document.getElementById('pwdField');f.type=f.type==='password'?'text':'password';this.querySelector('i').className=f.type==='text'?'bi bi-eye-slash':'bi bi-eye';">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <!-- Remember me -->
          <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="rememberMe">
              <label class="form-check-label" for="rememberMe" style="font-size:.83rem;">Remember me</label>
            </div>
          </div>

          <button type="submit" name="login" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
          </button>

        </form>

        <div class="text-center mt-4">
    <p class="text-muted mb-2">
        Don't have an account?
    </p>

    <a href="../signup.php" class="btn btn-outline-primary rounded-pill px-4 py-2">
        <i class="bi bi-person-plus-fill me-2"></i>
        Register Now
    </a>
</div>

        <div class="auth-footer-text">
    Secure COVID-19 Vaccination Management System
</div>

    <div class="copyright">© <?= date('Y') ?> VaxSystem · All rights reserved</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>