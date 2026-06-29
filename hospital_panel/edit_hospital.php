<?php
require_once 'includes/auth.php';
require_hospital_login();

// A hospital can only ever edit ITS OWN record — ignore any ?id= from the URL.
$id = current_hospital_id();
$h  = $conn->query("SELECT * FROM hospitals WHERE id=$id")->fetch_assoc();
if (!$h) { setFlash('error','Hospital not found.'); redirect('logout.php'); }
$pageTitle = 'Edit: '.$h['name'];

$errors = [];
$data   = $h;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['name','email','phone','address','city','country','type','beds','established_year','website','description','status'];
    foreach ($fields as $f) $data[$f] = clean($conn, $_POST[$f] ?? '');

    if (empty($data['name']))  $errors['name']  = 'Hospital name is required.';
    if (empty($data['email'])) $errors['email'] = 'Email is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';
    if (empty($data['phone'])) $errors['phone'] = 'Phone is required.';
    if (empty($data['address'])) $errors['address'] = 'Address is required.';
    if (empty($data['city']))  $errors['city']  = 'City is required.';
    if (empty($data['type']))  $errors['type']  = 'Type is required.';
    // Check email uniqueness excluding self
    $chk = $conn->query("SELECT id FROM hospitals WHERE email='".$data['email']."' AND id!=$id");
    if ($chk->num_rows > 0) $errors['email'] = 'This email is already in use.';

    // Optional password change
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_new_password'] ?? '';
    $changingPassword = !empty($newPassword) || !empty($confirmPassword);
    if ($changingPassword) {
        if (strlen($newPassword) < 6) $errors['new_password'] = 'Password must be at least 6 characters.';
        if ($newPassword !== $confirmPassword) $errors['confirm_new_password'] = 'Passwords do not match.';
    }

   if (empty($errors)) {

    if ($changingPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("
            UPDATE hospitals SET
                name=?, email=?, phone=?, address=?, city=?, country=?, website=?,
                type=?, beds=?, established_year=?, description=?, status=?, password=?
            WHERE id=?
        ");
        $stmt->bind_param(
            "ssssssssiisssi",
            $data['name'], $data['email'], $data['phone'], $data['address'], $data['city'],
            $data['country'], $data['website'], $data['type'], $data['beds'],
            $data['established_year'], $data['description'], $data['status'],
            $hashedPassword, $id
        );
    } else {
        $stmt = $conn->prepare("
            UPDATE hospitals SET
                name=?, email=?, phone=?, address=?, city=?, country=?, website=?,
                type=?, beds=?, established_year=?, description=?, status=?
            WHERE id=?
        ");
        $stmt->bind_param(
            "ssssssssiissi",
            $data['name'], $data['email'], $data['phone'], $data['address'], $data['city'],
            $data['country'], $data['website'], $data['type'], $data['beds'],
            $data['established_year'], $data['description'], $data['status'], $id
        );
    }

    if ($stmt->execute()) {
        setFlash('success', 'Hospital updated successfully!' . ($changingPassword ? ' Your password was also changed.' : ''));
        redirect('my_profile.php');
    } else {
        setFlash('error', 'Update failed: ' . $stmt->error);
    }

    $stmt->close();
   }
}


include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-pencil-square me-3"></i>Edit Hospital</h1>
        <p>Update information for <?=htmlspecialchars($h['name'])?></p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="my_profile.php"><?=htmlspecialchars($h['name'])?></a></li>
                <li class="breadcrumb-item active">Edit</li>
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
                <strong>❌ Please fix:</strong>
                <ul class="mb-0 mt-2"><?php foreach($errors as $e): ?><li><?=$e?></li><?php endforeach; ?></ul>
            </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header pink d-flex align-items-center gap-2">
                    <i class="bi bi-hospital fs-5"></i>
                    <span style="font-weight:600;">Edit Hospital — <?=htmlspecialchars($h['name'])?></span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>

                        <h6 style="color:#e91e8c;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-info-circle me-2"></i>Basic Information
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label">Hospital Name <span class="required-star">*</span></label>
                                <input type="text" name="name" class="form-control <?=isset($errors['name'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['name'])?>" required>
                                <div class="invalid-feedback"><?=$errors['name']??'Required'?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Type <span class="required-star">*</span></label>
                                <select name="type" class="form-select" required>
                                    <?php foreach(['Government','Private','Semi-Government'] as $t): ?>
                                    <option value="<?=$t?>" <?=$data['type']===$t?'selected':''?>><?=$t?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="required-star">*</span></label>
                                <input type="email" name="email" class="form-control <?=isset($errors['email'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['email'])?>" required>
                                <div class="invalid-feedback"><?=$errors['email']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="required-star">*</span></label>
                                <input type="text" name="phone" class="form-control <?=isset($errors['phone'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['phone'])?>" required>
                                <div class="invalid-feedback"><?=$errors['phone']??'Required'?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Beds</label>
                                <input type="number" name="beds" class="form-control" value="<?=htmlspecialchars($data['beds'])?>" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Established Year</label>
                                <input type="number" name="established_year" class="form-control" value="<?=htmlspecialchars($data['established_year'])?>" min="1800" max="<?=date('Y')?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Active"   <?=$data['status']=='Active'  ?'selected':''?>>Active</option>
                                    <option value="Inactive" <?=$data['status']=='Inactive'?'selected':''?>>Inactive</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Website</label>
                                <input type="text" name="website" class="form-control" value="<?=htmlspecialchars($data['website'])?>">
                            </div>
                        </div>

                        <hr style="border-color:#f0f0f0;margin-bottom:20px;">
                        <h6 style="color:#1565c0;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-geo-alt me-2"></i>Location
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label">Full Address <span class="required-star">*</span></label>
                                <textarea name="address" class="form-control <?=isset($errors['address'])?'is-invalid':''?>" rows="2" required><?=htmlspecialchars($data['address'])?></textarea>
                                <div class="invalid-feedback"><?=$errors['address']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City <span class="required-star">*</span></label>
                                <input type="text" name="city" class="form-control <?=isset($errors['city'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['city'])?>" required>
                                <div class="invalid-feedback"><?=$errors['city']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" value="<?=htmlspecialchars($data['country'])?>">
                            </div>
                        </div>

                        <hr style="border-color:#f0f0f0;margin-bottom:20px;">
                        <h6 style="color:#e91e8c;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-shield-lock me-2"></i>Change Password <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:0.78rem;color:#999;">(optional)</span>
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control <?=isset($errors['new_password'])?'is-invalid':''?>" placeholder="Leave blank to keep current password">
                                <div class="invalid-feedback"><?=$errors['new_password']??''?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_new_password" class="form-control <?=isset($errors['confirm_new_password'])?'is-invalid':''?>" placeholder="Re-enter new password">
                                <div class="invalid-feedback"><?=$errors['confirm_new_password']??''?></div>
                            </div>
                        </div>

                        <hr style="border-color:#f0f0f0;margin-bottom:20px;">
                        <div class="mb-4">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"><?=htmlspecialchars($data['description']??'')?></textarea>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="my_profile.php" class="btn btn-outline-secondary px-4"><i class="bi bi-x-circle me-2"></i>Cancel</a>
                            <button type="submit" class="btn btn-pink px-5"><i class="bi bi-check-circle me-2"></i>Update Hospital</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
