<?php
require_once 'includes/auth.php';
require_hospital_login();
$pageTitle = 'Add Vaccine';

$myHospitalId = current_hospital_id();
$myHospital   = $conn->query("SELECT id,name FROM hospitals WHERE id=$myHospitalId")->fetch_assoc();

$errors = [];
$data   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['vaccine_name','manufacturer','disease_target','doses_required','available_stock','price_per_dose','age_group','storage_temp','status','expiry_date'];
    foreach ($fields as $f) $data[$f] = clean($conn, $_POST[$f] ?? '');

    if (empty($data['vaccine_name'])) $errors['vaccine_name'] = 'Vaccine name is required.';
    if (empty($data['manufacturer'])) $errors['manufacturer'] = 'Manufacturer is required.';
    if (empty($data['disease_target'])) $errors['disease_target'] = 'Disease target is required.';

    if (empty($errors)) {
        $hid   = $myHospitalId; // Always the logged-in hospital.
        $vname = $conn->real_escape_string($data['vaccine_name']);
        $mfg   = $conn->real_escape_string($data['manufacturer']);
        $dis   = $conn->real_escape_string($data['disease_target']);
        $doses = (int)($data['doses_required'] ?: 1);
        $stock = (int)($data['available_stock'] ?: 0);
        $price = (float)($data['price_per_dose'] ?: 0);
        $age   = $conn->real_escape_string($data['age_group']);
        $temp  = $conn->real_escape_string($data['storage_temp']);
        $stat  = $conn->real_escape_string($data['status'] ?: 'Available');
        $exp   = $data['expiry_date'] ? "'".$conn->real_escape_string($data['expiry_date'])."'" : 'NULL';

        $sql = "INSERT INTO vaccines (hospital_id,vaccine_name,manufacturer,disease_target,doses_required,available_stock,price_per_dose,age_group,storage_temp,status,expiry_date)
                VALUES ($hid,'$vname','$mfg','$dis',$doses,$stock,$price,'$age','$temp','$stat',$exp)";
        if ($conn->query($sql)) {
            setFlash('success','Vaccine added successfully!');
            redirect('my_profile.php');
        } else {
            setFlash('error','Error: '.$conn->error);
        }
    }
}
include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-shield-plus me-3"></i>Add Vaccine</h1>
        <p>Add a new vaccine to <?=htmlspecialchars($myHospital['name'])?>'s inventory</p>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="my_profile.php">My Profile</a></li>
            <li class="breadcrumb-item active">Add Vaccine</li>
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
                    <i class="bi bi-shield-plus fs-5"></i>
                    <span style="font-weight:600;">Vaccine Registration Form</span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Hospital</label>
                                <input type="text" class="form-control" value="<?=htmlspecialchars($myHospital['name'])?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Vaccine Name <span class="required-star">*</span></label>
                                <input type="text" name="vaccine_name" class="form-control <?=isset($errors['vaccine_name'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['vaccine_name']??'')?>" placeholder="e.g. Pfizer-BioNTech (Comirnaty)" required>
                                <div class="invalid-feedback"><?=$errors['vaccine_name']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Manufacturer <span class="required-star">*</span></label>
                                <input type="text" name="manufacturer" class="form-control <?=isset($errors['manufacturer'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['manufacturer']??'')?>" placeholder="e.g. Pfizer" required>
                                <div class="invalid-feedback"><?=$errors['manufacturer']??'Required'?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Disease Target <span class="required-star">*</span></label>
                                <input type="text" name="disease_target" class="form-control <?=isset($errors['disease_target'])?'is-invalid':''?>" value="<?=htmlspecialchars($data['disease_target']??'')?>" placeholder="e.g. COVID-19, Hepatitis B" required>
                                <div class="invalid-feedback"><?=$errors['disease_target']??'Required'?></div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Doses Required</label>
                                <input type="number" name="doses_required" class="form-control" value="<?=htmlspecialchars($data['doses_required']??1)?>" min="1" max="20">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Available Stock</label>
                                <input type="number" name="available_stock" class="form-control" value="<?=htmlspecialchars($data['available_stock']??0)?>" min="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Price per Dose (PKR)</label>
                                <input type="number" name="price_per_dose" class="form-control" value="<?=htmlspecialchars($data['price_per_dose']??0)?>" min="0" step="0.01" placeholder="0 = Free">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Available"   <?=($data['status']??'')=='Available'  ?'selected':''?>>Available</option>
                                    <option value="Out of Stock"<?=($data['status']??'')=='Out of Stock'?'selected':''?>>Out of Stock</option>
                                    <option value="Coming Soon" <?=($data['status']??'')=='Coming Soon'?'selected':''?>>Coming Soon</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Age Group</label>
                                <input type="text" name="age_group" class="form-control" value="<?=htmlspecialchars($data['age_group']??'')?>" placeholder="e.g. 18 years and above">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Storage Temperature</label>
                                <input type="text" name="storage_temp" class="form-control" value="<?=htmlspecialchars($data['storage_temp']??'')?>" placeholder="e.g. 2°C to 8°C">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" name="expiry_date" class="form-control" value="<?=htmlspecialchars($data['expiry_date']??'')?>" min="<?=date('Y-m-d')?>">
                            </div>
                        </div>
                        <div class="d-flex gap-3 justify-content-end mt-4">
                            <a href="my_profile.php" class="btn btn-outline-secondary px-4"><i class="bi bi-x-circle me-2"></i>Cancel</a>
                            <button type="submit" class="btn btn-blue px-5"><i class="bi bi-check-circle me-2"></i>Add Vaccine</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
