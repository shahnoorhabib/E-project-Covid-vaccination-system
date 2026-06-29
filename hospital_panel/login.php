<?php
require_once 'includes/auth.php';
$pageTitle = 'Hospital Login';

// Already logged in? Go straight to profile.
if (is_hospital_logged_in()) {
    redirect('my_profile.php');
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email))    $errors['email']    = 'Email is required.';
    if (empty($password)) $errors['password'] = 'Password is required.';

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM hospitals WHERE email=? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $h = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$h) {
            $errors['email'] = 'No hospital account found with this email.';
        } elseif (empty($h['password'])) {
            // Account exists but was created before passwords existed (legacy data)
            $errors['password'] = 'This account has no password set yet. Please use "Forgot password" or contact support.';
        } elseif (!password_verify($password, $h['password'])) {
            $errors['password'] = 'Incorrect password.';
        } else {
            $_SESSION['hospital_id']   = $h['id'];
            $_SESSION['hospital_name'] = $h['name'];
            setFlash('success', 'Welcome back, ' . htmlspecialchars($h['name']) . '!');
            redirect('my_profile.php');
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-box-arrow-in-right me-3"></i>Hospital Login</h1>
        <p>Access your hospital's dashboard to manage your profile, staff, and appointments</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Login</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>
    <div class="row justify-content-center">
        <div class="col-lg-5">

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>❌ Please fix:</strong>
                <ul class="mb-0 mt-2"><?php foreach ($errors as $e): ?><li><?=$e?></li><?php endforeach; ?></ul>
            </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header pink d-flex align-items-center gap-2">
                    <i class="bi bi-hospital fs-5"></i>
                    <span style="font-weight:600;">Hospital Account Login</span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Email Address <span class="required-star">*</span></label>
                            <input type="email" name="email" class="form-control <?=isset($errors['email'])?'is-invalid':''?>" value="<?=htmlspecialchars($email)?>" placeholder="hospital@example.com" required autofocus>
                            <div class="invalid-feedback"><?=$errors['email']??'Required'?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password <span class="required-star">*</span></label>
                            <input type="password" name="password" class="form-control <?=isset($errors['password'])?'is-invalid':''?>" placeholder="••••••••" required>
                            <div class="invalid-feedback"><?=$errors['password']??'Required'?></div>
                        </div>
                        <button type="submit" class="btn btn-pink w-100 py-2 mt-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Log In
                        </button>
                    </form>
                    <hr class="my-4">
                    <p class="text-center mb-0" style="font-size:0.88rem;">
                        Don't have a hospital account yet?
                        <a href="register.php" class="text-pink fw-600" style="font-weight:600;">Register your hospital</a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
