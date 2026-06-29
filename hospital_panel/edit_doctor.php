<?php
require_once 'includes/auth.php';
require_hospital_login();

$myHospitalId = current_hospital_id();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$d  = $conn->query("SELECT * FROM doctors WHERE id=$id")->fetch_assoc();
if (!$d) { setFlash('error','Doctor not found.'); redirect('my_profile.php'); }
if ((int)$d['hospital_id'] !== $myHospitalId) {
    setFlash('error', 'You can only edit doctors at your own hospital.');
    redirect('my_profile.php');
}
$pageTitle = 'Edit: '.$d['name'];
$myHospital = $conn->query("SELECT id,name FROM hospitals WHERE id=$myHospitalId")->fetch_assoc();

$errors = [];
$data   = $d;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['name','email','phone','specialization','qualification','experience_years','gender','status','joining_date','bio'];
    foreach ($fields as $f) $data[$f] = clean($conn, $_POST[$f] ?? '');

    if (empty($data['name']))        $errors['name']        = 'Name is required.';
    if (empty($data['email']))       $errors['email']       = 'Email is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';
    if (empty($data['phone']))       $errors['phone']       = 'Phone is required.';
    if (empty($data['specialization'])) $errors['specialization'] = 'Specialization is required.';
    if (empty($data['qualification']))  $errors['qualification']  = 'Qualification is required.';
    // email uniqueness (excluding self)
    $chk = $conn->query("SELECT id FROM doctors WHERE email='".$data['email']."' AND id!=$id");
    if ($chk->num_rows > 0) $errors['email'] = 'Email already in use.';

    if (empty($errors)) {
        $hid  = $myHospitalId; // Doctor always stays attached to this hospital.
        $name = $conn->real_escape_string($data['name']);
        $email= $conn->real_escape_string($data['email']);
        $phone= $conn->real_escape_string($data['phone']);
        $spec = $conn->real_escape_string($data['specialization']);
        $qual = $conn->real_escape_string($data['qualification']);
        $expY = (int)$data['experience_years'];
        $gen  = $conn->real_escape_string($data['gender']);
        $stat = $conn->real_escape_string($data['status'] ?: 'Active');
        $jdate= $data['joining_date'] ? "'".$conn->real_escape_string($data['joining_date'])."'" : 'NULL';
        $bio  = $conn->real_escape_string($data['bio']);

        $sql = "UPDATE doctors SET hospital_id=$hid,name='$name',email='$email',phone='$phone',specialization='$spec',qualification='$qual',experience_years=$expY,gender='$gen',status='$stat',joining_date=$jdate,bio='$bio' WHERE id=$id AND hospital_id=$myHospitalId";
        if ($conn->query($sql)) {
            setFlash('success','Doctor updated successfully!');
            redirect('view_doctor.php?id='.$id);
        } else {
            setFlash('error','Update failed: '.$conn->error);
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-pencil-square me-3"></i>Edit Doctor</h1>
        <p>Update profile for <?=htmlspecialchars($d['name'])?></p>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="my_profile.php">My Profile</a></li>
            <li class="breadcrumb-item"><a href="view_doctor.php?id=<?=$id?>"><?=htmlspecialchars($d['name'])?></a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol></nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <?php if(!empty($errors)): ?>
            <div class="alert alert-danger"><strong>❌ Please fix:</strong><ul class="mb-0 mt-2"><?php foreach($errors as $e): ?><li><?=$e?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header blue d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge fs-5"></i>
                    <span style="font-weight:600;">Edit Doctor — <?=htmlspecialchars($d['name'])?></span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="required-star">*</span></label>
                                <input type="text" name="name" class="form-control <?=isset($errors['name'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['name'])?>" required>
                                <div class="invalid-feedback"><?=$errors['name']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hospital</label>
                                <input type="text" class="form-control" value="<?=htmlspecialchars($myHospital['name'])?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="required-star">*</span></label>
                                <input type="email" name="email" class="form-control <?=isset($errors['email'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['email'])?>" required>
                                <div class="invalid-feedback"><?=$errors['email']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="required-star">*</span></label>
                                <input type="text" name="phone" class="form-control" value="<?=htmlspecialchars($data['phone'])?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Specialization <span class="required-star">*</span></label>
                                <input type="text" name="specialization" class="form-control <?=isset($errors['specialization'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['specialization'])?>" required>
                                <div class="invalid-feedback"><?=$errors['specialization']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Qualification <span class="required-star">*</span></label>
                                <input type="text" name="qualification" class="form-control" value="<?=htmlspecialchars($data['qualification'])?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Experience (Years)</label>
                                <input type="number" name="experience_years" class="form-control" value="<?=htmlspecialchars($data['experience_years'])?>" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender <span class="required-star">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <?php foreach(['Male','Female','Other'] as $g): ?>
                                    <option value="<?=$g?>" <?=$data['gender']===$g?'selected':''?>><?=$g?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <?php foreach(['Active','Inactive','On Leave'] as $s): ?>
                                    <option value="<?=$s?>" <?=$data['status']===$s?'selected':''?>><?=$s?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Joining Date</label>
                                <input type="date" name="joining_date" class="form-control" value="<?=htmlspecialchars($data['joining_date']??'')?>" max="<?=date('Y-m-d')?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control" rows="3"><?=htmlspecialchars($data['bio']??'')?></textarea>
                            </div>
                        </div>
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="view_doctor.php?id=<?=$id?>" class="btn btn-outline-secondary px-4"><i class="bi bi-x-circle me-2"></i>Cancel</a>
                            <button type="submit" class="btn btn-blue px-5"><i class="bi bi-check-circle me-2"></i>Update Doctor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
