<?php
require_once 'includes/auth.php';
require_hospital_login();
$pageTitle = 'Add Doctor';

$myHospitalId = current_hospital_id();
$myHospital   = $conn->query("SELECT id,name FROM hospitals WHERE id=$myHospitalId")->fetch_assoc();

$errors = [];
$data   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['name','email','phone','specialization','qualification','experience_years','gender','status','joining_date','bio'];
    foreach ($fields as $f) $data[$f] = clean($conn, $_POST[$f] ?? '');

    if (empty($data['name']))        $errors['name']        = 'Doctor name is required.';
    if (empty($data['email']))       $errors['email']       = 'Email is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';
    if (empty($data['phone']))       $errors['phone']       = 'Phone is required.';
    if (empty($data['specialization'])) $errors['specialization'] = 'Specialization is required.';
    if (empty($data['qualification']))  $errors['qualification']  = 'Qualification is required.';
    if (empty($data['gender']))      $errors['gender']      = 'Gender is required.';
    if (!empty($data['experience_years']) && !is_numeric($data['experience_years'])) $errors['experience_years'] = 'Enter a valid number.';
    // Email uniqueness
    if (!empty($data['email'])) {
        $chk = $conn->query("SELECT id FROM doctors WHERE email='".$data['email']."'");
        if ($chk->num_rows > 0) $errors['email'] = 'This email is already registered.';
    }

    if (empty($errors)) {
        $jd   = $data['joining_date'] ?: null;
        $hid  = $myHospitalId; // Always the logged-in hospital — never trust client input here.
        $name = $conn->real_escape_string($data['name']);
        $email= $conn->real_escape_string($data['email']);
        $phone= $conn->real_escape_string($data['phone']);
        $spec = $conn->real_escape_string($data['specialization']);
        $qual = $conn->real_escape_string($data['qualification']);
        $expY = (int)$data['experience_years'];
        $gen  = $conn->real_escape_string($data['gender']);
        $stat = $conn->real_escape_string($data['status'] ?: 'Active');
        $jdate= $jd ? "'".$conn->real_escape_string($jd)."'" : 'NULL';
        $bio  = $conn->real_escape_string($data['bio']);

        $sql = "INSERT INTO doctors (hospital_id,name,email,phone,specialization,qualification,experience_years,gender,status,joining_date,bio)
                VALUES ($hid,'$name','$email','$phone','$spec','$qual',$expY,'$gen','$stat',$jdate,'$bio')";

        if ($conn->query($sql)) {
            $newId = $conn->insert_id;
            setFlash('success','Doctor <strong>'.$name.'</strong> added successfully!');
            redirect('view_doctor.php?id='.$newId);
        } else {
            setFlash('error','Error: '.$conn->error);
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-person-plus me-3"></i>Add New Doctor</h1>
        <p>Add a new doctor to <?=htmlspecialchars($myHospital['name'])?></p>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="my_profile.php">My Profile</a></li>
            <li class="breadcrumb-item active">Add Doctor</li>
        </ol></nav>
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
                <div class="card-header blue d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge fs-5"></i>
                    <span style="font-weight:600;">Doctor Registration Form</span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>

                        <h6 style="color:#1565c0;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.8rem;margin-bottom:16px;">
                            <i class="bi bi-info-circle me-2"></i>Personal & Professional Details
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="required-star">*</span></label>
                                <input type="text" name="name" class="form-control <?=isset($errors['name'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['name']??'')?>" placeholder="Dr. Firstname Lastname" required>
                                <div class="invalid-feedback"><?=$errors['name']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hospital</label>
                                <input type="text" class="form-control" value="<?=htmlspecialchars($myHospital['name'])?>" disabled>
                                <small class="text-muted">Doctors are always added to your own hospital.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="required-star">*</span></label>
                                <input type="email" name="email" class="form-control <?=isset($errors['email'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['email']??'')?>" placeholder="doctor@hospital.com" required>
                                <div class="invalid-feedback"><?=$errors['email']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="required-star">*</span></label>
                                <input type="text" name="phone" class="form-control <?=isset($errors['phone'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['phone']??'')?>" placeholder="+92-300-XXXXXXX" required>
                                <div class="invalid-feedback"><?=$errors['phone']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Specialization <span class="required-star">*</span></label>
                                <input type="text" name="specialization" class="form-control <?=isset($errors['specialization'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['specialization']??'')?>" placeholder="e.g. Cardiology" required>
                                <div class="invalid-feedback"><?=$errors['specialization']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Qualification <span class="required-star">*</span></label>
                                <input type="text" name="qualification" class="form-control <?=isset($errors['qualification'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['qualification']??'')?>" placeholder="e.g. MBBS, FCPS, Fellowship" required>
                                <div class="invalid-feedback"><?=$errors['qualification']??'Required'?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Experience (Years)</label>
                                <input type="number" name="experience_years" class="form-control" value="<?=htmlspecialchars($data['experience_years']??0)?>" min="0" max="60">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender <span class="required-star">*</span></label>
                                <select name="gender" class="form-select <?=isset($errors['gender'])?'is-invalid':''?>" required>
                                    <option value="">Select</option>
                                    <option value="Male"   <?=($data['gender']??'')=='Male'  ?'selected':''?>>Male</option>
                                    <option value="Female" <?=($data['gender']??'')=='Female'?'selected':''?>>Female</option>
                                    <option value="Other"  <?=($data['gender']??'')=='Other' ?'selected':''?>>Other</option>
                                </select>
                                <div class="invalid-feedback"><?=$errors['gender']??'Required'?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Active"   <?=($data['status']??'')=='Active'  ?'selected':''?>>Active</option>
                                    <option value="Inactive" <?=($data['status']??'')=='Inactive'?'selected':''?>>Inactive</option>
                                    <option value="On Leave" <?=($data['status']??'')=='On Leave'?'selected':''?>>On Leave</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Joining Date</label>
                                <input type="date" name="joining_date" class="form-control" value="<?=htmlspecialchars($data['joining_date']??'')?>" max="<?=date('Y-m-d')?>">
                            </div>
                        </div>

                        <hr style="border-color:#f0f0f0;margin-bottom:20px;">
                        <div class="mb-4">
                            <label class="form-label">Bio / Profile Summary</label>
                            <textarea name="bio" class="form-control" rows="3" placeholder="Brief professional background..."><?=htmlspecialchars($data['bio']??'')?></textarea>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="my_profile.php" class="btn btn-outline-secondary px-4"><i class="bi bi-x-circle me-2"></i>Cancel</a>
                            <button type="submit" class="btn btn-blue px-5"><i class="bi bi-check-circle me-2"></i>Add Doctor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
