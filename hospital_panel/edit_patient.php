<?php
require_once 'includes/auth.php';
require_hospital_login();

$myHospitalId = current_hospital_id();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p  = $conn->query("SELECT * FROM patients WHERE id=$id")->fetch_assoc();
if (!$p) { setFlash('error','Patient not found.'); redirect('patients.php'); }
if ((int)$p['hospital_id'] !== $myHospitalId) {
    setFlash('error', 'You can only edit patients registered with your own hospital.');
    redirect('patients.php');
}
$pageTitle = 'Edit Patient';
$myHospital = $conn->query("SELECT id,name FROM hospitals WHERE id=$myHospitalId")->fetch_assoc();

$errors = [];
$data   = $p;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['first_name','last_name','cnic','dob','gender','phone','email','address','city','blood_group','conditions'];
    foreach ($fields as $f) $data[$f] = clean($conn, $_POST[$f] ?? '');

    if (empty($data['first_name'])) $errors['first_name'] = 'First name is required.';
    if (empty($data['cnic']))       $errors['cnic']       = 'CNIC is required.';
    if (empty($data['dob']))        $errors['dob']        = 'Date of birth is required.';
    if (empty($data['gender']))     $errors['gender']     = 'Gender is required.';
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';

    $chk = $conn->query("SELECT id FROM patients WHERE cnic='".$data['cnic']."' AND id!=$id");
    if ($chk->num_rows > 0) $errors['cnic'] = 'Another patient already uses this CNIC.';

    if (empty($errors)) {
        $fname = $conn->real_escape_string($data['first_name']);
        $lname = $conn->real_escape_string($data['last_name']);
        $cnic  = $conn->real_escape_string($data['cnic']);
        $dob   = $conn->real_escape_string($data['dob']);
        $gen   = $conn->real_escape_string($data['gender']);
        $phone = $conn->real_escape_string($data['phone']);
        $email = $conn->real_escape_string($data['email']);
        $addr  = $conn->real_escape_string($data['address']);
        $city  = $conn->real_escape_string($data['city']);
        $bg    = $conn->real_escape_string($data['blood_group']);
        $cond  = $conn->real_escape_string($data['conditions']);

        $sql = "UPDATE patients SET first_name='$fname',last_name='$lname',cnic='$cnic',dob='$dob',gender='$gen',phone='$phone',email='$email',address='$addr',city='$city',blood_group='$bg',conditions='$cond' WHERE id=$id AND hospital_id=$myHospitalId";
        if ($conn->query($sql)) {
            setFlash('success','Patient updated successfully!');
            redirect('patients.php');
        } else {
            setFlash('error','Update failed: '.$conn->error);
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-pencil-square me-3"></i>Edit Patient</h1>
        <p>Update record for <?=htmlspecialchars($p['first_name'].' '.$p['last_name'])?></p>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="patients.php">Patients</a></li>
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
                    <i class="bi bi-people fs-5"></i>
                    <span style="font-weight:600;">Edit Patient — <?=htmlspecialchars($p['first_name'].' '.$p['last_name'])?></span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Hospital</label>
                                <input type="text" class="form-control" value="<?=htmlspecialchars($myHospital['name'])?>" disabled>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">First Name <span class="required-star">*</span></label>
                                <input type="text" name="first_name" class="form-control <?=isset($errors['first_name'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['first_name'])?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" value="<?=htmlspecialchars($data['last_name'])?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CNIC <span class="required-star">*</span></label>
                                <input type="text" name="cnic" class="form-control <?=isset($errors['cnic'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['cnic'])?>" required>
                                <div class="invalid-feedback"><?=$errors['cnic']??'Required'?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date of Birth <span class="required-star">*</span></label>
                                <input type="date" name="dob" class="form-control" value="<?=htmlspecialchars($data['dob'])?>" max="<?=date('Y-m-d')?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender <span class="required-star">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <?php foreach(['Male','Female','Other'] as $g): ?>
                                    <option value="<?=$g?>" <?=$data['gender']===$g?'selected':''?>><?=$g?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?=htmlspecialchars($data['phone']??'')?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?=htmlspecialchars($data['email']??'')?>">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="<?=htmlspecialchars($data['address']??'')?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="<?=htmlspecialchars($data['city']??'')?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Blood Group</label>
                                <select name="blood_group" class="form-select">
                                    <option value="">Select</option>
                                    <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                                    <option value="<?=$bg?>" <?=($data['blood_group']??'')===$bg?'selected':''?>><?=$bg?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Medical Conditions / Notes</label>
                                <textarea name="conditions" class="form-control" rows="3"><?=htmlspecialchars($data['conditions']??'')?></textarea>
                            </div>
                        </div>
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="patients.php" class="btn btn-outline-secondary px-4"><i class="bi bi-x-circle me-2"></i>Cancel</a>
                            <button type="submit" class="btn btn-blue px-5"><i class="bi bi-check-circle me-2"></i>Update Patient</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
