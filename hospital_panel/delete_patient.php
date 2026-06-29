<?php
require_once 'includes/auth.php';
require_hospital_login();

$myHospitalId = current_hospital_id();
$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p   = $conn->query("SELECT * FROM patients WHERE id=$id")->fetch_assoc();
if (!$p) { setFlash('error','Patient not found.'); redirect('patients.php'); }
if ((int)$p['hospital_id'] !== $myHospitalId) {
    setFlash('error', 'You can only remove patients registered with your own hospital.');
    redirect('patients.php');
}
$pageTitle = 'Remove Patient';

if (isset($_POST['confirm_delete'])) {
    $conn->query("DELETE FROM patients WHERE id=$id AND hospital_id=$myHospitalId");
    setFlash('success','Patient <strong>'.htmlspecialchars($p['first_name'].' '.$p['last_name']).'</strong> removed successfully.');
    redirect('patients.php');
}

include 'includes/header.php';
?>
<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-person-dash me-3"></i>Remove Patient</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="patients.php">Patients</a></li>
            <li class="breadcrumb-item active">Remove</li>
        </ol></nav>
    </div>
</div>
<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow" style="border-top:5px solid #c62828;">
                <div class="card-body text-center p-5">
                    <div style="font-size:4rem;margin-bottom:16px;">⚠️</div>
                    <h4 style="color:#c62828;font-weight:700;">Remove Patient?</h4>
                    <p class="text-muted">You are about to permanently remove:</p>
                    <div style="background:#ffeaea;border-radius:12px;padding:16px;margin:20px 0;">
                        <strong style="font-size:1.1rem;"><?=htmlspecialchars($p['first_name'].' '.$p['last_name'])?></strong><br>
                        <small class="text-muted"><?=htmlspecialchars($p['cnic'])?></small>
                    </div>
                    <p class="text-muted" style="font-size:0.88rem;"><strong>This action cannot be undone.</strong></p>
                    <form method="POST" class="d-flex gap-3 justify-content-center mt-4">
                        <a href="patients.php" class="btn btn-outline-secondary px-4"><i class="bi bi-arrow-left me-2"></i>Cancel</a>
                        <button type="submit" name="confirm_delete" class="btn px-4" style="background:#c62828;color:#fff;border-radius:8px;font-weight:600;"><i class="bi bi-trash me-2"></i>Yes, Remove</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
