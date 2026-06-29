<?php
require_once 'includes/auth.php';
$pageTitle = 'Register Hospital';

// Already have an account? Send them to their own profile instead.
if (is_hospital_logged_in()) {
    redirect('my_profile.php');
}

$errors = [];
$data   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['name','email','phone','address','city','country','type','beds','established_year','website','description'];
    foreach ($fields as $f) $data[$f] = clean($conn, $_POST[$f] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($data['name']))    $errors['name']    = 'Hospital name is required.';
    if (empty($data['email']))   $errors['email']   = 'Email is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    if (empty($data['phone']))   $errors['phone']   = 'Phone number is required.';
    elseif (!preg_match('/^[\+\d\s\-\(\)]{7,20}$/', $data['phone'])) $errors['phone'] = 'Enter a valid phone number.';
    if (empty($data['address'])) $errors['address'] = 'Address is required.';
    if (empty($data['city']))    $errors['city']    = 'City is required.';
    if (empty($data['type']))    $errors['type']    = 'Hospital type is required.';
    if (!empty($data['beds']) && (!is_numeric($data['beds']) || $data['beds'] < 0)) $errors['beds'] = 'Beds must be a positive number.';
    if (!empty($data['established_year']) && ($data['established_year'] < 1800 || $data['established_year'] > date('Y'))) $errors['established_year'] = 'Enter a valid year.';
    if (!empty($data['email'])) {
        $chk = $conn->query("SELECT id FROM hospitals WHERE email='".$data['email']."'");
        if ($chk->num_rows > 0) $errors['email'] = 'This email is already registered.';
    }
    if (empty($password)) $errors['password'] = 'Password is required.';
    elseif (strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters.';
    if ($password !== $confirmPassword) $errors['confirm_password'] = 'Passwords do not match.';

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO hospitals (name,email,password,phone,address,city,country,website,type,beds,established_year,description,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,'Active')");
        $stmt->bind_param('sssssssssiis', $data['name'],$data['email'],$hashedPassword,$data['phone'],$data['address'],$data['city'],$data['country'],$data['website'],$data['type'],$data['beds'],$data['established_year'],$data['description']);
        if ($stmt->execute()) {
            $newId = $conn->insert_id;
            $_SESSION['hospital_id']   = $newId;
            $_SESSION['hospital_name'] = $data['name'];
            setFlash('success', 'Hospital <strong>'.$data['name'].'</strong> registered successfully! This is your hospital profile.');
            redirect('my_profile.php');
        } else {
            setFlash('error', 'Database error: '.$conn->error);
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-plus-circle me-3"></i>Register New Hospital</h1>
        <p>Add a new hospital to the management system</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="login.php">Login</a></li>
                <li class="breadcrumb-item active">Register</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>❌ Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ($errors as $e): ?><li><?=$e?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header pink d-flex align-items-center gap-2">
                    <i class="bi bi-hospital fs-5"></i>
                    <span class="fw-600" style="font-weight:600;">Hospital Registration Form</span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>

                        <!-- BASIC INFO -->
                        <h6 style="color:#e91e8c;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-info-circle me-2"></i>Basic Information
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label">Hospital Name <span class="required-star">*</span></label>
                                <input type="text" name="name" class="form-control <?=isset($errors['name'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['name']??'')?>" placeholder="e.g. Aga Khan University Hospital" required>
                                <div class="invalid-feedback"><?=$errors['name']??'Required'?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Type <span class="required-star">*</span></label>
                                <select name="type" class="form-select <?=isset($errors['type'])?'is-invalid':''?>" required>
                                    <option value="">Select Type</option>
                                    <?php foreach(['Government','Private','Semi-Government'] as $t): ?>
                                    <option value="<?=$t?>" <?=($data['type']??'')===$t?'selected':''?>><?=$t?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?=$errors['type']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="required-star">*</span></label>
                                <input type="email" name="email" class="form-control <?=isset($errors['email'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['email']??'')?>" placeholder="hospital@example.com" required>
                                <div class="invalid-feedback"><?=$errors['email']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number <span class="required-star">*</span></label>
                                <input type="text" name="phone" class="form-control <?=isset($errors['phone'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['phone']??'')?>" placeholder="+92-21-XXXXXXXX" required>
                                <div class="invalid-feedback"><?=$errors['phone']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Number of Beds</label>
                                <input type="number" name="beds" class="form-control <?=isset($errors['beds'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['beds']??'')?>" placeholder="e.g. 500" min="0">
                                <div class="invalid-feedback"><?=$errors['beds']??''?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Established Year</label>
                                <input type="number" name="established_year" class="form-control <?=isset($errors['established_year'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['established_year']??'')?>" placeholder="e.g. 1985" min="1800" max="<?=date('Y')?>">
                                <div class="invalid-feedback"><?=$errors['established_year']??''?></div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Website</label>
                                <input type="text" name="website" class="form-control" value="<?=htmlspecialchars($data['website']??'')?>" placeholder="www.hospital.com">
                            </div>
                        </div>

                        <hr style="border-color:#f0f0f0;margin-bottom:20px;">

                        <!-- ACCOUNT / LOGIN -->
                        <h6 style="color:#e91e8c;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-shield-lock me-2"></i>Account Login
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Password <span class="required-star">*</span></label>
                                <input type="password" name="password" class="form-control <?=isset($errors['password'])?'is-invalid':''?>" placeholder="At least 6 characters" required>
                                <div class="invalid-feedback"><?=$errors['password']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password <span class="required-star">*</span></label>
                                <input type="password" name="confirm_password" class="form-control <?=isset($errors['confirm_password'])?'is-invalid':''?>" placeholder="Re-enter password" required>
                                <div class="invalid-feedback"><?=$errors['confirm_password']??'Required'?></div>
                            </div>
                            <div class="col-12">
                                <small class="text-muted"><i class="bi bi-info-circle me-1"></i>You'll use the email and password above to log in and manage your hospital's profile.</small>
                            </div>
                        </div>

                        <hr style="border-color:#f0f0f0;margin-bottom:20px;">

                        <!-- LOCATION -->
                        <h6 style="color:#1565c0;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-geo-alt me-2"></i>Location Details
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label">Full Address <span class="required-star">*</span></label>
                                <textarea name="address" class="form-control <?=isset($errors['address'])?'is-invalid':''?>" rows="2" placeholder="Street / Block / Area" required><?=htmlspecialchars($data['address']??'')?></textarea>
                                <div class="invalid-feedback"><?=$errors['address']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City <span class="required-star">*</span></label>
                                <input type="text" name="city" class="form-control <?=isset($errors['city'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['city']??'')?>" placeholder="e.g. Karachi" required>
                                <div class="invalid-feedback"><?=$errors['city']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" value="<?=htmlspecialchars($data['country']??'Pakistan')?>">
                            </div>
                        </div>

                        <hr style="border-color:#f0f0f0;margin-bottom:20px;">

                        <!-- DESCRIPTION -->
                        <h6 style="color:#6a1b9a;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-card-text me-2"></i>Description
                        </h6>
                        <div class="mb-4">
                            <label class="form-label">Hospital Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Brief description about the hospital, its specialties, history..."><?=htmlspecialchars($data['description']??'')?></textarea>
                        </div>

                        <div class="d-flex gap-3 justify-content-end pt-2">
                            <a href="login.php" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-pink px-5">
                                <i class="bi bi-check-circle me-2"></i>Register Hospital
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
